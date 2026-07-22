<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function projects()
    {
        return $this->hasMany(Project::class); // Projects owned by user
    }

    public function teamMemberships()
    {
        return $this->hasMany(TeamMember::class); // Projects user is a member of
    }

    public function workspaces()
    {
        return $this->hasMany(Workspace::class);
    }

    public function memberWorkspaces()
    {
        return $this->belongsToMany(Workspace::class, 'team_members', 'user_id', 'workspace_id')
                    ->withPivot('role', 'status', 'permissions', 'joined_at')
                    ->wherePivot('status', 'accepted');
    }

    // Projects they can access because they are part of a workspace
    public function accessibleProjects()
    {
        $workspaceIds = $this->memberWorkspaces()->pluck('workspaces.id')->concat($this->workspaces()->pluck('id'));
        return Project::whereIn('workspace_id', $workspaceIds);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }
}
