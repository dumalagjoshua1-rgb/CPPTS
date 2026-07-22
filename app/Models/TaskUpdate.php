<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskUpdate extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_id',
        'user_id',
        'accomplished_qty',
        'actual_amount',
        'progress_added_percent',
        'proof_image_path',
        'proof_images',
        'remarks',
        'is_anomaly',
        'anomaly_score',
        'anomaly_metrics'
    ];

    protected $casts = [
        'accomplished_qty' => 'decimal:2',
        'actual_amount' => 'decimal:2',
        'progress_added_percent' => 'decimal:2',
        'proof_images' => 'json',
        'is_anomaly' => 'boolean',
        'anomaly_score' => 'float',
        'anomaly_metrics' => 'json'
    ];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
