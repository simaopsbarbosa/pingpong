<?php

namespace App\Policies;

use App\Models\User;

class ModerationPolicy
{
    /**
     * Determine whether the user can view moderation reports.
     */
    public function viewReports(User $user): bool
    {
        return $user->canModerate();
    }

    /**
     * Determine whether the user can warn another user.
     */
    public function warnUser(User $user): bool
    {
        return $user->canModerate();
    }

    /**
     * Determine whether the user can suspend another user.
     */
    public function suspendUser(User $user): bool
    {
        return $user->canModerate();
    }

    /**
     * Determine whether the user can unsuspend another user.
     */
    public function unsuspendUser(User $user): bool
    {
        return $user->canModerate();
    }
}
