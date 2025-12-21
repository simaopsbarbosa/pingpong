<?php

namespace Tests\Feature\Questions;

use App\Models\Answer;
use App\Models\Question;
use App\Models\QuestionVote;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class TopQuestionsSortTest extends TestCase
{
    use DatabaseTransactions;

    private $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_top_questions_ordered_by_vote_score_desc()
    {
        // High score question (Score: 10) - needs to be higher than seeded data
        $high = Question::factory()->create(['title' => 'High Score Test Question']);
        for ($i = 0; $i < 10; $i++) {
            QuestionVote::create(['user_id' => User::factory()->create()->id, 'question_id' => $high->id, 'is_positive' => true]);
        }

        // Low score question (Score: 5)
        $low = Question::factory()->create(['title' => 'Low Score Test Question']);
        for ($i = 0; $i < 5; $i++) {
            QuestionVote::create(['user_id' => User::factory()->create()->id, 'question_id' => $low->id, 'is_positive' => true]);
        }

        $response = $this->get(route('top'));

        $response->assertStatus(200);
        $questions = $response->viewData('questions');
        $ids = $questions->pluck('id')->toArray();

        // Both high and low should appear on first page
        $posHigh = array_search($high->id, $ids);
        $posLow = array_search($low->id, $ids);

        $this->assertNotFalse($posHigh, 'High score question should appear on first page');
        $this->assertNotFalse($posLow, 'Low score question should appear on first page');
        $this->assertLessThan($posLow, $posHigh, 'High score should come before low score');
    }

    public function test_top_questions_tiebreaker_ordered_by_answer_count_desc()
    {
        // Same high score (8), but different answers - needs to be higher than seeded data
        $manyAnswers = Question::factory()->create(['title' => 'Many Answers Tiebreaker Test']);
        for ($i = 0; $i < 8; $i++) {
            QuestionVote::create(['user_id' => User::factory()->create()->id, 'question_id' => $manyAnswers->id, 'is_positive' => true]);
        }
        Answer::factory()->count(5)->create(['question_id' => $manyAnswers->id]);

        $fewAnswers = Question::factory()->create(['title' => 'Few Answers Tiebreaker Test']);
        for ($i = 0; $i < 8; $i++) {
            QuestionVote::create(['user_id' => User::factory()->create()->id, 'question_id' => $fewAnswers->id, 'is_positive' => true]);
        }
        Answer::factory()->create(['question_id' => $fewAnswers->id]);

        $noAnswers = Question::factory()->create(['title' => 'No Answers Tiebreaker Test']);
        for ($i = 0; $i < 8; $i++) {
            QuestionVote::create(['user_id' => User::factory()->create()->id, 'question_id' => $noAnswers->id, 'is_positive' => true]);
        }

        $response = $this->get(route('top'));

        $response->assertStatus(200);
        $questions = $response->viewData('questions');

        // We filter out any other questions that might exist in DB (though DatabaseTransactions should help, seeded data might persist)
        // So we just check relative ordering of our target questions in the result set

        $ids = $questions->pluck('id')->toArray();
        $posMany = array_search($manyAnswers->id, $ids);
        $posFew = array_search($fewAnswers->id, $ids);
        $posNo = array_search($noAnswers->id, $ids);

        $this->assertNotFalse($posMany);
        $this->assertNotFalse($posFew);
        $this->assertNotFalse($posNo);

        $this->assertLessThan($posFew, $posMany, 'Many answers should come before Few answers (tiebreaker)');
        $this->assertLessThan($posNo, $posFew, 'Few answers should come before No answers (tiebreaker)');
    }

    public function test_score_trumps_answer_count()
    {
        // Low Score (8) but Many Answers
        $lowScoreManyAnswers = Question::factory()->create(['title' => 'Score Trump Test Low']);
        for ($i = 0; $i < 8; $i++) {
            QuestionVote::create(['user_id' => User::factory()->create()->id, 'question_id' => $lowScoreManyAnswers->id, 'is_positive' => true]);
        }
        Answer::factory()->count(10)->create(['question_id' => $lowScoreManyAnswers->id]);

        // High Score (12) but No Answers
        $highScoreNoAnswers = Question::factory()->create(['title' => 'Score Trump Test High']);
        for ($i = 0; $i < 12; $i++) {
            QuestionVote::create(['user_id' => User::factory()->create()->id, 'question_id' => $highScoreNoAnswers->id, 'is_positive' => true]);
        }

        $response = $this->get(route('top'));

        $response->assertStatus(200);
        $questions = $response->viewData('questions');
        $ids = $questions->pluck('id')->toArray();

        $posHigh = array_search($highScoreNoAnswers->id, $ids);
        $posLow = array_search($lowScoreManyAnswers->id, $ids);

        $this->assertLessThan($posLow, $posHigh, 'High score should come before Low score, regardless of answer count');
    }
}
