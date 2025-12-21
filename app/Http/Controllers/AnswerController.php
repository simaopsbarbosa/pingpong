<?php

namespace App\Http\Controllers;

use App\Events\NotificationSend;
use App\Models\Answer;
use App\Models\Notification;
use App\Models\Question;
use App\Notifications\AnswerInFollowedQuestion;
use App\Notifications\AnswerPosted;
use App\Services\BadgeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class AnswerController extends Controller
{
    public function store(Request $request, $question_id)
    {
        $user = $request->user();

        Gate::authorize('create', Answer::class);

        $validated = $request->validate([
            'body' => 'required|string|max:65535',
        ]);

        $question = Question::findOrFail($question_id);

        $answer = new Answer;
        $answer->body = $validated['body'];
        $answer->question_id = $question->id;
        $answer->author_id = Auth::id();

        $answer->save();

        // Badge attribution logic
        $user = Auth::user();
        if ($user) {
            app(BadgeService::class)->checkAndAwardBadges($user);
        }

        $owner = $question->author;

        if ($owner && $owner->id !== Auth::id()) {

            if ($owner->wantsNotification('answer', 'database')) {
                $notification = Notification::create([
                    'user_id' => $owner->id,
                    'content' => Auth::user()->display_name.' answered to: "'.Str::limit($question->title, 30).'"',
                    'type' => 'Answer Posted',
                    'link' => route('questions.show', $question->id).'#answer-'.$answer->id,
                    'is_read' => false,
                    'created_at' => now(),
                ]);

                event(new NotificationSend($notification)); // pusher
            }

            $owner->notify(new AnswerPosted($question, Auth::user(), $answer->id)); // mail
        }

        // Notify Followers
        foreach ($question->followers as $follower) {
            // Skip if follower is the answer author or the question owner
            if ($follower->id === Auth::id() || ($owner && $follower->id === $owner->id)) {
                continue;
            }
            if ($follower->wantsNotification('follow', 'database')) {
                $notification = Notification::create([
                    'user_id' => $follower->id,
                    'content' => Auth::user()->display_name.' answered a question you follow: "'.Str::limit($question->title, 30).'"',
                    'type' => 'Answer Posted',
                    'link' => route('questions.show', $question->id).'#answer-'.$answer->id,
                    'is_read' => false,
                    'created_at' => now(),
                ]);

                event(new NotificationSend($notification));
            }

            $follower->notify(new AnswerInFollowedQuestion($question, Auth::user(), $answer->id));
        }

        if ($request->wantsJson()) {
            $answer->load('author');
            $html = view('partials.answer', ['answer' => $answer, 'question' => $question])->render();

            return response()->json([
                'success' => true,
                'message' => 'Answer posted successfully',
                'html' => $html,
            ]);
        }

        return redirect()->route('questions.show', $question->id)->with('success', 'Answer posted successfully');
    }

    public function update(Request $request, $id)
    {
        $answer = Answer::findOrFail($id);

        Gate::authorize('update', $answer);

        $validated = $request->validate([
            'body' => 'required|string|max:65535',
        ]);

        $answer->body = $validated['body'];
        $answer->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Answer updated successfully',
                'body' => $answer->body,
                'edited_at' => $answer->edited_at->format('F j, Y, g:i a'),
            ]);
        }

        return redirect()->route('questions.show', $answer->question_id)->with('success', 'Answer updated successfully');
    }

    public function destroy($id)
    {
        $answer = Answer::findOrFail($id);

        Gate::authorize('delete', $answer);

        $answer->delete();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Answer deleted successfully',
            ]);
        }

        return back()->with('success', 'Answer deleted successfully');
    }

    public function myAnswers()
    {
        $user = Auth::user();

        $answers = $user->answers()
            ->with('question')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pages.answers.my_answers', compact('answers'));
    }

    public function acceptAnswer($id)
    {
        $answer = Answer::findOrFail($id);

        Gate::authorize('markAsAccepted', $answer);

        $question = $answer->question;

        // Track the old accepted answer (if any)
        $oldAcceptedAnswerId = $question->accepted_answer_id;

        // If this answer is already accepted, unaccept it
        if ($question->accepted_answer_id === $answer->id) {
            $question->accepted_answer_id = null;
            $message = 'Answer unmarked as accepted';

            // Remove reputation from the answer author
            $answer->author->removeReputation(20);
        } else {
            // If there was a previously accepted answer, remove its reputation
            if ($oldAcceptedAnswerId) {
                $oldAnswer = Answer::find($oldAcceptedAnswerId);
                if ($oldAnswer && $oldAnswer->author) {
                    $oldAnswer->author->removeReputation(20);
                }
            }

            // Accept this answer
            $question->accepted_answer_id = $answer->id;
            $message = 'Answer marked as accepted';

            // Add reputation to the answer author
            $answer->author->addReputation(20);

            $answerAuthor = $answer->author;

            if ($answerAuthor->id !== Auth::id()) {
                if ($answerAuthor->wantsNotification('accept', 'database')) {
                    $notification = Notification::create([
                        'user_id' => $answerAuthor->id,
                        'content' => 'Your answer to "'.Str::limit($question->title, 20).'" was accepted!',
                        'type' => 'Answer Accepted',
                        'link' => route('questions.show', $question->id).'#answer-'.$answer->id,
                        'is_read' => false,
                        'created_at' => now(),
                    ]);
                    event(new NotificationSend($notification));
                }

                $answerAuthor->notify(new \App\Notifications\AnswerAccepted($question, Auth::user()));
            }
        }

        $question->save();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'is_accepted' => $question->accepted_answer_id === $answer->id,
            ]);
        }

        return back()->with('success', $message);
    }
}
