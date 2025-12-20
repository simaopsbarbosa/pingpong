<?php

namespace App\Http\Controllers;

use App\Events\NotificationSend;
use App\Models\Notification;
use App\Models\Report;
use App\Models\Warning;
use App\Services\ModerationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ModeratorController extends Controller
{
    protected $moderationService;

    public function __construct(ModerationService $moderationService)
    {
        $this->moderationService = $moderationService;
    }

    public function index(Request $request)
    {
        if (! Auth::check() || ! Auth::user()->canModerate()) {
            abort(403, 'Unauthorized action.');
        }

        $filters = $request->only(['status', 'type']);
        $moderationCases = $this->moderationService->getModerationCases($filters);

        return view('pages.moderator.reports', ['cases' => $moderationCases]);
    }

    public function updateCaseStatus(Request $request, $type, $id)
    {
        // Determine the column to query based on the type of content being reported
        $column = match ($type) {
            'question' => 'question_id',
            'answer' => 'answer_id',
            'comment' => 'comment_id',
            default => abort(404, 'Invalid report type.'),
        };

        // Fetch a report to pass to the policy. Any report for this content will do,
        // as all reports for a specific content item will have the same reported_user_id.
        $report = Report::where($column, $id)->firstOrFail();

        // Inspect authorization
        $response = Gate::inspect('updateCaseStatus', $report);

        if ($response->denied()) {
            return redirect()->back()->with('error', $response->message() ?? 'This action is unauthorized.');
        }

        $request->validate([
            'db_status' => 'required|in:Pending,In Review,Resolved,Rejected',
        ]);

        $this->moderationService->updateCaseStatus($type, $id, $request->input('db_status'));

        return redirect()->back()->with('success', 'Case status updated.');
    }

    public function warnUser(Request $request, $userId)
    {
        if (! Auth::check() || ! Auth::user()->canModerate()) {
            abort(403, 'Unauthorized action.');
        }

        $user = \App\Models\User::findOrFail($userId);

        // Validate the request
        $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        // Create a warning record
        Warning::create([
            'user_id' => $user->id,
            'moderator_id' => Auth::id(),
            'reason' => $request->input('reason'),
        ]);

        // Create a notification for the user
        Notification::create([
            'user_id' => $user->id,
            'content' => 'You have received a warning: '.$request->input('reason'),
            'type' => 'General',
            'is_read' => false,
            'created_at' => now(),
        ]);

        return redirect()->back()->with('success', 'User warned successfully');
    }

    public function suspendUser(Request $request, $userId)
    {
        if (! Auth::check() || ! Auth::user()->canModerate()) {
            abort(403, 'Unauthorized action.');
        }

        $user = \App\Models\User::findOrFail($userId);

        // Validate the request
        $request->validate([
            'reason' => 'required|string|max:1000',
            'duration' => 'required|integer|min:1|max:365',
        ]);

        $duration = $request->input('duration');
        $reason = $request->input('reason');

        // Create a suspension record
        \App\Models\Suspension::create([
            'user_id' => $user->id,
            'moderator_id' => $request->user()->id,
            'reason' => $reason,
            'duration' => $duration,
        ]);

        // Create notification for the suspended user
        $dayText = $duration == 1 ? 'day' : 'days';
        $notification = Notification::create([
            'user_id' => $user->id,
            'content' => "You have been suspended for {$duration} {$dayText}. Reason: {$reason}",
            'type' => 'General',
            'link' => '#',
            'is_read' => false,
            'created_at' => now(),
        ]);

        event(new NotificationSend($notification));

        return redirect()->back()->with('success', 'User suspended successfully');
    }

    public function unsuspendUser(Request $request, $userId)
    {
        if (! Auth::check() || ! Auth::user()->canModerate()) {
            abort(403, 'Unauthorized action.');
        }

        $user = \App\Models\User::findOrFail($userId);

        // Check if the user is currently suspended
        $activeSuspension = \App\Models\Suspension::where('user_id', $user->id)
            ->whereRaw("created_at + (duration || ' days')::interval > NOW()")
            ->first();

        if ($activeSuspension) {
            $activeSuspension->delete();

            // Create notification for the unsuspended user
            $notification = Notification::create([
                'user_id' => $user->id,
                'content' => 'Your suspension has been lifted. You can now participate again.',
                'type' => 'General',
                'link' => '#',
                'is_read' => false,
                'created_at' => now(),
            ]);

            event(new NotificationSend($notification));

            return redirect()->back()->with('success', 'User has been unsuspended successfully');
        }

        return redirect()->back()->with('error', 'User is not currently suspended.');
    }
}
