<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\AnswerVote;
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
        if ($model->$authorKey === $userId) {
            return response()->json(['error' => $errorMessage], 403);
        }

        // Check if user has enough reputation to downvote
        $user = Auth::user();
        if (!$request->is_positive && $user->reputation < 50) {
            return response()->json(['error' => 'You need at least 50 reputation to downvote.'], 403);
        }

        try {
            DB::beginTransaction();

            $existingVote = $voteClass::where('user_id', $userId)
                ->where($foreignKey, $id)
                ->first();

            if ($existingVote) {
                // If clicking the same vote type, remove the vote
                if ((bool)$existingVote->is_positive === (bool)$request->is_positive) {
                    $voteClass::where('user_id', $userId)
                        ->where($foreignKey, $id)
                        ->delete();
                } else {
                    // If clicking opposite vote type, check reputation for downvote
                    if (!$request->is_positive && $user->reputation < 50) {
                        DB::rollBack();
                        return response()->json(['error' => 'You need at least 50 reputation to downvote.'], 403);
                    }
                    // Update the vote
                    $voteClass::where('user_id', $userId)
                        ->where($foreignKey, $id)
                        ->update(['is_positive' => $request->is_positive]);
                }
            } else {
                // Create new vote
                $voteClass::create([
                    'user_id' => $userId,
                    $foreignKey => $id,
                    'is_positive' => $request->is_positive,
                ]);
            }

            DB::commit();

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
