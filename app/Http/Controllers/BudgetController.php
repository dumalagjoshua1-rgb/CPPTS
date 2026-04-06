<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Project;
use App\Models\BudgetTransaction;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    public function index(Project $project)
    {
        $this->authorize('view', $project);

        $tasks = $project->tasks()->get();

        $totalProjectBudget = $project->budget;
        $totalAllocated = $tasks->sum('amount');
        $totalSpent = $tasks->sum('cumulative_actual_amount');

        return response()->json([
            'summary' => [
                'total_project_budget' => $totalProjectBudget,
                'total_allocated' => $totalAllocated,
                'total_spent' => $totalSpent
            ],
            'tasks' => $tasks
        ]);
    }

    public function report(Project $project)
    {
        $this->authorize('view', $project);
        $tasks = $project->tasks()->get();
        return view('workspace.budget_report', compact('project', 'tasks'));
    }

    public function store(Request $request, Project $project)
    {
        $this->authorize('create', [BudgetTransaction::class, $project]);

        $validated = $request->validate([
            'task_id' => 'nullable|exists:tasks,id',
            'date' => 'required|date',
            'actual_amount' => 'required|numeric|min:0',
            // These become optional/automatic if task_id is present
            'category' => 'nullable|required_without:task_id|string|max:255',
            'budgeted_amount' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'type' => 'nullable|in:expense,income',
        ]);

        if ($request->filled('task_id')) {
            $task = \App\Models\Task::find($validated['task_id']);
            $validated['description'] = $task->description;
            $validated['budgeted_amount'] = $task->amount;
            $validated['category'] = 'Activity Execution'; // Default category for activities
            $validated['type'] = 'expense';
        }

        $transaction = $project->budgetTransactions()->create($validated);

        return response()->json($transaction, 201);
    }

    public function destroy(BudgetTransaction $transaction)
    {
        $this->authorize('delete', $transaction);
        $transaction->delete();
        return response()->json(['message' => 'Transaction deleted']);
    }
}
