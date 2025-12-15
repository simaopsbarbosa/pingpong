<?php

namespace App\Policies;

use App\Models\Answer;
use App\Models\User;

class AnswerPolicy
{
    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Answer $answer): bool
    {
        return $user->id === $answer->author_id || $user->canModerate();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Answer $answer): bool
    {
        return $user->id === $answer->author_id || $user->canModerate();
    }

    /**
     * Determine whether the user can mark this answer as accepted.
     * Only the question author can accept answers.
     */
    public function markAsAccepted(User $user, Answer $answer): bool
    {
        return $user->id === $answer->question->author_id || $user->canModerate();
    }
}
