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
        // High score question (Score: 2)
        $high = Question::factory()->create(['title' => 'High Score']);
        QuestionVote::create(['user_id' => User::factory()->create()->id, 'question_id' => $high->id, 'is_positive' => true]);
        QuestionVote::create(['user_id' => User::factory()->create()->id, 'question_id' => $high->id, 'is_positive' => true]);

        // Low score question (Score: 1)
        $low = Question::factory()->create(['title' => 'Low Score']);
        QuestionVote::create(['user_id' => User::factory()->create()->id, 'question_id' => $low->id, 'is_positive' => true]);

        // Negative score question (Score: -1)
        $negative = Question::factory()->create(['title' => 'Negative Score']);
        $downvoter = User::factory()->create(['reputation' => 100]);
        QuestionVote::create(['user_id' => $downvoter->id, 'question_id' => $negative->id, 'is_positive' => false]);

        $response = $this->get(route('top'));

        $response->assertStatus(200);
        $questions = $response->viewData('questions');

        // Filter to only our test questions to avoid interference from seeded data
        $targetIds = [$high->id, $low->id, $negative->id];
        $filteredQuestions = $questions->filter(function ($q) use ($targetIds) {
            return in_array($q->id, $targetIds);
        })->values();

        $this->assertCount(3, $filteredQuestions);
        $this->assertEquals($high->id, $filteredQuestions[0]->id);
        $this->assertEquals($low->id, $filteredQuestions[1]->id);
        $this->assertEquals($negative->id, $filteredQuestions[2]->id);
    }

    public function test_top_questions_tiebreaker_ordered_by_answer_count_desc()
    {
        // Same Score (0), but different answers
        $manyAnswers = Question::factory()->create(['title' => 'Many Answers']);
        Answer::factory()->count(3)->create(['question_id' => $manyAnswers->id]);

        $fewAnswers = Question::factory()->create(['title' => 'Few Answers']);
        Answer::factory()->create(['question_id' => $fewAnswers->id]);

        $noAnswers = Question::factory()->create(['title' => 'No Answers']);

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
        // Low Score (0) but Many Answers
        $lowScoreManyAnswers = Question::factory()->create(['title' => 'Low Score Many Answers']);
        Answer::factory()->count(5)->create(['question_id' => $lowScoreManyAnswers->id]);

        // High Score (1) but No Answers
        $highScoreNoAnswers = Question::factory()->create(['title' => 'High Score No Answers']);
        QuestionVote::create(['user_id' => User::factory()->create()->id, 'question_id' => $highScoreNoAnswers->id, 'is_positive' => true]);

        $response = $this->get(route('top'));

        $response->assertStatus(200);
        $questions = $response->viewData('questions');
        $ids = $questions->pluck('id')->toArray();

        $posHigh = array_search($highScoreNoAnswers->id, $ids);
        $posLow = array_search($lowScoreManyAnswers->id, $ids);

        $this->assertLessThan($posLow, $posHigh, 'High score should come before Low score, regardless of answer count');
    }
}
