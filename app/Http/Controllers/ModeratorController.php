<?php

namespace App\Http\Controllers;

use App\Models\Report;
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
}
