<?php

namespace App\Services;

use App\Models\Report;
use Illuminate\Support\Collection;

class ModerationService
{
    /**
     * Get grouped moderation cases based on filters.
     */
    public function getModerationCases(array $filters = []): Collection
    {
        $reports = Report::with(['reporter', 'reportedUser', 'question', 'answer', 'comment.question', 'comment.answer'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Group reports into cases
        $cases = $reports->groupBy(function ($report) {
            if ($report->question_id) {
                return 'question_'.$report->question_id;
            }
            if ($report->answer_id) {
                return 'answer_'.$report->answer_id;
            }
            if ($report->comment_id) {
                return 'comment_'.$report->comment_id;
            }

            return 'unknown_'.$report->id;
        });

        $moderationCases = $cases->map(function ($group) {
            return $this->transformGroupToCase($group);
        });

        // Filter by Status
        if (isset($filters['status']) && $filters['status'] !== 'All') {
            $moderationCases = $moderationCases->filter(function ($case) use ($filters) {
                return $case->status === $filters['status'];
            });
        }

        // Filter by Type
        if (isset($filters['type']) && $filters['type'] !== 'All') {
            $moderationCases = $moderationCases->filter(function ($case) use ($filters) {
                return $case->type === strtolower($filters['type']);
            });
        }

        // Sort: In Review, Open, Closed
        return $moderationCases->sortBy(function ($case) {
            return match ($case->status) {
                'In Review' => 1,
                'Open' => 2,
                'Closed' => 3,
                default => 4,
            };
        });
    }

    /**
     * Transform a group of reports into a single case object.
     */
    private function transformGroupToCase(Collection $group)
    {
        $first = $group->first();

        // Determine aggregate status
        $allClosed = $group->every(fn ($r) => in_array($r->status, ['Resolved', 'Rejected']));
        $anyInReview = $group->contains('status', 'In Review');

        $status = 'Open';
        if ($allClosed) {
            $status = 'Closed';
        } elseif ($anyInReview) {
            $status = 'In Review';
        } else {
            $status = 'Open';
            // Check if mixed closed/pending
            if ($group->contains(fn ($r) => in_array($r->status, ['Resolved', 'Rejected']))) {
                $status = 'In Review';
            }
        }

        // Get user history stats
        $userHistory = [
            'total_reports' => 0,
            'penalized' => 0,
        ];

        if ($first->reportedUser) {
            // Optimization: This might cause N+1 query issues if not careful,
            // but for a moderation dashboard it's usually acceptable volume.
            // Ideally we'd eager load stats or cache them.
            $userReports = Report::where('reported_user_id', $first->reportedUser->id)->get();
            $userHistory['total_reports'] = $userReports->count();
            $userHistory['penalized'] = $userReports->where('status', 'Resolved')->count();
        }

        return (object) [
            'id' => $first->id,
            'type' => $first->question_id ? 'question' : ($first->answer_id ? 'answer' : 'comment'),
            'content_id' => $first->question_id ?? $first->answer_id ?? $first->comment_id,
            'reports' => $group,
            'report_count' => $group->count(),
            'status' => $status,
            'first_report' => $first,
            'reasons' => $group->pluck('reason')->unique(),
            'reported_user' => $first->reportedUser,
            'user_history' => $userHistory,
            'content' => $first->question ?? $first->answer ?? $first->comment ?? null,
            'created_at' => $first->created_at,
        ];
    }

    /**
     * Update the status of a case (all reports for a specific content).
     */
    public function updateCaseStatus(string $type, int $id, string $status): void
    {
        $query = Report::query();

        if ($type === 'question') {
            $query->where('question_id', $id);
        } elseif ($type === 'answer') {
            $query->where('answer_id', $id);
        } elseif ($type === 'comment') {
            $query->where('comment_id', $id);
        } else {
            return; // Or throw exception
        }

        $query->update(['status' => $status]);
    }
}
