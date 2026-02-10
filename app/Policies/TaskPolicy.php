<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use App\Models\Project;
use Illuminate\Auth\Access\Response;

class TaskPolicy
{
    public function viewAny(User $user, Project $project): bool
    {
        return $user->id === $project->user_id ||
               $project->teamMembers()->where('user_id', $user->id)->exists();
    }

    public function view(User $user, Task $task): bool
    {
        $project = $task->project;
        return $user->id === $project->user_id ||
               $project->teamMembers()->where('user_id', $user->id)->exists();
    }

    public function create(User $user, Project $project): bool
    {
        $membership = $project->teamMembers()->where('user_id', $user->id)->first();
        if (!$membership && $user->id !== $project->user_id) return false;

        $role = $membership ? $membership->role : 'pm'; // owner acts as pm
        return in_array($role, ['pm', 'engineer']);
    }

    public function update(User $user, Task $task): bool
    {
        $project = $task->project;
        $membership = $project->teamMembers()->where('user_id', $user->id)->first();
        
        if (!$membership && $user->id !== $project->user_id) return false;
        
        $role = $membership ? $membership->role : 'pm';

        if (in_array($role, ['pm', 'engineer'])) return true;

        if ($role === 'contractor') {
            return (int)$task->assigned_to === (int)$user->id;
        }

        return false; // client is read-only
    }

    public function delete(User $user, Task $task): bool
    {
        $project = $task->project;
        if ($user->id === $project->user_id) return true;

        return $project->teamMembers()
                      ->where('user_id', $user->id)
                      ->where('role', 'pm')
                      ->exists();
    }

    public function restore(User $user, Task $task): bool
    {
        return $this->delete($user, $task);
    }

    public function forceDelete(User $user, Task $task): bool
    {
        return $this->delete($user, $task);
    }
}
