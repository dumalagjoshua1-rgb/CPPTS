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
        $isOwner = $project->workspace && $project->workspace->user_id === $user->id;
        if ($isOwner) return true;

        $membership = $project->workspace ? $project->workspace->teamMembers()->where('user_id', $user->id)->where('status', 'accepted')->first() : null;
        if (!$membership) return false;

        // Admins can view all
        if ($membership->role === 'Admin') return true;

        // Others only assigned
        return empty($membership->project_ids) || in_array((int)$project->id, array_map('intval', $membership->project_ids));
    }

    public function view(User $user, Task $task): bool
    {
        return $this->viewAny($user, $task->project);
    }

    public function create(User $user, Project $project): bool
    {
        if ($project->status === 'archived') return false;

        $isOwner = $project->workspace && $project->workspace->user_id === $user->id;
        if ($isOwner) return true;

        $membership = $project->workspace ? $project->workspace->teamMembers()->where('user_id', $user->id)->where('status', 'accepted')->first() : null;
        if (!$membership) return false;

        // Check for specific manage_activities permission
        if (is_array($membership->permissions) && in_array('manage_activities', $membership->permissions)) {
            return empty($membership->project_ids) || in_array((int)$project->id, array_map('intval', $membership->project_ids));
        }

        // Only Engineer assigned to this project can create activities (Legacy/Default)
        if ($membership->role === 'Engineer') {
            return empty($membership->project_ids) || in_array((int)$project->id, array_map('intval', $membership->project_ids));
        }

        return false;
    }

    public function update(User $user, Task $task): bool
    {
        $project = $task->project;
        if ($project->status === 'archived') return false;

        $isOwner = $project->workspace && $project->workspace->user_id === $user->id;
        if ($isOwner) return true;

        $membership = $project->workspace ? $project->workspace->teamMembers()->where('user_id', $user->id)->where('status', 'accepted')->first() : null;
        if (!$membership) return false;

        $role = $membership->role;
        $isAssignedToProject = empty($membership->project_ids) || in_array((int)$project->id, array_map('intval', $membership->project_ids));

        if (!$isAssignedToProject) return false;

        // Check for specific manage_activities permission
        if (is_array($membership->permissions) && in_array('manage_activities', $membership->permissions)) return true;

        return false;
    }

    public function updateProgress(User $user, Task $task): bool
    {
        $project = $task->project;
        if ($project->status === 'archived') return false;

        $isOwner = $project->workspace && $project->workspace->user_id === $user->id;
        if ($isOwner) return true;

        $membership = $project->workspace ? $project->workspace->teamMembers()->where('user_id', $user->id)->where('status', 'accepted')->first() : null;
        if (!$membership) return false;

        $role = $membership->role;
        $isAssignedToProject = empty($membership->project_ids) || in_array((int)$project->id, array_map('intval', $membership->project_ids));

        if (!$isAssignedToProject) return false;

        if ($this->update($user, $task)) return true;

        // Contractor can update progress if assigned to the task, or assigned to the phase.
        // If neither the task nor the phase has specific assignments, allow any project contractor to update.
        if ($role === 'Contractor') {
            // 1. Task-level specific assignment
            if ($task->assigned_to) {
                return (int) $task->assigned_to === (int) $user->id;
            }

            // 2. Phase-level specific assignment
            if ($task->phase_id) {
                $phaseHasAssignments = $task->phase->users()->exists();
                if ($phaseHasAssignments) {
                    return $task->phase->users()->where('users.id', $user->id)->exists();
                }
            }

            // 3. Fallback: If neither task nor phase has assignments, anyone on the project team can update.
            $taskHasAssignments = $task->assigned_to !== null;
            $phaseHasAssignments = $task->phase_id ? $task->phase->users()->exists() : false;

            if (!$taskHasAssignments && !$phaseHasAssignments) {
                return true;
            }
        }

        return false;
    }

    public function approve(User $user, Task $task): bool
    {
        $project = $task->project;
        if ($project->status === 'archived') return false;

        $isOwner = $project->workspace && $project->workspace->user_id === $user->id;
        if ($isOwner) return true;

        $membership = $project->workspace ? $project->workspace->teamMembers()->where('user_id', $user->id)->where('status', 'accepted')->first() : null;
        if (!$membership) return false;

        // Check for specific approve_reporting permission
        if (is_array($membership->permissions) && in_array('approve_reporting', $membership->permissions)) {
            return empty($membership->project_ids) || in_array((int)$project->id, array_map('intval', $membership->project_ids));
        }

        // ONLY Engineers assigned to this project can approve reporting (Legacy/Default)
        if ($membership->role === 'Engineer') {
            return empty($membership->project_ids) || in_array((int)$project->id, array_map('intval', $membership->project_ids));
        }

        return false;
    }

    public function delete(User $user, Task $task): bool
    {
        return $this->create($user, $task->project);
    }

    public function restore(User $user, Task $task): bool
    {
        return $this->delete($user, $task);
    }

    public function forceDelete(User $user, Task $task): bool
    {
        return $this->delete($user, $task);
    }

    public function addRemark(User $user, Task $task): bool
    {
        $project = $task->project;
        $isOwner = $project->workspace && $project->workspace->user_id === $user->id;
        if ($isOwner) return true;

        $membership = $project->workspace ? $project->workspace->teamMembers()->where('user_id', $user->id)->where('status', 'accepted')->first() : null;
        if (!$membership) return false;

        $role = $membership->role;
        $isAssignedToProject = empty($membership->project_ids) || in_array((int)$project->id, array_map('intval', $membership->project_ids));

        if (!$isAssignedToProject) return false;

        // Check for specific add_remarks permission
        if (is_array($membership->permissions) && in_array('add_remarks', $membership->permissions)) return true;

        // Engineer and Contractor can add remarks. Admin and Client are view-only.
        return in_array($role, ['Engineer', 'Contractor']);
    }
}
