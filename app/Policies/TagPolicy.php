<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Tag;

class TagPolicy
{
    /**
     * Determine if the user can view any tags.
     * Public can view tags, but admin functions require admin role.
     */
    public function viewAny(?User $user): bool
    {
        return true; // Anyone can view tags
    }

    /**
     * Determine if the user can view a specific tag.
     */
    public function view(?User $user, Tag $tag): bool
    {
        return true; // Anyone can view a specific tag
    }

    /**
     * Determine if the user can create tags.
     * Only admins can create tags.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can update a tag.
     * Only admins can update tags.
     */
    public function update(User $user, Tag $tag): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can delete a tag.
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
     * Determine if the user can manage synonyms.
     * Only admins can manage synonyms.
     */
    public function manageSynonyms(User $user): bool
    {
        return $user->isAdmin();
    }
}
