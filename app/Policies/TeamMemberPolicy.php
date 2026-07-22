<?php

namespace App\Policies;

use App\Models\Workspace;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TeamMemberPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user, Workspace $workspace): bool
    {
        return $user->id === $workspace->user_id ||
            $workspace->teamMembers()->where('user_id', $user->id)->where('status', 'accepted')->exists();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, TeamMember $teamMember): bool
    {
        $workspace = $teamMember->workspace;
        return $user->id === $workspace->user_id ||
            $workspace->teamMembers()->where('user_id', $user->id)->where('status', 'accepted')->exists();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Workspace $workspace): bool
    {
        if ($user->id === $workspace->user_id)
            return true;

        return $workspace->teamMembers()
            ->where('user_id', $user->id)
            ->where('role', 'Admin')
            ->where('status', 'accepted')
            ->exists();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, TeamMember $teamMember): bool
    {
        $workspace = $teamMember->workspace;

        // Owners can update anyone. Admins can update others but not owner.
        if ($user->id === $workspace->user_id)
            return true;

        // If Admin, check if they are trying to update owner (forbidden)
        if ($teamMember->user_id === $workspace->user_id)
            return false;

        return $workspace->teamMembers()
            ->where('user_id', $user->id)
            ->where('role', 'Admin')
            ->where('status', 'accepted')
            ->exists();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, TeamMember $teamMember): bool
    {
        $workspace = $teamMember->workspace;

        if ($user->id === $workspace->user_id)
            return true;

        if ($teamMember->user_id === $workspace->user_id)
            return false;

        return $workspace->teamMembers()
            ->where('user_id', $user->id)
            ->where('role', 'Admin')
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
