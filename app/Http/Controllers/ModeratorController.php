<?php

namespace App\Http\Controllers;

use App\Services\ModerationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        if (! Auth::check() || ! Auth::user()->canModerate()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'db_status' => 'required|in:Pending,In Review,Resolved,Rejected',
        ]);

        $this->moderationService->updateCaseStatus($type, $id, $request->input('db_status'));

        return redirect()->back()->with('success', 'Case status updated.');
    }
}
