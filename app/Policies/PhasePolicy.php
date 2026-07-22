<?php

namespace App\Policies;

use App\Models\Phase;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PhasePolicy
{
    public function viewAny(User $user, \App\Models\Project $project): bool
    {
        $isOwner = $project->workspace && $project->workspace->user_id === $user->id;
        if ($isOwner) return true;

        $membership = $project->workspace ? $project->workspace->teamMembers()->where('user_id', $user->id)->where('status', 'accepted')->first() : null;
        if (!$membership) return false;

        // Admins can view all
        if ($membership->role === 'Admin') return true;

        // Others only assigned
        return empty($membership->project_ids) || in_array((int)$project->id, array_map('intval', $membership->project_ids ?? []));
    }

    public function view(User $user, Phase $phase): bool
    {
        return $this->viewAny($user, $phase->project);
    }

    public function create(User $user, \App\Models\Project $project): bool
    {
        if ($project->status === 'archived') return false;

        $isOwner = $project->workspace && $project->workspace->user_id === $user->id;
        if ($isOwner) return true;
        
        $membership = $project->workspace ? $project->workspace->teamMembers()->where('user_id', $user->id)->where('status', 'accepted')->first() : null;
        if (!$membership) return false;

        // Check for specific manage_phases permission
        if (is_array($membership->permissions) && in_array('manage_phases', $membership->permissions)) {
            return empty($membership->project_ids) || in_array((int)$project->id, array_map('intval', $membership->project_ids ?? []));
        }

        // Only Engineer assigned to this project can create phases (Legacy/Default)
        if ($membership->role === 'Engineer') {
            return empty($membership->project_ids) || in_array((int)$project->id, array_map('intval', $membership->project_ids ?? []));
        }

        return false;
    }

    public function update(User $user, Phase $phase, \App\Models\Project $project = null): bool
    {
        return $this->create($user, $project ?? $phase->project);
    }

    public function delete(User $user, Phase $phase, \App\Models\Project $project = null): bool
    {
        $project = $project ?? $phase->project;
        return $this->create($user, $project);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Phase $phase): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Phase $phase): bool
    {
        return false;
    }
}
