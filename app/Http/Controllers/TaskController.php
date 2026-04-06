<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Project;
use App\Models\Task;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use Illuminate\Support\Facades\Auth;

use App\Notifications\TaskAssigned;
use App\Models\BudgetTransaction;

class TaskController extends Controller
{
    public function index(Project $project)
    {
        $this->authorize('view', $project); // Project view access is enough to see tasks
        return response()->json($project->tasks()->with(['assignedUser', 'predecessors', 'updates'])->orderBy('order')->get());
    }

    public function store(StoreTaskRequest $request, Project $project)
    {
        $this->authorize('create', [Task::class, $project]);

        $data = $request->validated();
        // Use description as title for display purposes if title isn't provided
        if (!isset($data['title']) && isset($data['description'])) {
            $data['title'] = $data['description'];
        }

        // Automatic Weight Calculation
        if (isset($data['amount'])) {
            $budget = $project->budget > 0 ? $project->budget : 1; // Avoid div by zero
            $data['weight'] = ($data['amount'] / $budget) * 100;
        } else {
            $data['weight'] = 0;
        }

        $task = $project->tasks()->create($data);

        if ($request->has('dependencies')) {
            $task->predecessors()->sync($request->dependencies);
        }

        if ($task->assigned_to) {
            $user = \App\Models\User::find($task->assigned_to);
            if ($user && (int) $user->id !== (int) auth()->id()) {
                $user->notify(new TaskAssigned($task));
            }
        }

        $this->syncProjectProgress($project);

        return response()->json($task, 201);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->authorize('update', $task);

        $data = $request->validated();
        $oldAssignedTo = $task->assigned_to;

        // Keep title in sync with description for display if needed
        if (isset($data['description']) && !isset($data['title'])) {
            $data['title'] = $data['description'];
        }

        // Automatic Weight Calculation
        if (isset($data['amount'])) {
            $project = $task->project;
            $budget = $project->budget > 0 ? $project->budget : 1;
            $data['weight'] = ($data['amount'] / $budget) * 100;
        }

        $task->update($data);

        if ($request->has('dependencies')) {
            $task->predecessors()->sync($request->dependencies);
        }

        if ($task->assigned_to && (int) $task->assigned_to !== (int) $oldAssignedTo) {
            $user = \App\Models\User::find($task->assigned_to);
            if ($user && (int) $user->id !== (int) auth()->id()) {
                $user->notify(new TaskAssigned($task));
            }
        }

        $this->syncProjectProgress($task->project);

        return response()->json($task);
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $project = $task->project;
        $task->delete();
        $this->syncProjectProgress($project);
        return response()->json(['message' => 'Task deleted']);
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'tasks' => 'required|array',
            'tasks.*.id' => 'required|exists:tasks,id',
            'tasks.*.order' => 'required|integer',
            'tasks.*.status' => 'sometimes|in:todo,in_progress,review,complete'
        ]);

        foreach ($request->tasks as $taskData) {
            $task = Task::find($taskData['id']);
            $task->update([
                'order' => $taskData['order'],
                'status' => $taskData['status'] ?? $task->status
            ]);
        }

        if (!empty($request->tasks)) {
            $project = Task::find($request->tasks[0]['id'])->project;
            $this->syncProjectProgress($project);
        }

        return response()->json(['message' => 'Tasks reordered']);
    }

    public function updateProgress(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $validated = $request->validate([
            'accomplished_qty' => 'required|numeric|min:0',
            'actual_amount' => 'required|numeric|min:0',
            'proof_image' => 'nullable|image|max:10240', // 10MB max
            'remarks' => 'nullable|string'
        ]);

        $accomplishedQty = $validated['accomplished_qty'];
        $actualAmount = $validated['actual_amount'];
        $path = null;

        if ($request->hasFile('proof_image')) {
            $path = $request->file('proof_image')->store('proofs', 'public');
        }

        // Calculate new cumulative values
        $oldProgress = $task->progress;
        $newCumulativeQty = $task->cumulative_accomplished_qty + $accomplishedQty;
        $newCumulativeAmount = $task->cumulative_actual_amount + $actualAmount;

        // Calculate Progress % (0-100)
        // Prevent division by zero
        $qty = $task->qty > 0 ? $task->qty : 1;
        $progressPercent = ($newCumulativeQty / $qty) * 100;
        $progressPercent = min(100, max(0, $progressPercent)); // Clamp between 0-100

        // Status Transition Logic
        $newStatus = $task->status;
        if ($task->status === 'todo') {
            $newStatus = 'in_progress';
        }

        if ($progressPercent >= 100) {
            $newStatus = 'review';
        } elseif ($newStatus === 'review' || $newStatus === 'complete') {
            // If we are correcting and dropping below 100, go back to in_progress
            if ($progressPercent < 100) {
                $newStatus = 'in_progress';
            }
        }

        // Update Task
        $task->update([
            'cumulative_accomplished_qty' => $newCumulativeQty,
            'cumulative_actual_amount' => $newCumulativeAmount,
            'progress' => (int) $progressPercent,
            'status' => $newStatus,
            'last_update_date' => now()
        ]);

        // Sync Overall Project Progress
        $task->project->syncProgress();

        // --- AI ANOMALY DETECTION ---
        $isAnomaly = false;
        $anomalyScore = 0.0;

        try {
            // Calculate features for ML
            $now = \Carbon\Carbon::now();
            $start = $task->assigned_date ? \Carbon\Carbon::parse($task->assigned_date) : $now->subDays(1);
            $due = $task->due_date ? \Carbon\Carbon::parse($task->due_date) : $now->addDays(7);

            $totalDays = max(1, $start->diffInDays($due));
            $elapsedDays = $start->isAfter($now) ? 0 : $start->diffInDays($now);
            $plannedProgress = min(100, ($elapsedDays / $totalDays) * 100);

            $pv = ($plannedProgress / 100) * ($task->amount ?: 1);
            $ev = ($progressPercent / 100) * ($task->amount ?: 1);
            $ac = $newCumulativeAmount;

            $sv = $ev - $pv;
            $cv = $ev - $ac;
            $prodRatio = $pv > 0 ? ($ev / $pv) : 1.0;
            $progressAdded = $progressPercent - $oldProgress; // renamed from todayProgress to be more accurate
            $isCritical = $task->is_sticky_critical ? 'true' : 'false';

            // --- LAYER 1: RULE-BASED DETECTION (PHP) ---

            // 1. Massive single jump on a multi-day task
            // If the task is expected to take several days, a massive single jump is suspicious.
            // However, 1-2 day tasks are expected to be completed in tight windows, so we don't flag them here.
            if ($progressAdded > 70 && $totalDays > 2) {
                $isAnomaly = true;
                $anomalyScore = -0.5;
            }

            // 2. Suspiciously fast overall completion (e.g. hitting 50%+ on day 1 of a multi-day task)
            if ($elapsedDays <= 1 && $progressPercent >= 50 && $totalDays > 3) {
                $isAnomaly = true;
                $anomalyScore = -0.7;
            }

            // 3. Significantly ahead of schedule (over 40% ahead of expected progress)
            if (($progressPercent - $plannedProgress) > 40) {
                $isAnomaly = true;
                $anomalyScore = -0.4;
            }

            // 4. Massive overspending
            if ($task->amount > 0 && $ac > ($task->amount * 1.2)) {
                $isAnomaly = true;
                $anomalyScore = -0.6;
            }

            // 5. Extremely poor productivity (burn money without progress)
            if ($prodRatio < 0.3 && $plannedProgress > 20) {
                $isAnomaly = true;
                $anomalyScore = -0.4;
            }

            // --- LAYER 2: ML MODEL (PYTHON) ---
            // Try 'py' first (standard Windows launcher), then fallback to 'python'
            $pythonCmd = 'py';
            $process = new \Symfony\Component\Process\Process([$pythonCmd, '-c', 'import sys; print(sys.version)']);
            $process->run();
            if (!$process->isSuccessful()) {
                $pythonCmd = 'python';
            }

            $process = new \Symfony\Component\Process\Process([
                $pythonCmd,
                base_path('anomaly_detector.py'),
                $sv,
                $prodRatio,
                $cv,
                $progressAdded,
                $isCritical
            ]);

            $process->run();

            if ($process->isSuccessful()) {
                $output = json_decode($process->getOutput(), true);
                if ($output && isset($output['success']) && $output['success']) {
                    // Combine or override with ML result
                    if ($output['is_anomaly']) {
                        $isAnomaly = true;
                        $anomalyScore = $output['anomaly_score'];
                    }
                }
            } else {
                \Log::warning('AI Anomaly process failed (Environment Issue), falling back to rule-based: ' . $process->getErrorOutput());
            }
        } catch (\Exception $e) {
            \Log::error('AI Anomaly Detection Failed: ' . $e->getMessage());
        }
        // --- END AI ANOMALY DETECTION ---

        // Record Update History
        $update = $task->updates()->create([
            'user_id' => auth()->id(),
            'accomplished_qty' => $accomplishedQty,
            'actual_amount' => $actualAmount,
            'progress_added_percent' => ($accomplishedQty / $qty) * 100,
            'proof_image_path' => $path,
            'remarks' => $validated['remarks'] ?? null,
            'is_anomaly' => $isAnomaly,
            'anomaly_score' => $anomalyScore
        ]);

        // --- BUDGET INTEGRATION ---
        BudgetTransaction::create([
            'project_id' => $task->project_id,
            'task_id' => $task->id,
            'category' => 'Activity Execution',
            'budgeted_amount' => $task->amount,
            'actual_amount' => $actualAmount,
            'description' => "Update: " . ($validated['remarks'] ?? $task->title),
            'date' => now(),
            'type' => 'expense'
        ]);
        // --- END BUDGET INTEGRATION ---

        return response()->json($task->load('updates'));
    }

    public function approve(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $task->update([
            'status' => 'complete',
            'approved_by' => auth()->user()->name
        ]);

        return response()->json($task);
    }

    public function report(Project $project)
    {
        $this->authorize('view', $project);

        $tasks = $project->tasks()->with(['assignedUser', 'updates'])->orderBy('order')->get();

        $today = \Carbon\Carbon::today();

        $tasks->transform(function ($task) use ($today) {
            $allUpdates = $task->updates;

            // Filter updates by date
            $todayUpdates = $allUpdates->filter(fn($u) => $u->created_at->isSameDay($today));
            $previousUpdates = $allUpdates->filter(fn($u) => $u->created_at->isBefore($today));

            // Totals for This Period (Today)
            $thisPeriodQty = $todayUpdates->sum('accomplished_qty');
            $taskTotalAmount = $task->amount ?: 0;
            $activityTotalQty = $task->qty > 0 ? $task->qty : 1;
            $weight = $task->weight ?: 0;

            // Totals for Previous Period (Before Today)
            $previousQty = $previousUpdates->sum('accomplished_qty');

            // Weighted Percentage Calculations
            // Formula: % = (Update Qty / Activity Total Qty) * Activity %Wt
            $activityTotalQty = $task->qty > 0 ? $task->qty : 1;
            $weight = $task->weight ?: 0;

            $thisPeriodProgress = ($thisPeriodQty / $activityTotalQty) * $weight;
            $previousProgress = ($previousQty / $activityTotalQty) * $weight;
            $toDateProgress = $thisPeriodProgress + $previousProgress;

            // --- Proportional Amount Calculations ---
            $thisPeriodAmountValue = ($thisPeriodQty / $activityTotalQty) * $taskTotalAmount;
            $previousAmountValue = ($previousQty / $activityTotalQty) * $taskTotalAmount;
            $toDateAmountValue = $thisPeriodAmountValue + $previousAmountValue;

            // Assign to task object for view
            $task->this_period_qty = $thisPeriodQty;
            $task->this_period_amount = $thisPeriodAmountValue;
            $task->this_period_progress = $thisPeriodProgress;

            $task->previous_qty = $previousQty;
            $task->previous_amount = $previousAmountValue;
            $task->previous_progress = $previousProgress;

            $task->to_date_qty = $thisPeriodQty + $previousQty;
            $task->to_date_amount = $toDateAmountValue;
            $task->to_date_progress = $toDateProgress;

            return $task;
        });

        return view('workspace.activity_report', compact('project', 'tasks'));
    }

    public function cpm(Project $project)
    {
        $this->authorize('view', $project);

        $tasks = $project->tasks()->with('predecessors')->get();

        if ($tasks->isEmpty()) {
            return view('workspace.activity_cpm', compact('project'))->with('tasks', collect());
        }

        // 1. Calculate durations (days)
        foreach ($tasks as $task) {
            $start = $task->assigned_date ? \Carbon\Carbon::parse($task->assigned_date) : \Carbon\Carbon::parse($project->start_date);
            $end = $task->due_date ? \Carbon\Carbon::parse($task->due_date) : $start->copy()->addDay();
            $task->duration = max(1, $start->diffInDays($end));
            $task->es = 0;
            $task->ef = 0;
            $task->ls = 0;
            $task->lf = 0;
        }

        // 2. Forward Pass (Early Start/Finish)
        $changed = true;
        while ($changed) {
            $changed = false;
            foreach ($tasks as $task) {
                $maxEF = 0;
                foreach ($task->predecessors as $pred) {
                    $predTask = $tasks->firstWhere('id', $pred->id);
                    if ($predTask && $predTask->ef > $maxEF) {
                        $maxEF = $predTask->ef;
                    }
                }
                $newES = $maxEF;
                $newEF = $newES + $task->duration;
                if ($task->es !== $newES || $task->ef !== $newEF) {
                    $task->es = $newES;
                    $task->ef = $newEF;
                    $changed = true;
                }
            }
        }

        // 3. Backward Pass (Late Start/Finish)
        $maxProjectEF = $tasks->max('ef');
        foreach ($tasks as $task) {
            $task->lf = $maxProjectEF;
            $task->ls = $task->lf - $task->duration;
        }

        $changed = true;
        while ($changed) {
            $changed = false;
            foreach ($tasks as $task) {
                $minLS = $maxProjectEF;
                $hasSuccessor = false;
                foreach ($tasks as $potentialSuccessor) {
                    if ($potentialSuccessor->predecessors->contains('id', $task->id)) {
                        $hasSuccessor = true;
                        if ($potentialSuccessor->ls < $minLS) {
                            $minLS = $potentialSuccessor->ls;
                        }
                    }
                }

                if ($hasSuccessor) {
                    $newLF = $minLS;
                    $newLS = $newLF - $task->duration;
                    if ($task->ls !== $newLS || $task->lf !== $newLF) {
                        $task->ls = $newLS;
                        $task->lf = $newLF;
                        $changed = true;
                    }
                }
            }
        }

        // 4. Calculate Slack and Critical Path
        foreach ($tasks as $task) {
            $task->slack = (int) ($task->ls - $task->es);
            $task->is_critical = $task->slack <= 0;
        }

        return view('workspace.activity_cpm', compact('project', 'tasks'));
    }

    /**
     * Synchronize the overall project progress based on weighted task completion.
     * @deprecated Use $project->syncProgress() directly
     */
    protected function syncProjectProgress(Project $project)
    {
        $project->syncProgress();
    }
}
