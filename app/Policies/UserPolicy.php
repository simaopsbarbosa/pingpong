<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determine if the given user can view any users.
     * Only admins can view the user list.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'Admin';
    }

    /**
     * Determine if the given user can view another user.
     * Admins can view any user. Users can view their own profile.
     */
    public function view(User $user, User $model): bool
    {
        return $user->role === 'Admin' || $user->id === $model->id;
    }

    /**
     * Determine if the given user can create users.
     * Only admins can create users.
     */
    public function create(User $user): bool
    {
        return $user->role === 'Admin';
    }

    /**
     * Determine if the given user can update another user.
     * Admins can update any user. Users can update their own profile.
     */
    public function update(User $user, User $model): bool
    {
        return $user->role === 'Admin' || $user->id === $model->id;
    }

    /**
     * Determine if the given user can delete another user.
     * Only admins can delete users, and they cannot delete themselves.
     */
    public function delete(User $user, User $model): bool
    {
        return $user->role === 'Admin' && $user->id !== $model->id;
    }

    /**
     * Determine if the given user can promote/demote another user's role.
     * Only admins can change roles, and they cannot change their own role.
     */
    public function updateRole(User $user, User $model): bool
    {
        return $user->role === 'Admin' && $user->id !== $model->id;
    }

    /**
     * Determine if the given user can block another user.
     * Only admins can block users, and they cannot block themselves.
     */
    public function block(User $user, User $model): bool
    {
        return $user->role === 'Admin' && $user->id !== $model->id;
    }

    /**
     * Determine if the given user can unblock another user.
     * Only admins can unblock users, and they cannot unblock themselves.
     */
    public function unblock(User $user, User $model): bool
    {
        return $user->role === 'Admin' && $user->id !== $model->id;
    }
}
