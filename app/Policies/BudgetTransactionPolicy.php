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
        if ($user->id === $project->user_id) return true;

        $membership = $project->teamMembers()->where('user_id', $user->id)->first();
        if (!$membership || $membership->status !== 'accepted') return false;

        return in_array($membership->role, ['pm', 'engineer', 'client']);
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
        if ($user->id === $project->user_id) return true;

        $membership = $project->teamMembers()->where('user_id', $user->id)->first();
        if (!$membership || $membership->status !== 'accepted') return false;

        return in_array($membership->role, ['pm', 'engineer']);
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
        if ($user->id === $project->user_id) return true;

        $membership = $project->teamMembers()->where('user_id', $user->id)->first();
        if (!$membership || $membership->status !== 'accepted') return false;

        return in_array($membership->role, ['pm', 'engineer']);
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
