<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'phase_id',
        'title',
        'description',
        'status',
        'priority',
        'assigned_to',
        'due_date',
        'order',
        'item_no',
        'qty',
        'unit',
        'amount',
        'weight',
        'assigned_date',
        'progress',
        'cumulative_accomplished_qty',
        'cumulative_actual_amount',
        'last_update_date',
        'approved_by',
        'is_sticky_critical',
        'is_spl'
    ];

    protected $casts = [
        'due_date' => 'date',
        'order' => 'integer',
        'qty' => 'decimal:2',
        'amount' => 'decimal:2',
        'weight' => 'decimal:2',
        'cumulative_accomplished_qty' => 'decimal:2',
        'cumulative_actual_amount' => 'decimal:2',
        'assigned_date' => 'date',
        'last_update_date' => 'date',
        'progress' => 'integer',
        'is_sticky_critical' => 'boolean',
        'is_spl' => 'boolean'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function phase()
    {
        return $this->belongsTo(Phase::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function budgetTransactions()
    {
        return $this->hasMany(BudgetTransaction::class);
    }

    public function updates()
    {
        return $this->hasMany(TaskUpdate::class)->latest();
    }

    public function predecessors()
    {
        return $this->belongsToMany(Task::class, 'task_dependencies', 'task_id', 'depends_on_task_id');
    }

    public function dependencies()
    {
        return $this->belongsToMany(Task::class, 'task_dependencies', 'depends_on_task_id', 'task_id');
    }

    public function remarks()
    {
        return $this->hasMany(TaskRemark::class)->latest();
    }

    public function editRequests()
    {
        return $this->hasMany(ActivityEditRequest::class);
    }

    public function getHasPendingEditAttribute()
    {
        return $this->editRequests()->where('status', 'pending')->exists();
    }

    /**
     * Recalculates the task's progress based on its updates history.
     * This ensures data consistency after a TaskUpdate is deleted or modified.
     */
    public function recalculateProgress()
    {
        $updates = $this->updates()->get();

        $cumulativeQty = $updates->sum('accomplished_qty');
        $cumulativeAmount = $updates->sum('actual_amount');

        $qty = $this->qty > 0 ? $this->qty : 1;
        $progressPercent = min(100, max(0, ($cumulativeQty / $qty) * 100));

        $newStatus = $this->status;
        if ($progressPercent >= 100) {
            $newStatus = 'review';
        } elseif ($progressPercent > 0) {
            if ($newStatus === 'todo') {
                $newStatus = 'in_progress';
            }
        } else {
            $newStatus = 'todo';
        }

        $this->update([
            'cumulative_accomplished_qty' => $cumulativeQty,
            'cumulative_actual_amount' => $cumulativeAmount,
            'progress' => (int) $progressPercent,
            'status' => $newStatus,
            'last_update_date' => $updates->max('created_at') ?: $this->assigned_date
        ]);

        if ($this->phase) {
            $this->phase->syncProgress();
        }
        $this->project->syncProgress();

        return $this;
    }

    public function getScheduleStatusAttribute()
    {
        $now = \Carbon\Carbon::now()->startOfDay();
        
        // If historical, use this task's last update or project's last update
        if ($this->project && $this->project->is_historical) {
            if (!$this->last_update_date && $this->progress < 100) {
                // For historical projects: if this task hasn't been updated yet, it's On Track
                return ['label' => 'On Track', 'color' => '#2ecc71', 'dot' => '🟢'];
            }
            $refDate = $this->last_update_date ?: ($this->project->tasks()->max('last_update_date'));
            
            if ($refDate) {
                $now = \Carbon\Carbon::parse($refDate)->startOfDay();
            } else {
                // If no updates yet anywhere in the project, use assigned_date as reference
                $now = $this->assigned_date ? \Carbon\Carbon::parse($this->assigned_date)->startOfDay() : $now;
            }
        }

        $start = $this->assigned_date ? \Carbon\Carbon::parse($this->assigned_date)->startOfDay() : null;
        $end = $this->due_date ? \Carbon\Carbon::parse($this->due_date)->startOfDay() : null;

        if (!$start || !$end) {
            if ($this->progress >= 100) {
                return ['label' => 'Completed', 'color' => '#2ecc71', 'dot' => '🟢'];
            }
            return ['label' => 'On Track', 'color' => '#2ecc71', 'dot' => '🟢'];
        }

        // Logic for 100% completed
        if ($this->progress >= 100) {
            // Check if it was delayed. We use last_update_date as the date it was completed.
            $completionDate = $this->last_update_date ? \Carbon\Carbon::parse($this->last_update_date)->startOfDay() : $now;
            if ($completionDate->gt($end)) {
                return ['label' => 'Completed (Delayed)', 'color' => '#e74c3c', 'dot' => '🔴'];
            }
            return ['label' => 'Completed', 'color' => '#2ecc71', 'dot' => '🟢'];
        }

        // Logic for "Delayed" based on the established reference date
        if ($now->gt($end) && $this->progress < 100) {
            return ['label' => 'Delayed', 'color' => '#e74c3c', 'dot' => '🔴'];
        }

        $totalDays = $start->diffInDays($end) ?: 1;
        $elapsedDays = $start->diffInDays($now, false);
        
        $planned = $totalDays > 0 ? min(100, max(0, ($elapsedDays / $totalDays) * 100)) : 0;
        $actual = $this->progress ?? 0;
        $variance = $actual - $planned;

        if ($variance < -15) {
            return ['label' => 'Delayed', 'color' => '#e74c3c', 'dot' => '🔴'];
        } elseif ($variance < -2) {
            return ['label' => 'At Risk', 'color' => '#f39c12', 'dot' => '🟡'];
        }

        return ['label' => 'On Track', 'color' => '#2ecc71', 'dot' => '🟢'];
    }
}
