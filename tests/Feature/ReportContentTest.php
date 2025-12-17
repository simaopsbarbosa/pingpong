<?php

namespace Tests\Feature;

use App\Models\Answer;
use App\Models\Comment;
use App\Models\Question;
use App\Models\User;
use Tests\TestCase;

class ReportContentTest extends TestCase
{
    public function test_user_can_report_question()
    {
        $user = User::factory()->create();
        $question = Question::factory()->create();

        $response = $this->actingAs($user)
            ->post(route('questions.report', $question->id), [
                'reason' => 'Inappropriate content',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('report', [
            'reporter_id' => $user->id,
            'question_id' => $question->id,
            'reason' => 'Inappropriate content',
            'status' => 'Pending',
        ]);
    }

    public function test_user_can_report_answer()
    {
        $user = User::factory()->create();
        $answer = Answer::factory()->create();

        $response = $this->actingAs($user)
            ->post(route('answers.report', $answer->id), [
                'reason' => 'Spam answer',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('report', [
            'reporter_id' => $user->id,
            'answer_id' => $answer->id,
            'reason' => 'Spam answer',
        ]);
    }

    public function test_user_can_report_comment()
    {
        $user = User::factory()->create();
        $comment = Comment::factory()->create();

        $response = $this->actingAs($user)
            ->post(route('comments.report', $comment->id), [
                'reason' => 'Rude comment',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('report', [
            'reporter_id' => $user->id,
            'comment_id' => $comment->id,
            'reason' => 'Rude comment',
        ]);
    }

    public function test_user_cannot_report_same_item_twice()
    {
        $user = User::factory()->create();
        $question = Question::factory()->create();

        // First report
        $this->actingAs($user)
            ->post(route('questions.report', $question->id), [
                'reason' => 'Reason 1',
            ]);

        // Second report
        $response = $this->actingAs($user)
            ->post(route('questions.report', $question->id), [
                'reason' => 'Reason 2',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        
        // Count should be 1 (seed) + 1 (first report) = 2
        $this->assertDatabaseCount('report', 2);
    }

    public function test_guest_cannot_report()
    {
        $question = Question::factory()->create();

        $response = $this->post(route('questions.report', $question->id), [
            'reason' => 'Spam',
        ]);

        $response->assertRedirect('login');
        // Count should be 1 (seed)
        $this->assertDatabaseCount('report', 1);
    }

    public function test_report_requires_reason()
    {
        $user = User::factory()->create();
        $question = Question::factory()->create();

        $response = $this->actingAs($user)
            ->post(route('questions.report', $question->id), [
                'reason' => '',
            ]);

        $response->assertSessionHasErrors('reason');
        // Count should be 1 (seed)
        $this->assertDatabaseCount('report', 1);
    }

    public function test_user_cannot_report_own_content()
    {
        $user = User::factory()->create();
        
        // Test own question
        $question = Question::factory()->create(['author_id' => $user->id]);
        $response = $this->actingAs($user)
            ->post(route('questions.report', $question->id), ['reason' => 'Self report']);
        $response->assertSessionHas('error', 'You cannot report your own content.');
        
        // Test own answer
        $answer = Answer::factory()->create(['author_id' => $user->id]);
        $response = $this->actingAs($user)
            ->post(route('answers.report', $answer->id), ['reason' => 'Self report']);
        $response->assertSessionHas('error', 'You cannot report your own content.');

        // Test own comment
        $comment = Comment::factory()->create(['author_id' => $user->id]);
        $response = $this->actingAs($user)
            ->post(route('comments.report', $comment->id), ['reason' => 'Self report']);
        $response->assertSessionHas('error', 'You cannot report your own content.');

        // Ensure no reports were created (excluding seed)
        $this->assertDatabaseCount('report', 1); 
    }
}