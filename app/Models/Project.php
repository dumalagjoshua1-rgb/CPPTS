<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'location',
        'budget',
        'start_date',
        'end_date',
        'status',
        'progress'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'budget' => 'decimal:2',
        'progress' => 'integer'
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function budgetTransactions()
    {
        return $this->hasMany(BudgetTransaction::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function teamMembers()
    {
        return $this->hasMany(TeamMember::class);
    }

    public function syncProgress()
    {
        $tasks = $this->tasks()->get();
        if ($tasks->isEmpty()) {
            $this->update(['progress' => 0]);
            return 0;
        }

        $totalBudget = (float) $this->budget;
        $totalProgress = 0;

        foreach ($tasks as $task) {
            $weight = (float) $task->weight;

            // Fix: If weight is 0 but amount exists and project has budget, recalculate weight
            if ($weight <= 0 && $task->amount > 0 && $totalBudget > 0) {
                $weight = ($task->amount / $totalBudget) * 100;
                $task->update(['weight' => $weight]);
            }

            // If still 0 and no budget, fall back to equal weight for this specific calculation if needed?
            // Actually, keep it as is. If weight is 0, it contributes nothing.

            $totalProgress += ($task->progress / 100) * $weight;
        }

        $newProgress = min(100, (int) round($totalProgress));
        $this->update(['progress' => $newProgress]);

        return $newProgress;
    }
}
