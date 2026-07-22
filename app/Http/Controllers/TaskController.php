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
use App\Models\TaskUpdate;

class TaskController extends Controller
{
    public function index(Project $project)
    {
        $this->authorize('view', $project); // Project view access is enough to see tasks

        // Load tasks and phases
        $query = $project->tasks()->with(['assignedUser', 'predecessors', 'updates.user', 'phase', 'editRequests.user', 'remarks.user'])->orderBy('order');
        if (request()->has('phase_id')) {
            $query->where('phase_id', request()->phase_id);
        }
        $tasks = $query->get()->each->append(['has_pending_edit', 'schedule_status']);

        $phases = $project->phases()->orderBy('start_date')->get()->each->append(['schedule_status', 'planned_progress']);

        return response()->json([
            'tasks' => $tasks,
            'phases' => $phases
        ]);
    }

    public function store(StoreTaskRequest $request, Project $project)
    {
        $this->authorize('create', [Task::class, $project]);

        $data = $request->validated();
        // Use description as title for display purposes if title isn't provided
        if (!isset($data['title']) && isset($data['description'])) {
            $data['title'] = $data['description'];
        }

        // Weight will be automatically recalculated by syncProgress()
        $data['weight'] = 0;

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
        if ($task->phase) {
            $task->phase->syncProgress();
        }
        $project->syncProgress();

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

        // Weight will be automatically recalculated by syncProgress()
        // No need to manually calculate here.

        // Handle manual override of cumulative_accomplished_qty to automatically update progress
        if (isset($data['cumulative_accomplished_qty'])) {
            $qty = (isset($data['qty']) ? $data['qty'] : $task->qty) ?: 1;
            $progressPercent = ($data['cumulative_accomplished_qty'] / $qty) * 100;
            $data['progress'] = (int) min(100, max(0, $progressPercent));
            
            // Adjust the cumulative actual amount proportionally if not explicitly provided
            if (isset($data['amount'])) {
                $data['cumulative_actual_amount'] = ($data['progress'] / 100) * $data['amount'];
            } else {
                $data['cumulative_actual_amount'] = ($data['progress'] / 100) * $task->amount;
            }

            // Adjust status automatically based on progress logic if not strictly forced by user
            if ($data['progress'] >= 100) {
                $data['status'] = 'complete'; // Or 'review' depending on workflow, sticking to complete/review logic.
            } elseif ($data['progress'] > 0 && (!isset($data['status']) || $data['status'] === 'todo')) {
                $data['status'] = 'in_progress';
            }
        } else {
            // Prevent attempting to update to null if it shouldn't be overridden
            unset($data['cumulative_accomplished_qty']);
        }

        $task->update($data);

        // If the user manually edited the quantity or amount downward, check permissions
        if (isset($data['qty']) && $data['qty'] < $task->qty) {
            // Check if user is Admin or Owner (Governance can override)
            $isOwner = $task->project->workspace && $task->project->workspace->user_id === auth()->id();
            $membership = $task->project->workspace ? $task->project->workspace->teamMembers()->where('user_id', auth()->id())->first() : null;
            $isAdmin = $membership && $membership->role === 'Admin';
            
            if (!$isAdmin && !$isOwner) {
                abort(403, 'You do not have permission to lower the quantity of an activity. Please contact the Project Manager.');
            } else {
                // Add an approval remark to history
                $task->remarks()->create([
                    'user_id' => auth()->id(),
                    'remark' => "Admin Override: Activity quantity reduced from {$task->qty} to {$data['qty']}."
                ]);
            }
        }

        if ($request->has('dependencies')) {
            $task->predecessors()->sync($request->dependencies);
        }

        if ($task->assigned_to && (int) $task->assigned_to !== (int) $oldAssignedTo) {
            $user = \App\Models\User::find($task->assigned_to);
            if ($user && (int) $user->id !== (int) auth()->id()) {
                $user->notify(new TaskAssigned($task));
            }
        }
        if ($task->phase) {
            $task->phase->syncProgress();
        }
        $task->project->syncProgress();

        $task->load(['assignedUser', 'predecessors', 'updates.user', 'phase', 'editRequests.user'])->append('has_pending_edit');

        return response()->json($task);
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $project = $task->project;
        $phase = $task->phase;

        $task->delete();

        if ($phase) {
            $phase->syncProgress();
        }
        $project->syncProgress();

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
            $project->syncProgress();
        }

        return response()->json(['message' => 'Tasks reordered']);
    }

    public function updateProgress(Request $request, Task $task)
    {
        $this->authorize('updateProgress', $task);

        $validated = $request->validate([
            'accomplished_qty' => 'required|numeric',
            'actual_amount' => 'required|numeric|min:0.01', // Must be greater than 0
            'proof_image.*' => 'nullable|image|max:10240', // Validate each image
            'remarks' => 'nullable|string',
            'update_date' => 'nullable|date'
        ], [
            'actual_amount.min' => 'Actual amount must be greater than 0.'
        ]);

        $updateDate = now();
        if ($task->project->is_historical && $request->filled('update_date')) {
            $pickedDate = \Carbon\Carbon::parse($request->update_date);
            
            // Check if date is earlier than project start date
            if ($task->project->start_date && $pickedDate->isBefore(\Carbon\Carbon::parse($task->project->start_date))) {
                return response()->json([
                    'message' => 'Update date cannot be earlier than the project start date (' . \Carbon\Carbon::parse($task->project->start_date)->format('M d, Y') . ').'
                ], 422);
            }

            // Check if date is in the future
            if ($pickedDate->isFuture()) {
                return response()->json([
                    'message' => 'Update date cannot be in the future.'
                ], 422);
            }

            $updateDate = $pickedDate->setTime(12, 0, 0);
        }

        $accomplishedQty = $validated['accomplished_qty'];
        $actualAmount = $validated['actual_amount'];
        $proofImages = [];

        if ($request->hasFile('proof_image')) {
            foreach ($request->file('proof_image') as $file) {
                $proofImages[] = $file->store('proofs', 'public');
            }
        }

        // --- REVERSE PROGRESS (NEGATIVE PROGRESS) APPROVAL START ---
        // If they are adding negative progress or effectively lowering it
        if ($accomplishedQty < 0) {
            $isOwner = $task->project->workspace && $task->project->workspace->user_id === auth()->id();
            $membership = $task->project->workspace ? $task->project->workspace->teamMembers()->where('user_id', auth()->id())->first() : null;
            $isAdmin = $membership && $membership->role === 'Admin';
            
            if (!$isAdmin && !$isOwner) {
                abort(403, 'You do not have permission to deduct progress from an activity. Please contact the Project Manager.');
            } else {
                // If they are an admin, allow it, but attach an automatic remark noting the admin override
                $validated['remarks'] = "Admin Override (Progress Deduction): " . ($validated['remarks'] ?? 'No reason provided.');
            }
        }
        // --- END REVERSE PROGRESS ---

        // Calculate new cumulative values
        $oldProgress = $task->progress;
        $newCumulativeQty = $task->cumulative_accomplished_qty + $accomplishedQty;
        $newCumulativeAmount = $task->cumulative_actual_amount + $actualAmount;

        // Calculate Progress % (0-100)
        // Prevent division by zero
        $qty = $task->qty > 0 ? $task->qty : 1;

        // --- QUANTITY LIMIT CHECK ---
        if ($newCumulativeQty > $qty) {
            $project = $task->project;
            $membership = $project->teamMembers()->where('user_id', auth()->id())->first();
            $role = $membership ? $membership->role : '';
            
            if ($role !== 'Admin' && $project->user_id !== auth()->id()) {
                return response()->json([
                    'message' => "Update failed: Cumulative quantity ({$newCumulativeQty}) would exceed activity total quantity ({$qty})."
                ], 422);
            }
        }
        // --- END QUANTITY LIMIT CHECK ---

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

        $task->update([
            'cumulative_accomplished_qty' => $newCumulativeQty,
            'cumulative_actual_amount' => $newCumulativeAmount,
            'progress' => (int) $progressPercent,
            'status' => $newStatus,
            'last_update_date' => $updateDate
        ]);

        if ($task->project->is_historical && $request->filled('update_date')) {
            // Need to bypass Laravel's automatic updated_at which overrides to now()
            $task->timestamps = false;
            $task->updated_at = $updateDate;
            $task->save();
        }

        // Sync Progress
        if ($task->phase) {
            $task->phase->syncProgress();
            if (!$task->phase->is_locked) {
                $task->phase->update(['is_locked' => true]);
            }
        }
        $task->project->syncProgress();

        // --- AI ANOMALY DETECTION ---
        $isAnomaly = false;
        $anomalyScore = 0.0;
        $anomalyType = 'AI Detected Anomaly';
        $anomalyExplanation = 'Unusual data pattern detected by the ML model.';

        try {
            // Calculate features for ML
            $now = $updateDate->copy();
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

            // Apply a frequency multiplier to expected minimum productivity limits
            $updateFreq = $task->project->update_frequency ?? 'weekly';
            $freqMultiplier = 1.0;
            if ($updateFreq === 'daily')
                $freqMultiplier = 0.5; // Expected variance should be tight/strict
            if ($updateFreq === 'weekly')
                $freqMultiplier = 1.0; // Standard threshold
            if ($updateFreq === 'biweekly')
                $freqMultiplier = 1.5; // Wider expected threshold
            if ($updateFreq === 'monthly')
                $freqMultiplier = 2.0; // Very wide expected threshold

            // 1. Massive single jump on a multi-day task
            if ($progressAdded > (70 * $freqMultiplier) && $totalDays > 2) {
                $isAnomaly = true;
                $anomalyScore = -0.5;
                $anomalyType = 'Erroneous Progress Reporting / Data Input Discontinuity';
                $anomalyExplanation = 'A massive amount of progress (>70%) was added in a single update for a multi-day task.';
            }

            // 2. Suspiciously fast overall completion (e.g. hitting 50%+ on day 1 of a multi-day task)
            if ($elapsedDays <= 1 && $progressPercent >= (50 * $freqMultiplier) && $totalDays > 3) {
                $isAnomaly = true;
                $anomalyScore = -0.7;
                $anomalyType = 'Non-Conforming Reporting / Baseline Schedule Deviation';
                $anomalyExplanation = 'More than 50% completion claimed on the very first day of a multi-day schedule.';
            }

            // 3. Significantly ahead of schedule (over 40% ahead of expected progress)
            // Bypass for tasks with duration <= 2 days, as planned progress is volatile for short tasks.
            // Bypass for historical projects as data entry timing is not a real-time suspicion factor.
            if ($totalDays > 2 && !$task->project->is_historical && ($progressPercent - $plannedProgress) > (40 * $freqMultiplier)) {
                $isAnomaly = true;
                $anomalyScore = -0.4;
                $anomalyType = 'Aggressive Schedule Variance (Positive Variance)';
                $anomalyExplanation = 'Progress reported is more than 40% ahead of the mathematically planned schedule line.';
            }

            // 4. Massive overspending (Multiplier scaling concept applied to the CV threshold)
            if ($task->amount > 0 && $ac > ($task->amount * (1.1 + (0.1 / $freqMultiplier)))) {
                $isAnomaly = true;
                $anomalyScore = -0.6;
                $anomalyType = 'Cost Overrun / Budgetary Non-Compliance';
                $anomalyExplanation = 'Actual costs drastically exceeded the planned budget for this activity.';
            }

            // 5. Extremely poor productivity (burn money without progress)
            if ($prodRatio < (0.3 / $freqMultiplier) && $plannedProgress > 20) {
                $isAnomaly = true;
                $anomalyScore = -0.4;
                $anomalyType = 'Low Cost Performance Index (CPI) Efficiency';
                $anomalyExplanation = 'Substantial cost was incurred with unusually low physical progress reported.';
            }

            // 6. Extremely Late Update
            // If the update is occurring 30+ days after the supposed due date
            // Bypass for historical projects as bulk-uploading past data is a normal use case.
            $daysLate = $due->isBefore($now) ? $due->diffInDays($now) : 0;
            if (!$task->project->is_historical && $daysLate > 30) {
                $isAnomaly = true;
                $anomalyScore = -0.6;
                $anomalyType = 'Reporting Delinquency / Data Lag';
                $anomalyExplanation = 'This progress is being recorded more than 30 days after the scheduled due date.';
            }

            // 7. Micro-Update Spamming
            // Check if there are more than 4 updates today specifically for this task, each with very low progress (< 3%)
            if ($progressAdded < 3 && $progressAdded > 0) {
                $updatesTodayCount = \App\Models\TaskUpdate::where('task_id', $task->id)
                    ->whereDate('created_at', $now->toDateString())
                    ->count();

                if ($updatesTodayCount > 4) {
                    $isAnomaly = true;
                    $anomalyScore = -0.4;
                    $anomalyType = 'Excessive Reporting Frequency / Granular Inconsistency';
                    $anomalyExplanation = 'Multiple tiny progress updates (<3%) submitted in rapid succession on the same day.';
                }
            }

            // 8. Dead Task Resurrection
            // Task has been sitting at 0% for over 90% of its duration, and suddenly gets an update near the end
            if ($oldProgress == 0 && $elapsedDays >= ($totalDays * 0.9) && $totalDays > 5 && $progressAdded > 0) {
                $isAnomaly = true;
                $anomalyScore = -0.5;
                $anomalyType = 'Late Start / Stalled Activity Variance';
                $anomalyExplanation = 'Task had zero progress for 90% of its schedule and suddenly received an update right before the deadline.';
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
                        if ($anomalyType === 'AI Detected Anomaly') {
                            $anomalyType = 'Unusual Data Pattern Detected';
                            $anomalyExplanation = 'The Machine Learning model flagged this update based on historical irregularities in schedule, productivity, and cost variance metrics.';
                        }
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
        $update = new \App\Models\TaskUpdate([
            'user_id' => auth()->id(),
            'task_id' => $task->id,
            'accomplished_qty' => $accomplishedQty,
            'actual_amount' => $actualAmount,
            'progress_added_percent' => ($accomplishedQty / $qty) * 100,
            'proof_image_path' => $proofImages[0] ?? null,
            'proof_images' => $proofImages,
            'remarks' => $validated['remarks'] ?? null,
            'is_anomaly' => $isAnomaly,
            'anomaly_score' => $anomalyScore,
            'anomaly_metrics' => $isAnomaly ? [
                'type' => $anomalyType,
                'explanation' => $anomalyExplanation
            ] : null
        ]);

        if ($task->project->is_historical && $request->filled('update_date')) {
            $update->timestamps = false;
            $update->created_at = $updateDate;
            $update->updated_at = $updateDate;
        }
        $update->save();

        if ($isAnomaly) {
            $owner = $task->project->owner;
            if ($owner) {
                $owner->notify(new \App\Notifications\TaskAnomaly($task, $update, $anomalyType));
            }
            if ($task->assignedUser && $task->assignedUser->id !== ($owner->id ?? 0)) {
                $task->assignedUser->notify(new \App\Notifications\TaskAnomaly($task, $update, $anomalyType));
            }
        }

        // --- BUDGET INTEGRATION ---
        $budgetTx = new BudgetTransaction([
            'project_id' => $task->project_id,
            'task_id' => $task->id,
            'task_update_id' => $update->id, // Link to the specific update
            'category' => 'Activity Execution',
            'budgeted_amount' => $task->amount,
            'actual_amount' => $actualAmount,
            'description' => "Update: " . ($validated['remarks'] ?? $task->title),
            'date' => $updateDate,
            'type' => 'expense'
        ]);


        if ($task->project->is_historical && $request->filled('update_date')) {
            $budgetTx->timestamps = false;
            $budgetTx->created_at = $updateDate;
            $budgetTx->updated_at = $updateDate;
        }
        $budgetTx->save();
        // --- END BUDGET INTEGRATION ---

        return response()->json($task->load('updates'));
    }

    public function approve(Request $request, Task $task)
    {
        $this->authorize('approve', $task);

        $task->update([
            'status' => 'complete',
            'approved_by' => auth()->user()->name
        ]);

        return response()->json($task);
    }

    public function destroyProgress(Task $task, TaskUpdate $update)
    {
        $this->authorize('update', $task);

        // Optional: Ensure the update belongs to the task
        if ($update->task_id !== $task->id) {
            return response()->json(['message' => 'Update does not belong to this task.'], 403);
        }

        $update->delete();

        // Recalculate task progress based on remaining updates
        $task->recalculateProgress();

        return response()->json([
            'message' => 'Progress update deleted and task progress recalculated.',
            'task' => $task->load('updates')
        ]);
    }


    public function addRemark(Request $request, Task $task)
    {
        $this->authorize('addRemark', $task);

        $validated = $request->validate([
            'remark' => 'required|string|max:1000'
        ]);

        $remark = $task->remarks()->create([
            'user_id' => auth()->id(),
            'remark' => $validated['remark']
        ]);

        return response()->json($remark->load('user'), 201);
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

}
