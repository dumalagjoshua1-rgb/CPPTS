<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProjectPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // Use query filtering in controller instead of policy for list
    }

    public function view(User $user, Project $project): bool
    {
        $isOwner = $project->workspace && $project->workspace->user_id === $user->id;
        if ($isOwner) return true;

        $membership = $project->workspace ? $project->workspace->teamMembers()->where('user_id', $user->id)->where('status', 'accepted')->first() : null;
        if (!$membership) return false;

        // Admins can see all projects in the workspace
        if ($membership->role === 'Admin' || (is_array($membership->permissions) && in_array('view_all_projects', $membership->permissions))) return true;

        // Others can only see their assigned project (or if it's a legacy workspace-wide assignment)
        return empty($membership->project_ids) || in_array((int)$project->id, array_map('intval', $membership->project_ids ?? []));
    }

    public function create(User $user, \App\Models\Workspace $workspace = null): bool
    {
        if (!$workspace) return true;
        
        $isOwner = $workspace->user_id === $user->id;
        if ($isOwner) return true;

        $membership = $workspace->teamMembers()->where('user_id', $user->id)->where('status', 'accepted')->first();
        if (!$membership) return false;

        // Admin can always create. Engineer only if they have specific workspace permission.
        if ($membership->role === 'Admin') return true;
        
        return $membership->role === 'Engineer' && $membership->permissions && in_array('create_project', $membership->permissions);
    }

    public function update(User $user, Project $project): bool
    {
        if ($project->status === 'archived') return false;

        $isOwner = $project->workspace && $project->workspace->user_id === $user->id;
        if ($isOwner) return true;

        $membership = $project->workspace ? $project->workspace->teamMembers()->where('user_id', $user->id)->where('status', 'accepted')->first() : null;
        if (!$membership) return false;

        // Admins can update project settings (Governance)
        if ($membership->role === 'Admin') return true;

        // Engineers can update if assigned to this project
        if ($membership->role === 'Engineer') {
            return empty($membership->project_ids) || in_array((int)$project->id, array_map('intval', $membership->project_ids ?? []));
        }

        return false;
    }

    public function delete(User $user, Project $project): bool
    {
        if ($project->status === 'archived') return false;
        
        $isOwner = $project->workspace && $project->workspace->user_id === $user->id;
        if ($isOwner) return true;

        $membership = $project->workspace ? $project->workspace->teamMembers()->where('user_id', $user->id)->where('status', 'accepted')->first() : null;
        if (!$membership) return false;

        return $membership->role === 'Admin';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Project $project): bool
    {
        $isOwner = $project->workspace && $project->workspace->user_id === $user->id;
        if ($isOwner) return true;

        $membership = $project->workspace ? $project->workspace->teamMembers()->where('user_id', $user->id)->where('status', 'accepted')->first() : null;
        if (!$membership) return false;

        return $membership->role === 'Admin';
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Project $project): bool
    {
        return $project->workspace && $project->workspace->user_id === $user->id;
    }
}
