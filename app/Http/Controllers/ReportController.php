<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Comment;
use App\Models\Question;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ReportController extends Controller
{
    public function reportQuestion(Request $request, Question $question)
    {
        return $this->createReport($request, 'question_id', $question->id, $question);
    }

    public function reportAnswer(Request $request, Answer $answer)
    {
        return $this->createReport($request, 'answer_id', $answer->id, $answer);
    }

    public function reportComment(Request $request, Comment $comment)
    {
        return $this->createReport($request, 'comment_id', $comment->id, $comment);
    }

    protected function createReport(Request $request, string $column, int $id, $reportable)
    {
        // Authorize the report creation (checks if user is trying to report own content)
        $response = Gate::inspect('create', [Report::class, $reportable]);

        if ($response->denied()) {
            $message = $response->message() ?: 'You are not authorized to report content.';

            return back()->with('error', $message);
        }

        $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        // Check if the user already reported this item
        $exists = Report::where('reporter_id', Auth::id())
            ->where($column, $id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'You have already reported this content.');
        }

        Report::create([
            'reporter_id' => Auth::id(),
            'reported_user_id' => $reportable->author_id,
            $column => $id,
            'reason' => $request->input('reason'),
            'status' => 'Pending',
        ]);

        return back()->with('success', 'Report submitted successfully');
    }
}
