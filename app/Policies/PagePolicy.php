<?php

namespace App\Policies;

use App\Models\Page;
use App\Models\User;

class PagePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        if ($user === null) {
            return false;
        }
        if ($user->can('view unpublished pages')) {
            return true;
        }
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(?User $user, Page $page): bool
    {
        if (! is_null($page->published_at)) {
            return true;
        }
        if ($user === null) {
            return false;
        }
        if ($user->can('view unpublished pages')) {
            if ($user->can('view all pages')) {
                return true;
            } else if ($user->can('view own pages') && $user->id === $page->user_id) {
                return true;
            }
        }
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create pages');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Page $page): bool
    {
        if ($user->can('update all pages')) {
            return true;
        } else if ($user->can('update own pages') && $user->id === $page->user_id) {
            return true;
        }
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Page $page): bool
    {
        //
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Page $page): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Page $page): bool
    {
        //
    }
}
