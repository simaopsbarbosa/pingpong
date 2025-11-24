<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ModeratorController extends Controller
{
    public function index(Request $request)
    {
        if (!Auth::check() || !Auth::user()->canModerate()) {
            abort(403, 'Unauthorized action.');
        }

        $reports = Report::with(['reporter', 'reportedUser', 'question', 'answer'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Group reports into cases
        $cases = $reports->groupBy(function ($report) {
            if ($report->question_id) return 'question_' . $report->question_id;
            if ($report->answer_id) return 'answer_' . $report->answer_id;
            return 'unknown_' . $report->id;
        });

        $moderationCases = $cases->map(function ($group) {
            $first = $group->first();
            
            // Determine aggregate status
            // Open: All Pending
            // In Review: At least one In Review, none Resolved/Rejected
            // Closed: All Resolved or Rejected
            
            $allClosed = $group->every(fn($r) => in_array($r->status, ['Resolved', 'Rejected']));
            $anyInReview = $group->contains('status', 'In Review');
            
            $status = 'Open';
            if ($allClosed) {
                $status = 'Closed';
            } elseif ($anyInReview) {
                $status = 'In Review';
            } else {
                $status = 'Open';
                // Check if mixed closed/pending
                if ($group->contains(fn($r) => in_array($r->status, ['Resolved', 'Rejected']))) {
                     $status = 'In Review';
                }
            }

            // Get user history stats
            $userHistory = [
                'total_reports' => 0,
                'penalized' => 0,
            ];
            
            if ($first->reportedUser) {
                $userReports = Report::where('reported_user_id', $first->reportedUser->id)->get();
                $userHistory['total_reports'] = $userReports->count();
                $userHistory['penalized'] = $userReports->where('status', 'Resolved')->count();
            }

            return (object) [
                'id' => $first->id,
                'type' => $first->question_id ? 'question' : 'answer',
                'content_id' => $first->question_id ?? $first->answer_id,
                'reports' => $group,
                'report_count' => $group->count(),
                'status' => $status,
                'first_report' => $first,
                'reasons' => $group->pluck('reason')->unique(),
                'reported_user' => $first->reportedUser,
                'user_history' => $userHistory,
                'content' => $first->question ?? $first->answer ?? null,
                'created_at' => $first->created_at,
            ];
        });

                // Filter by Status
        if ($request->has('status') && $request->status !== 'All') {
            $moderationCases = $moderationCases->filter(function ($case) use ($request) {
                return $case->status === $request->status;
            });
        }

        // Filter by Type
        if ($request->has('type') && $request->type !== 'All') {
            $moderationCases = $moderationCases->filter(function ($case) use ($request) {
                return $case->type === strtolower($request->type);
            });
        }

        // Sort: In Review, Open, Closed
        $moderationCases = $moderationCases->sortBy(function($case) {
            return match($case->status) {
                'In Review' => 1,
                'Open' => 2,
                'Closed' => 3,
                default => 4,
            };
        });

        return view('pages.moderator.reports', ['cases' => $moderationCases]);
    }

    public function updateCaseStatus(Request $request, $type, $id)
    {
        if (!Auth::check() || !Auth::user()->canModerate()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'db_status' => 'required|in:Pending,In Review,Resolved,Rejected',
        ]);

        $query = Report::query();
        
        if ($type === 'question') {
            $query->where('question_id', $id);
        } elseif ($type === 'answer') {
            $query->where('answer_id', $id);
        } else {
            abort(404);
        }
        
        $newStatus = $request->input('db_status');
        
        $query->update(['status' => $newStatus]);

        return redirect()->back()->with('success', 'Case status updated.');
    }
}
