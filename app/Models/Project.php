<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'workspace_id',
        'user_id',
        'name',
        'description',
        'location',
        'budget',
        'start_date',
        'end_date',
        'status',
        'progress',
        'update_frequency',
        'is_historical',
        'coordinates',
        'contract_id',
        'fiscal_year'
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

    public function phases()
    {
        return $this->hasMany(Phase::class);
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

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    public function folderSettings()
    {
        return $this->hasMany(FolderSetting::class);
    }

    public function syncProgress()
    {
        $tasks = $this->tasks()->get();
        if ($tasks->isEmpty()) {
            $this->update(['progress' => 0]);
            return 0;
        }

        $totalTaskAmount = $tasks->sum('amount');
        $totalProgress = 0;
        $totalTasks = $tasks->count();

        foreach ($tasks as $task) {
            $weight = (float) $task->weight;

            // Recalculate weight based on total tasks amount, not total project budget
            if ($totalTaskAmount > 0) {
                $weight = ($task->amount / $totalTaskAmount) * 100;
                if ($weight != $task->weight) {
                    $task->update(['weight' => $weight]);
                }
            } else {
                // Fallback to equal weight if no amounts are set
                $weight = (1 / $totalTasks) * 100;
            }

            $totalProgress += ($task->progress / 100) * $weight;
        }

        $newProgress = min(100, (int) round($totalProgress));
        $this->update(['progress' => $newProgress]);
        $this->autoUpdateStatus();

        return $newProgress;
    }

    public function autoUpdateStatus()
    {
        // If archived, we don't change status automatically unless explicitly asked
        if ($this->status === 'archived') {
            return;
        }

        $now = \Carbon\Carbon::now()->startOfDay();
        $end = $this->end_date ? \Carbon\Carbon::parse($this->end_date)->startOfDay() : null;

        if ($this->progress >= 100) {
            $this->update(['status' => 'completed']);
        } elseif ($end && $now->gt($end)) {
            $this->update(['status' => 'behind']);
        } else {
            $this->update(['status' => 'active']);
        }
    }

    public function getHasAnomalyAttribute()
    {
        return $this->tasks()->whereHas('updates', function ($query) {
            $query->where('is_anomaly', true);
        })->exists();
    }

    public function getLiquidatedDamagesAttribute()
    {
        if (!$this->end_date) {
            return 0;
        }

        $dueDate = \Carbon\Carbon::parse($this->end_date)->startOfDay();
        $comparisonDate = \Carbon\Carbon::now()->startOfDay();

        // If completed or historical, use the latest recorded update date as the "finish line"
        if ($this->progress >= 100 || $this->is_historical) {
            $lastUpdateDate = $this->tasks()->max('last_update_date');
            
            // If no updates recorded, we can't mathematically prove it was late
            if (!$lastUpdateDate) {
                return 0;
            }
            
            $comparisonDate = \Carbon\Carbon::parse($lastUpdateDate)->startOfDay();
        }

        if ($comparisonDate->gt($dueDate)) {
            $daysLate = $comparisonDate->diffInDays($dueDate);
            // Formula: 1/10 of 1% (0.001) of the total budget per day
            $multiplier = 0.001;
            return ($this->budget * $multiplier) * $daysLate;
        }

        return 0;
    }

    public function getPlannedProgressAttribute()
    {
        $now = \Carbon\Carbon::now()->startOfDay();

        // If historical, use the latest recorded update date as the "reference now"
        if ($this->is_historical) {
            $lastUpdateDate = $this->tasks()->max('last_update_date');
            if ($lastUpdateDate) {
                $now = \Carbon\Carbon::parse($lastUpdateDate)->startOfDay();
            } else {
                // If no updates yet, use start_date as reference so it doesn't show delayed
                $now = $this->start_date ? \Carbon\Carbon::parse($this->start_date)->startOfDay() : $now;
            }
        }

        $start = $this->start_date ? \Carbon\Carbon::parse($this->start_date)->startOfDay() : null;
        $end = $this->end_date ? \Carbon\Carbon::parse($this->end_date)->endOfDay() : null;

        if (!$start || !$end) {
            return 0;
        }

        if ($now->lt($start)) {
            return 0;
        }

        if ($now->gt($end)) {
            return 100;
        }

        $totalDays = $start->diffInDays($end) ?: 1;
        $elapsedDays = $start->diffInDays($now, false);

        return min(100, max(0, (int) round(($elapsedDays / $totalDays) * 100)));
    }

    public function getScheduleStatusAttribute()
    {
        $now = \Carbon\Carbon::now()->startOfDay();
        
        // Compute the same reference date used by planned_progress
        if ($this->is_historical) {
            $lastUpdateDate = $this->tasks()->max('last_update_date');
            if ($lastUpdateDate) {
                $now = \Carbon\Carbon::parse($lastUpdateDate)->startOfDay();
            } else {
                $now = $this->start_date ? \Carbon\Carbon::parse($this->start_date)->startOfDay() : $now;
            }
        }

        $start = $this->start_date ? \Carbon\Carbon::parse($this->start_date)->startOfDay() : null;
        $end = $this->end_date ? \Carbon\Carbon::parse($this->end_date)->startOfDay() : null;

        if (!$start || !$end) {
            if ($this->progress >= 100) {
                return ['label' => 'Completed', 'color' => '#2ecc71', 'dot' => '🟢'];
            }
            return ['label' => 'On Track', 'color' => '#2ecc71', 'dot' => '🟢'];
        }

        if ($this->progress >= 100) {
            // Check if it was delayed. Use the latest task update as completion date.
            $lastTaskUpdate = $this->tasks()->max('last_update_date');
            $completionDate = $lastTaskUpdate ? \Carbon\Carbon::parse($lastTaskUpdate)->startOfDay() : $now;
            if ($completionDate->gt($end)) {
                return ['label' => 'Completed (Delayed)', 'color' => '#e74c3c', 'dot' => '🔴'];
            }
            return ['label' => 'Completed', 'color' => '#2ecc71', 'dot' => '🟢'];
        }

        $planned = $this->planned_progress;
        $actual = $this->progress;
        $variance = $actual - $planned;

        if ($this->end_date && $now->gt(\Carbon\Carbon::parse($this->end_date)) && $actual < 100) {
            return ['label' => 'Delayed', 'color' => '#e74c3c', 'dot' => '🔴'];
        }

        if ($variance < -15) {
            return ['label' => 'Delayed', 'color' => '#e74c3c', 'dot' => '🔴'];
        } elseif ($variance < -2) {
            return ['label' => 'At Risk', 'color' => '#f39c12', 'dot' => '🟡'];
        }

        return ['label' => 'On Track', 'color' => '#2ecc71', 'dot' => '🟢'];
    }
}
