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
        $request->validate([
            'is_positive' => 'required|boolean',
        ]);

        $question = Question::findOrFail($id);
        $userId = Auth::id();

        // Check if user is trying to vote on their own question
        if ($question->author_id === $userId) {
            return response()->json(['error' => 'You cannot vote on your own question'], 403);
        }

        try {
            DB::beginTransaction();

            $existingVote = QuestionVote::where('user_id', $userId)
                ->where('question_id', $id)
                ->first();

            if ($existingVote) {
                // If clicking the same vote type, remove the vote
                if ((bool)$existingVote->is_positive === (bool)$request->is_positive) {
                    QuestionVote::where('user_id', $userId)
                        ->where('question_id', $id)
                        ->delete();
                } else {
                    // If clicking opposite vote type, update the vote
                    QuestionVote::where('user_id', $userId)
                        ->where('question_id', $id)
                        ->update(['is_positive' => $request->is_positive]);
                }
            } else {
                // Create new vote
                QuestionVote::create([
                    'user_id' => $userId,
                    'question_id' => $id,
                    'is_positive' => $request->is_positive,
                ]);
            }

            DB::commit();

            // Calculate new vote score and total votes
            $freshQuestion = $question->fresh();
            $voteScore = $freshQuestion->vote_score;
            $totalVotes = $freshQuestion->total_votes;

            return response()->json([
                'success' => true,
                'vote_score' => $voteScore,
                'total_votes' => $totalVotes,
                'user_vote' => $freshQuestion->userVote($userId),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Vote on an answer.
     */
    public function voteAnswer(Request $request, $id)
    {
        $request->validate([
            'is_positive' => 'required|boolean',
        ]);

        $answer = Answer::findOrFail($id);
        $userId = Auth::id();

        // Check if user is trying to vote on their own answer
        if ($answer->author_id === $userId) {
            return response()->json(['error' => 'You cannot vote on your own answer'], 403);
        }

        try {
            DB::beginTransaction();

            $existingVote = AnswerVote::where('user_id', $userId)
                ->where('answer_id', $id)
                ->first();

            if ($existingVote) {
                // If clicking the same vote type, remove the vote
                if ((bool)$existingVote->is_positive === (bool)$request->is_positive) {
                    AnswerVote::where('user_id', $userId)
                        ->where('answer_id', $id)
                        ->delete();
                } else {
                    // If clicking opposite vote type, update the vote
                    AnswerVote::where('user_id', $userId)
                        ->where('answer_id', $id)
                        ->update(['is_positive' => $request->is_positive]);
                }
            } else {
                // Create new vote
                AnswerVote::create([
                    'user_id' => $userId,
                    'answer_id' => $id,
                    'is_positive' => $request->is_positive,
                ]);
            }

            DB::commit();

            // Calculate new vote score and total votes
            $freshAnswer = $answer->fresh();
            $voteScore = $freshAnswer->vote_score;
            $totalVotes = $freshAnswer->total_votes;

            return response()->json([
                'success' => true,
                'vote_score' => $voteScore,
                'total_votes' => $totalVotes,
                'user_vote' => $freshAnswer->userVote($userId),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
