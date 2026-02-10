<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TeamMemberPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user, Project $project): bool
    {
        return $user->id === $project->user_id || 
               $project->teamMembers()->where('user_id', $user->id)->where('status', 'accepted')->exists();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, TeamMember $teamMember): bool
    {
        $project = $teamMember->project;
        return $user->id === $project->user_id || 
               $project->teamMembers()->where('user_id', $user->id)->where('status', 'accepted')->exists();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Project $project): bool
    {
        if ($user->id === $project->user_id) return true;
        
        return $project->teamMembers()
                      ->where('user_id', $user->id)
                      ->where('role', 'pm')
                      ->where('status', 'accepted')
                      ->exists();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, TeamMember $teamMember): bool
    {
        $project = $teamMember->project;
        // Owners can update anyone. PMs can update others but not owner.
        if ($user->id === $project->user_id) return true;
        
        // If PM, check if they are trying to update owner (forbidden)
        if ($teamMember->user_id === $project->user_id) return false;

        return $project->teamMembers()
                      ->where('user_id', $user->id)
                      ->where('role', 'pm')
                      ->where('status', 'accepted')
                      ->exists();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, TeamMember $teamMember): bool
    {
        $project = $teamMember->project;
        if ($user->id === $project->user_id) return true;

        if ($teamMember->user_id === $project->user_id) return false;

        return $project->teamMembers()
                      ->where('user_id', $user->id)
                      ->where('role', 'pm')
                      ->where('status', 'accepted')
                      ->exists();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, TeamMember $teamMember): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, TeamMember $teamMember): bool
    {
        return false;
    }
}
