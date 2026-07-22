<?php

namespace App\Policies;

use App\Models\BudgetTransaction;
use App\Models\Project; // Added this import
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BudgetTransactionPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user, Project $project): bool
    {
        if ($project->workspace && $project->workspace->user_id === $user->id)
            return true;

        $membership = $project->workspace ? $project->workspace->teamMembers()->where('user_id', $user->id)->first() : null;
        if (!$membership || $membership->status !== 'accepted')
            return false;

        $role = $membership->role;
        if ($role === 'Admin')
            return true;

        $perms = $membership->permissions ?? [];
        return !in_array('view_only', $perms); // If not strictly view only, assume they can see budget.
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, BudgetTransaction $budgetTransaction): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Project $project): bool
    {
        if ($project->workspace && $project->workspace->user_id === $user->id)
            return true;

        $membership = $project->workspace ? $project->workspace->teamMembers()->where('user_id', $user->id)->first() : null;
        if (!$membership || $membership->status !== 'accepted')
            return false;

        $role = $membership->role;
        if ($role === 'Admin')
            return true;

        $perms = $membership->permissions ?? [];
        return in_array('update_activity', $perms); // Let's proxy budget creation power with activity update for now.
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, BudgetTransaction $budgetTransaction): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, BudgetTransaction $budgetTransaction): bool
    {
        $project = $budgetTransaction->project;
        if ($project->workspace && $project->workspace->user_id === $user->id)
            return true;

        $membership = $project->workspace ? $project->workspace->teamMembers()->where('user_id', $user->id)->first() : null;
        if (!$membership || $membership->status !== 'accepted')
            return false;

        $role = $membership->role;
        if ($role === 'Admin')
            return true;

        $perms = $membership->permissions ?? [];
        return in_array('update_activity', $perms);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, BudgetTransaction $budgetTransaction): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, BudgetTransaction $budgetTransaction): bool
    {
        return false;
    }
}
