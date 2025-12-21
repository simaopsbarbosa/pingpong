<?php

namespace Tests\Feature\Answers;

use App\Models\Answer;
use App\Models\Question;
use App\Models\User;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AcceptAnswerTest extends TestCase
{
    public function test_question_author_can_accept_answer()
    {
        Notification::fake();

        $author = User::factory()->create();
        $question = Question::factory()->create(['author_id' => $author->id]);
        $answer = Answer::factory()->create(['question_id' => $question->id]);

        $response = $this->actingAs($author)->postJson(route('answers.accept', $answer->id));

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'is_accepted' => true,
            ]);

        $this->assertDatabaseHas('question', [
            'id' => $question->id,
            'accepted_answer_id' => $answer->id,
        ]);
    }

    public function test_question_author_can_unaccept_answer()
    {
        $author = User::factory()->create();
        $question = Question::factory()->create([
            'author_id' => $author->id,
        ]);
        $answer = Answer::factory()->create(['question_id' => $question->id]);

        // First accept the answer
        $question->accepted_answer_id = $answer->id;
        $question->save();

        // Then unaccept it
        $response = $this->actingAs($author)->postJson(route('answers.accept', $answer->id));

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'is_accepted' => false,
            ]);

        $this->assertDatabaseHas('question', [
            'id' => $question->id,
            'accepted_answer_id' => null,
        ]);
    }

    public function test_only_one_answer_can_be_accepted()
    {
        Notification::fake();

        $author = User::factory()->create();
        $question = Question::factory()->create(['author_id' => $author->id]);
        $answer1 = Answer::factory()->create(['question_id' => $question->id]);
        $answer2 = Answer::factory()->create(['question_id' => $question->id]);

        // Accept first answer
        $this->actingAs($author)->postJson(route('answers.accept', $answer1->id));

        $this->assertDatabaseHas('question', [
            'id' => $question->id,
            'accepted_answer_id' => $answer1->id,
        ]);

        // Accept second answer
        $this->actingAs($author)->postJson(route('answers.accept', $answer2->id));

        // Should now have second answer accepted and first unaccepted
        $this->assertDatabaseHas('question', [
            'id' => $question->id,
            'accepted_answer_id' => $answer2->id,
        ]);
    }

    public function test_non_author_cannot_accept_answer()
    {
        $author = User::factory()->create();
        $otherUser = User::factory()->create();
        $question = Question::factory()->create(['author_id' => $author->id]);
        $answer = Answer::factory()->create(['question_id' => $question->id]);

        $response = $this->actingAs($otherUser)->postJson(route('answers.accept', $answer->id));

        $response->assertForbidden();

        $this->assertDatabaseHas('question', [
            'id' => $question->id,
            'accepted_answer_id' => null,
        ]);
    }

    public function test_guest_cannot_accept_answer()
    {
        $author = User::factory()->create();
        $question = Question::factory()->create(['author_id' => $author->id]);
        $answer = Answer::factory()->create(['question_id' => $question->id]);

        $response = $this->postJson(route('answers.accept', $answer->id));

        $response->assertUnauthorized();

        $this->assertDatabaseHas('question', [
            'id' => $question->id,
            'accepted_answer_id' => null,
        ]);
    }

    public function test_answer_author_cannot_accept_own_answer()
    {
        $questionAuthor = User::factory()->create();
        $answerAuthor = User::factory()->create();
        $question = Question::factory()->create(['author_id' => $questionAuthor->id]);
        $answer = Answer::factory()->create([
            'question_id' => $question->id,
            'author_id' => $answerAuthor->id,
        ]);

        $response = $this->actingAs($answerAuthor)->postJson(route('answers.accept', $answer->id));

        $response->assertForbidden();

        $this->assertDatabaseHas('question', [
            'id' => $question->id,
            'accepted_answer_id' => null,
        ]);
    }

    public function test_accepted_answer_indicator_appears_on_question_page()
    {
        $author = User::factory()->create();
        $question = Question::factory()->create(['author_id' => $author->id]);
        $answer = Answer::factory()->create(['question_id' => $question->id]);

        $question->accepted_answer_id = $answer->id;
        $question->save();

        $response = $this->actingAs($author)->get(route('questions.show', $question->id));

        $response->assertOk();
        $response->assertSee('Solved', false);
    }

    public function test_accepted_badge_appears_on_answer()
    {
        $author = User::factory()->create();
        $question = Question::factory()->create(['author_id' => $author->id]);
        $answer = Answer::factory()->create(['question_id' => $question->id]);

        $question->accepted_answer_id = $answer->id;
        $question->save();

        $response = $this->actingAs($author)->get(route('questions.show', $question->id));

        $response->assertOk();
        $response->assertSee('Accepted', false);
    }

    public function test_question_model_has_accepted_answer_relationship()
    {
        $author = User::factory()->create();
        $question = Question::factory()->create(['author_id' => $author->id]);
        $answer = Answer::factory()->create(['question_id' => $question->id]);

        $question->accepted_answer_id = $answer->id;
        $question->save();

        $this->assertInstanceOf(Answer::class, $question->acceptedAnswer);
        $this->assertEquals($answer->id, $question->acceptedAnswer->id);
    }
}
