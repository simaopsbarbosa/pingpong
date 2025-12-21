<?php

namespace App\Http\Controllers;

use App\Events\NotificationSend;
use App\Models\Answer;
use App\Models\Comment;
use App\Models\Notification;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class CommentController extends Controller
{
    public function storeQuestionComment(Request $request, Question $question)
    {
        $user = $request->user();

        Gate::authorize('create', Comment::class);

        $body = $this->validateAndSanitize($request);

        $comment = new Comment;
        $comment->body = $body;
        $comment->author_id = Auth::id();
        $comment->question_id = $question->id;
        $comment->save();

        // Badge attribution logic
        $user = Auth::user();
        if ($user) {
            app(\App\Services\BadgeService::class)->checkAndAwardBadges($user);
        }

        // Notify question author
        $owner = $question->author;
        if ($owner && $owner->id !== Auth::id()) {

            $link =route('questions.show', $question->id).'#comment-'.$comment->id;

            if ($owner->wantsNotification('comment', 'database')) {
                $notification = Notification::create([
                    'user_id' => $owner->id,
                    'content' => Auth::user()->display_name.' commented on your question: "'.Str::limit($question->title, 30).'"',
                    'type' => 'General',
                    'link' => $link,
                    'is_read' => false,
                    'created_at' => now(),
                ]);

                event(new NotificationSend($notification));
            }
            $owner->notify(new \App\Notifications\CommentPosted(Auth::user(), $comment->body, $link));
        }

        if ($request->wantsJson()) {

            $html = view('partials.comment-item', ['comment' => $comment])->render();

            return response()->json([
                'success' => true,
                'message' => 'Comment added successfully',
                'html' => $html,
            ]);
        }

        return back()->with('success', 'Comment added successfully');
    }

    public function storeAnswerComment(Request $request, Answer $answer)
    {
        $user = $request->user();

        Gate::authorize('create', Comment::class);

        $body = $this->validateAndSanitize($request);

        $comment = new Comment;
        $comment->body = $body;
        $comment->author_id = Auth::id();
        $comment->answer_id = $answer->id;
        $comment->save();

        // Badge attribution logic
        $user = Auth::user();
        if ($user) {
            app(\App\Services\BadgeService::class)->checkAndAwardBadges($user);
        }

        // Notify answer author
        $owner = $answer->author;
        if ($owner && $owner->id !== Auth::id()) {
            
            $question = $answer->question;
            $link =route('questions.show', $question->id).'#comment-'.$comment->id;

            if ($owner->wantsNotification('comment', 'database')) {
                $notification = Notification::create([
                    'user_id' => $owner->id,
                    'content' => Auth::user()->display_name.' commented on your answer to: "'.Str::limit($question->title, 30).'"',
                    'type' => 'General',
                    'link' => $link,
                    'is_read' => false,
                    'created_at' => now(),
                ]);

                event(new NotificationSend($notification));
            }


            $owner->notify(new \App\Notifications\CommentPosted(Auth::user(), $comment->body, $link));
        }

        if ($request->wantsJson()) {

            $html = view('partials.comment-item', ['comment' => $comment])->render();

            return response()->json([
                'success' => true,
                'message' => 'Comment added successfully',
                'html' => $html,
            ]);
        }

        return back()->with('success', 'Comment added successfully');
    }

    private function validateAndSanitize(Request $request): string
    {
        $validated = $request->validate([
            'body' => 'required|string|max:300',
        ]);

        return preg_replace("/(\r?\n){3,}/", "\n\n", trim($validated['body']));
    }

    public function update(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);

        Gate::authorize('update', $comment);

        $validated = $request->validate([
            'body' => 'required|string|max:300',
        ]);

        $comment->body = $validated['body'];
        $comment->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Comment updated successfully',
                'body' => nl2br(e($comment->body)),
                'edited_at_html' => 'Edited '.$comment->edited_at->diffForHumans(),
            ]);
        }

        return back()->with('success', 'Comment updated successfully');
    }

    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);

        Gate::authorize('delete', $comment);

        $comment->delete();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Comment deleted.',
            ]);
        }

        return back()->with('success', 'Comment deleted successfully');
    }
}
