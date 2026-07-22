<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimelineExtension extends Model
{
    use HasFactory;

    protected $fillable = [
        'phase_id',
        'user_id',
        'reasons',
        'suspension_date',
        'resumption_date',
        'remarks',
        'status',
        'approved_by'
    ];

    protected $casts = [
        'reasons' => 'array',
        'suspension_date' => 'date',
        'resumption_date' => 'date',
    ];

    public function phase()
    {
        return $this->belongsTo(Phase::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
