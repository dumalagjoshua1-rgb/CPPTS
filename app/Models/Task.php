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
        'assigned_date',
        'progress',
        'is_sticky_critical'
    ];

    protected $casts = [
        'due_date' => 'date',
        'order' => 'integer',
        'qty' => 'decimal:2',
        'amount' => 'decimal:2',
        'assigned_date' => 'date',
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
}
