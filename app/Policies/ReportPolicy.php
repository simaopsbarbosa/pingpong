<?php

namespace App\Policies;

use App\Models\Report;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ReportPolicy
{
    /**
     * Determine whether the user can create a report for the given content.
     */
    public function create(User $user, $reportable): Response
    {
        // Check if user is trying to report their own content
        if ($user->id === $reportable->author_id) {
            return Response::deny('You cannot report your own content.');
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can update the status of a report case.
     */
    public function updateCaseStatus(User $user, Report $report): Response
    {
        // Admins can always update any report case
        if ($user->isAdmin()) {
            return Response::allow();
        }

        // Moderators cannot update their own content's report cases
        if ($user->isModerator() && $report->reported_user_id === $user->id) {
            return Response::deny('You cannot moderate your own content.');
        }

        // Other moderators can update report cases (not their own content)
        return $user->isModerator()
            ? Response::allow()
            : Response::deny('You do not have moderator privileges.');
    }
}
