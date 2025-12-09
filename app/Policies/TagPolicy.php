<?php

namespace App\Policies;

use App\Models\Tag;
use App\Models\User;

class TagPolicy
{
    /**
     * Determine if the user can view any tags.
     */
    public function viewAny(User $user): bool
    {
        // All authenticated users can view tags
        return true;
    }

    /**
     * Determine if the user can view a specific tag.
     */
    public function view(User $user, Tag $tag): bool
    {
        // All authenticated users can view individual tags
        return true;
    }

    /**
     * Determine if the user can create tags.
     * Only admins can create new tags.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can update tags.
     * Only admins can update tags.
     */
    public function update(User $user, Tag $tag): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can delete tags.
     * Only admins can delete tags.
     */
    public function delete(User $user, Tag $tag): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can merge tags.
     * Only admins can merge tags.
     */
    public function merge(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can manage tag synonyms.
     * Only admins can add/remove synonyms.
     */
    public function manageSynonyms(User $user, Tag $tag): bool
    {
        return $user->isAdmin();
    }
}
