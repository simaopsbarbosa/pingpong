<?php

namespace Tests\Feature;

use App\Models\Answer;
use App\Models\Question;
use App\Models\Comment;
use App\Models\User;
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

    public function test_author_can_update_own_comment()
    {
        $user = User::factory()->create();
        $question = Question::factory()->create();
        $comment = Comment::factory()->create([
            'author_id' => $user->id,
            'question_id' => $question->id,
            'body' => 'Old content'
        ]);

        $response = $this->actingAs($user)
            ->put(route('comments.update', $comment->id), [
                'body' => 'Updated content',
            ]);

        $response->assertRedirect(); // Should redirect back
        $this->assertDatabaseHas('comment', [
            'id' => $comment->id,
            'body' => 'Updated content',
        ]);
    }

    public function test_user_cannot_update_others_comment()
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $question = Question::factory()->create();
        
        $comment = Comment::factory()->create([
            'author_id' => $owner->id,
            'question_id' => $question->id,
            'body' => 'Original content'
        ]);

        $response = $this->actingAs($stranger)
            ->put(route('comments.update', $comment->id), [
                'body' => 'Hacked content',
            ]);

        $response->assertStatus(403); // Forbidden
        $this->assertDatabaseHas('comment', [
            'id' => $comment->id,
            'body' => 'Original content',
        ]);
    }

    public function test_moderator_can_update_users_comment()
    {
        $moderator = User::factory()->create(['role' => 'Moderator']);
        $user = User::factory()->create();
        $question = Question::factory()->create();
        
        $comment = Comment::factory()->create([
            'author_id' => $user->id,
            'question_id' => $question->id,
            'body' => 'Rude content'
        ]);

        $response = $this->actingAs($moderator)
            ->put(route('comments.update', $comment->id), [
                'body' => 'Moderated content',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('comment', [
            'id' => $comment->id,
            'body' => 'Moderated content',
        ]);
    }

    // ==========================================
    // DELETE TESTS
    // ==========================================

    public function test_author_can_delete_own_comment()
    {
        $user = User::factory()->create();
        $question = Question::factory()->create();
        $comment = Comment::factory()->create([
            'author_id' => $user->id,
            'question_id' => $question->id
        ]);

        $response = $this->actingAs($user)
            ->delete(route('comments.destroy', $comment->id));

        $response->assertRedirect();
        $this->assertDatabaseMissing('comment', ['id' => $comment->id]);
    }

    public function test_user_cannot_delete_others_comment()
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $question = Question::factory()->create();
        
        $comment = Comment::factory()->create([
            'author_id' => $owner->id,
            'question_id' => $question->id
        ]);

        $response = $this->actingAs($stranger)
            ->delete(route('comments.destroy', $comment->id));

        $response->assertStatus(403);
        $this->assertDatabaseHas('comment', ['id' => $comment->id]);
    }

    public function test_moderator_can_delete_users_comment()
    {
        $moderator = User::factory()->create(['role' => 'Moderator']);
        $user = User::factory()->create();
        $question = Question::factory()->create();
        
        $comment = Comment::factory()->create([
            'author_id' => $user->id,
            'question_id' => $question->id
        ]);

        $response = $this->actingAs($moderator)
            ->delete(route('comments.destroy', $comment->id));

        $response->assertRedirect();
        $this->assertDatabaseMissing('comment', ['id' => $comment->id]);
    }
}

