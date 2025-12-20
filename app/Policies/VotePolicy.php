<?php

namespace App\Policies;

use App\Models\Question;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class VotePolicy
{
    /**
     * Determine whether the user can vote on the given content.
     */
    public function vote(User $user, $voteable): Response
    {
        // Check if user is blocked
        if ($user->isBlocked()) {
            return Response::deny('Your account is blocked. You cannot vote.');
        }

        // Check if voting on own content
        if ($user->id === $voteable->author_id) {
            $type = $voteable instanceof Question ? 'question' : 'answer';

            return Response::deny("You cannot vote on your own {$type}");
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can downvote content.
     * Requires at least 50 reputation.
     */
    public function downvote(User $user): Response
    {
        if ($user->reputation < 50) {
            return Response::deny('You need at least 50 reputation to downvote.');
        }

        return Response::allow();
    }
}
