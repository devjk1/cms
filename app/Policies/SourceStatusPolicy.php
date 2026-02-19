<?php

namespace App\Policies;

use App\Models\SourceStatus;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SourceStatusPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user
            ? $user->hasRole('Admin')
            : $user->can('update pages');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, SourceStatus $sourceStatus): bool
    {
        //
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        //
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, SourceStatus $sourceStatus): bool
    {
        //
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, SourceStatus $sourceStatus): bool
    {
        //
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, SourceStatus $sourceStatus): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, SourceStatus $sourceStatus): bool
    {
        //
    }
}
