<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Comment;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function storeQuestionComment(Request $request, Question $question)
    {
        $body = $this->validateAndSanitize($request);

        $comment = new Comment;
        $comment->body = $body;
        $comment->author_id = Auth::id();
        $comment->question_id = $question->id;
        $comment->save();

        return back()->with('success', 'Comment added successfully.');
    }

    public function storeAnswerComment(Request $request, Answer $answer)
    {
        $body = $this->validateAndSanitize($request);

        $comment = new Comment;
        $comment->body = $body;
        $comment->author_id = Auth::id();
        $comment->answer_id = $answer->id;
        $comment->save();

        return back()->with('success', 'Comment added successfully.');
    }

    private function validateAndSanitize(Request $request): string
    {
        $validated = $request->validate([
            'body' => 'required|string|max:300',
        ]);

        return preg_replace("/(\r?\n){3,}/", "\n\n", trim($validated['body']));
    }
}
