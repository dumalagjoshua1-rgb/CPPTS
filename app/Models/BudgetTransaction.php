<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'task_id',
        'task_update_id',
        'category',
        'budgeted_amount',
        'actual_amount',
        'description',
        'date',
        'type'
    ];


    protected $casts = [
        'date' => 'date',
        'budgeted_amount' => 'decimal:2',
        'actual_amount' => 'decimal:2'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function taskUpdate()
    {
        return $this->belongsTo(TaskUpdate::class);
    }
}

