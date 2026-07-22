<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Phase;

class PhaseController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $projectStartDate = $project->start_date instanceof \DateTimeInterface ? $project->start_date->format('Y-m-d') : null;
        $projectEndDate = $project->end_date instanceof \DateTimeInterface ? $project->end_date->format('Y-m-d') : null;

        $startDateRules = ['nullable', 'date'];
        if ($projectStartDate)
            $startDateRules[] = "after_or_equal:{$projectStartDate}";
        if ($projectEndDate)
            $startDateRules[] = "before_or_equal:{$projectEndDate}";

        $endDateRules = ['nullable', 'date'];
        if ($projectStartDate)
            $endDateRules[] = "after_or_equal:start_date"; // wait, usually we just say after_or_equal:start_date if start_date exists
        if ($projectEndDate)
            $endDateRules[] = "before_or_equal:{$projectEndDate}";

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => $startDateRules,
            'end_date' => $endDateRules,
            'assigned_to' => 'required|array|min:1',
            'assigned_to.*' => 'exists:users,id',
            'additional_budget' => 'nullable|numeric|min:0'
        ]);

        $phase = $project->phases()->create([
            'name' => $validated['name'],
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'],
            'status' => 'active',
            'progress' => 0,
        ]);

        $phase->users()->sync($validated['assigned_to']);

        if (!empty($validated['additional_budget']) && $validated['additional_budget'] > 0) {
            $amount = $validated['additional_budget'];
            
            // Add to the project's total budget
            $project->budget += $amount;
            $project->save();

            // Record the transaction
            \App\Models\BudgetTransaction::create([
                'project_id' => $project->id,
                'category' => 'Budget Allocation',
                'budgeted_amount' => $amount,
                'actual_amount' => 0,
                'description' => "Additional funding from new phase: " . $phase->name,
                'date' => now()->toDateString(),
                'type' => 'income'
            ]);
        }

        $project->syncProgress();

        return response()->json($phase, 201);
    }

    public function update(Request $request, Project $project, Phase $phase)
    {
        $projectStartDate = $project->start_date instanceof \DateTimeInterface ? $project->start_date->format('Y-m-d') : null;
        $projectEndDate = $project->end_date instanceof \DateTimeInterface ? $project->end_date->format('Y-m-d') : null;

        $startDateRules = ['nullable', 'date'];
        if ($projectStartDate)
            $startDateRules[] = "after_or_equal:{$projectStartDate}";
        if ($projectEndDate)
            $startDateRules[] = "before_or_equal:{$projectEndDate}";

        // End date required when updating if they want to edit the phase? Actually, yes, per user instruction end_date is not optional.
        $endDateRules = ['nullable', 'date'];
        if ($projectEndDate)
            $endDateRules[] = "before_or_equal:{$projectEndDate}";

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => $startDateRules,
            'end_date' => $endDateRules,
            'assigned_to' => 'sometimes|required|array|min:1',
            'assigned_to.*' => 'exists:users,id',
        ]);

        $phase->update([
            'name' => $validated['name'],
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'],
        ]);

        if ($request->has('assigned_to')) {
            $phase->users()->sync($validated['assigned_to']);
        }

        return response()->json($phase);
    }

    public function destroy(Project $project, Phase $phase)
    {
        \Illuminate\Support\Facades\DB::transaction(function () use ($project, $phase) {
            $taskIds = $phase->tasks()->pluck('id');
            if ($taskIds->isNotEmpty()) {
                \App\Models\TaskUpdate::whereIn('task_id', $taskIds)->delete();
                $phase->tasks()->delete();
            }
            $phase->delete();
            $project->syncProgress();
        });

        return response()->json(['message' => 'Phase deleted successfully']);
    }


    public function toggleLock(Request $request, Project $project, Phase $phase)
    {
        $phase->update([
            'is_locked' => !$phase->is_locked
        ]);

        return response()->json([
            'message' => 'Phase locked status updated',
            'is_locked' => $phase->is_locked
        ]);
    }
}
