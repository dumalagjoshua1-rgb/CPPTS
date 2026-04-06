<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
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
        'is_sticky_critical'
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
        'is_sticky_critical' => 'boolean'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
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
}
