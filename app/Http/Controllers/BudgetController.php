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
        $this->authorize('viewAny', [BudgetTransaction::class, $project]);

        $validTransactions = $project->budgetTransactions()->with('task')->latest()->get();
        
        $totalSpent = $validTransactions->where('type', 'expense')->sum('actual_amount');
        
        return response()->json([
            'summary' => [
                'total_budget' => $project->budget,
                'total_spent' => $totalSpent
            ],
            'transactions' => $validTransactions,
            'tasks' => $project->tasks()->select('id', 'item_no', 'description', 'amount')->get()
        ]);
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
