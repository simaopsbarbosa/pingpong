<?php

namespace App\Http\Controllers;

use App\Events\NotificationSend;
use App\Models\Answer;
use App\Models\AnswerVote;
use App\Models\Notification;
use App\Models\Question;
use App\Models\QuestionVote;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class VoteController extends Controller
{
    /**
     * Vote on a question.
     */
    public function voteQuestion(Request $request, $id)
    {
        return $this->handleVote($request, $id, 'question');
    }

    /**
     * Vote on an answer.
     */
    public function voteAnswer(Request $request, $id)
    {
        return $this->handleVote($request, $id, 'answer');
    }

    /**
     * Handle voting logic for both questions and answers.
     */
    private function handleVote(Request $request, $id, string $type)
    {
        $request->validate([
            'is_positive' => 'required|boolean',
        ]);

        $userId = Auth::id();

        // Get the model and vote class based on type
        if ($type === 'question') {
            $model = Question::findOrFail($id);
            $voteClass = QuestionVote::class;
            $foreignKey = 'question_id';
        } else {
            $model = Answer::findOrFail($id);
            $voteClass = AnswerVote::class;
            $foreignKey = 'answer_id';
        }

        // Authorize voting on content (checks blocked status and self-vote)
        try {
            Gate::authorize('vote', $model);
        } catch (AuthorizationException $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 403);
            }

            return back()->with('error', $e->getMessage());
        }

        // Check downvote permission if applicable
        if (! $request->is_positive) {
            try {
                Gate::authorize('downvote');
            } catch (AuthorizationException $e) {
                if ($request->expectsJson()) {
                    return response()->json(['error' => $e->getMessage()], 403);
                }

                return back()->with('error', $e->getMessage());
            }
        }

        $NotifyReceiver = false;

        try {
            DB::beginTransaction();

            $existingVote = $voteClass::where('user_id', $userId)
                ->where($foreignKey, $id)
                ->first();

            // Define reputation points based on content type
            $upvotePoints = $type === 'question' ? 5 : 10;
            $downvotePoints = 2;

            // Get the content author
            $author = $model->author;

            if ($existingVote) {
                // If clicking the same vote type, remove the vote
                if ((bool) $existingVote->is_positive === (bool) $request->is_positive) {
                    $voteClass::where('user_id', $userId)
                        ->where($foreignKey, $id)
                        ->delete();

                    // Reverse reputation change when vote is removed
                    if ($existingVote->is_positive) {
                        $author->removeReputation($upvotePoints);
                    } else {
                        $author->addReputation($downvotePoints);
                    }
                } else {
                    // Update the vote (downvote permission already checked by policy)
                    $voteClass::where('user_id', $userId)
                        ->where($foreignKey, $id)
                        ->update(['is_positive' => $request->is_positive]);

                    // Update reputation: remove old vote's effect, add new vote's effect
                    if ($existingVote->is_positive) {
                        // Was upvote, now downvote
                        $author->removeReputation($upvotePoints);
                        $author->removeReputation($downvotePoints);
                    } else {
                        // Was downvote, now upvote
                        $author->addReputation($downvotePoints);
                        $author->addReputation($upvotePoints);
                    }
                }
            } else {
                // Create new vote
                $voteClass::create([
                    'user_id' => $userId,
                    $foreignKey => $id,
                    'is_positive' => $request->is_positive,
                ]);

                // Add reputation for new vote
                if ($request->is_positive) {
                    $author->addReputation($upvotePoints);
                } else {
                    $author->removeReputation($downvotePoints);
                }
            }

            if ($request->is_positive) {
                $NotifyReceiver = true;
            }

            DB::commit();

            if ($NotifyReceiver) {

                $link = $type === 'question'
                    ? route('questions.show', $id)
                    : route('questions.show', $model->question_id).'#answer-'.$id;

                $existingNotif = Notification::where('user_id', $model->author_id)
                    ->where('link', $link)
                    ->where('type', 'Vote Received')
                    ->where('is_read', false)
                    ->first();

                if ($existingNotif) {
                    $existingNotif->update(['created_at' => now()]);
                } else {
                    $notification = Notification::create([
                        'user_id' => $model->author_id,
                        'content' => "Your $type received an upvote.",
                        'type' => 'Vote Received',
                        'link' => $link,
                        'is_read' => false,
                        'created_at' => now(),
                    ]);

                    // Trigger Real-time Event
                    event(new NotificationSend($notification));
                }
            }

            // Calculate new vote score and total votes
            $freshModel = $model->fresh();
            $voteScore = $freshModel->vote_score;
            $totalVotes = $freshModel->total_votes;

            return response()->json([
                'success' => true,
                'vote_score' => $voteScore,
                'total_votes' => $totalVotes,
                'user_vote' => $freshModel->userVote($userId),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
