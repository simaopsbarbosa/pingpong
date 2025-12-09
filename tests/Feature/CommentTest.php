<?php

namespace Tests\Feature;

use App\Models\Answer;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentTest extends TestCase
{
    public function test_authenticated_user_can_comment_on_question()
    {
        $user = User::factory()->create();
        $question = Question::factory()->create();

        $response = $this->actingAs($user)
            ->post(route('comments.question.store', $question->id), [
                'body' => 'This is a test comment on a question.',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('comment', [
            'body' => 'This is a test comment on a question.',
            'question_id' => $question->id,
            'author_id' => $user->id,
        ]);
    }

    public function test_authenticated_user_can_comment_on_answer()
    {
        $user = User::factory()->create();
        $question = Question::factory()->create();
        $answer = Answer::factory()->create(['question_id' => $question->id]);

        $response = $this->actingAs($user)
            ->post(route('comments.answer.store', $answer->id), [
                'body' => 'This is a test comment on an answer.',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('comment', [
            'body' => 'This is a test comment on an answer.',
            'answer_id' => $answer->id,
            'author_id' => $user->id,
        ]);
    }

    public function test_unauthenticated_user_cannot_comment()
    {
        $question = Question::factory()->create();

        $response = $this->post(route('comments.question.store', $question->id), [
            'body' => 'I am not logged in.',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseMissing('comment', [
            'body' => 'I am not logged in.',
        ]);
    }

    public function test_comment_requires_body()
    {
        $user = User::factory()->create();
        $question = Question::factory()->create();

        $response = $this->actingAs($user)
            ->post(route('comments.question.store', $question->id), [
                'body' => '',
            ]);

        $response->assertSessionHasErrors('body');
    }
}