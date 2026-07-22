<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'workspace_id',
        'project_ids',
        'user_id',
        'role',
        'status',
        'permissions',
        'joined_at'
    ];

    protected $casts = [
        'permissions' => 'array',
        'project_ids' => 'array',
        'joined_at' => 'datetime'
    ];

    protected $appends = ['project_names', 'project_names_array'];

    public function getProjectNamesAttribute()
    {
        if (empty($this->project_ids)) {
            return null;
        }
        return Project::whereIn('id', $this->project_ids)->pluck('name')->implode(', ');
    }

    public function getProjectNamesArrayAttribute()
    {
        if (empty($this->project_ids)) {
            return [];
        }
        return Project::whereIn('id', $this->project_ids)->pluck('name')->toArray();
    }

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
