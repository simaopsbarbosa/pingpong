<?php

namespace App\Http\Controllers;

use App\Events\NotificationSend;
use App\Models\Answer;
use App\Models\AnswerVote;
use App\Models\Notification;
use App\Models\Question;
use App\Models\QuestionVote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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

        $user = Auth::user();

        if ($user->isBlocked()) {
            return back()->with('error', 'Your account is blocked. You cannot vote.');
        }

        if ($user->isSuspended()) {
            return response()->json(['error' => 'You are suspended and cannot vote.'], 403);
        }

        $userId = Auth::id();

        // Get the model and vote class based on type
        if ($type === 'question') {
            $model = Question::findOrFail($id);
            $voteClass = QuestionVote::class;
            $foreignKey = 'question_id';
            $authorKey = 'author_id';
            $errorMessage = 'You cannot vote on your own question';
        } else {
            $model = Answer::findOrFail($id);
            $voteClass = AnswerVote::class;
            $foreignKey = 'answer_id';
            $authorKey = 'author_id';
            $errorMessage = 'You cannot vote on your own answer';
        }

        // Check if user is trying to vote on their own content
        if ($userId === $model->$authorKey) {
            return response()->json(['error' => $errorMessage], 403);
        }

        // Check if user has enough reputation to downvote
        $user = Auth::user();
        if (! $request->is_positive && $user->reputation < 50) {
            return response()->json(['error' => 'You need at least 50 reputation to downvote.'], 403);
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
                    // If clicking opposite vote type, check reputation for downvote
                    if (! $request->is_positive && $user->reputation < 50) {
                        DB::rollBack();

                        return response()->json(['error' => 'You need at least 50 reputation to downvote.'], 403);
                    }
                    // Update the vote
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

                $existingNotif = Notification::where('user_id', $model->$authorKey)
                    ->where('link', $link)
                    ->where('type', 'Vote Received')
                    ->where('is_read', false)
                    ->first();

                if ($existingNotif) {
                    $existingNotif->update(['created_at' => now()]);
                } else {
                    $notification = Notification::create([
                        'user_id' => $model->$authorKey,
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
