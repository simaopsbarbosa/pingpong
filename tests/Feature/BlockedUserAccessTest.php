<?php

namespace Tests\Feature;

use App\Models\Answer;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlockedUserAccessTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Seed the database with a normal user and an admin
        User::factory()->create(['username' => 'testuser', 'email' => 'test@example.com', 'role' => 'Member']);
        User::factory()->create(['username' => 'adminuser', 'email' => 'admin@example.com', 'role' => 'Admin']);
    }

    protected function createBlockedUser()
    {
        return User::factory()->create(['is_blocked' => true]);
    }

    public function test_blocked_user_cannot_create_question()
    {
        $blockedUser = $this->createBlockedUser();

        $response = $this->actingAs($blockedUser)->get(route('questions.create'));
        $response->assertForbidden();

        $response = $this->actingAs($blockedUser)->post(route('questions.store'), [
            'title' => 'Blocked Question',
            'body' => 'This is a question from a blocked user.',
        ]);
        $response->assertForbidden();
    }

    public function test_blocked_user_cannot_update_question()
    {
        $blockedUser = $this->createBlockedUser();
        $question = Question::factory()->create(['author_id' => $blockedUser->id]);

        $response = $this->actingAs($blockedUser)->get(route('questions.edit', $question->id));
        $response->assertForbidden();

        $response = $this->actingAs($blockedUser)->put(route('questions.update', $question->id), [
            'title' => 'Updated Blocked Question',
            'body' => 'Updated body.',
        ]);
        $response->assertForbidden();
    }

    public function test_blocked_user_cannot_delete_question()
    {
        $blockedUser = $this->createBlockedUser();
        $question = Question::factory()->create(['author_id' => $blockedUser->id]);

        $response = $this->actingAs($blockedUser)->delete(route('questions.destroy', $question->id));
        $response->assertForbidden();
    }

    public function test_blocked_user_cannot_create_answer()
    {
        $blockedUser = $this->createBlockedUser();
        $question = Question::factory()->create();

        $response = $this->actingAs($blockedUser)->post(route('answers.store', $question->id), [
            'body' => 'This is an answer from a blocked user.',
        ]);
        $response->assertForbidden();
    }

    public function test_blocked_user_cannot_update_answer()
    {
        $blockedUser = $this->createBlockedUser();
        $answer = Answer::factory()->create(['author_id' => $blockedUser->id]);

        $response = $this->actingAs($blockedUser)->put(route('answers.update', $answer->id), [
            'body' => 'Updated answer body.',
        ]);
        $response->assertForbidden();
    }

    public function test_blocked_user_cannot_delete_answer()
    {
        $blockedUser = $this->createBlockedUser();
        $answer = Answer::factory()->create(['author_id' => $blockedUser->id]);

        $response = $this->actingAs($blockedUser)->delete(route('answers.destroy', $answer->id));
        $response->assertForbidden();
    }

    public function test_blocked_user_cannot_comment()
    {
        $blockedUser = $this->createBlockedUser();
        $question = Question::factory()->create();

        $response = $this->actingAs($blockedUser)->post(route('comments.question.store', $question->id), [
            'body' => 'Blocked comment.',
        ]);
        $response->assertForbidden();
    }

    public function test_blocked_user_cannot_vote_on_question()
    {
        $blockedUser = $this->createBlockedUser();
        $question = Question::factory()->create();

        $response = $this->actingAs($blockedUser)->post(route('questions.vote', $question->id), [
            'is_positive' => true,
        ]);
        $response->assertSessionHas('error', 'Your account is blocked. You cannot vote.');
        $response->assertRedirect();
    }

    public function test_blocked_user_cannot_vote_on_answer()
    {
        $blockedUser = $this->createBlockedUser();
        $answer = Answer::factory()->create();

        $response = $this->actingAs($blockedUser)->post(route('answers.vote', $answer->id), [
            'is_positive' => true,
        ]);
        $response->assertSessionHas('error', 'Your account is blocked. You cannot vote.');
        $response->assertRedirect();
    }

    public function test_blocked_user_sees_blocked_message_on_profile()
    {
        $blockedUser = $this->createBlockedUser();

        $response = $this->actingAs($blockedUser)->get(route('profile'));
        $response->assertSee('Your account is currently blocked. You cannot publish new content, update existing content, or vote.');
    }

    public function test_other_user_sees_blocked_message_on_profile()
    {
        $blockedUser = $this->createBlockedUser();
        $normalUser = User::where('role', 'Member')->first();

        $response = $this->actingAs($normalUser)->get(route('users.show', $blockedUser->id));
        $response->assertSee('This account is currently blocked. This user cannot publish new content, update existing content, or vote.');
    }

    public function test_blocked_user_cannot_see_ask_question_button()
    {
        $blockedUser = $this->createBlockedUser();

        $response = $this->actingAs($blockedUser)->get(route('home'));
        $response->assertDontSee('Ask Question'); 
        
        $response = $this->actingAs($blockedUser)->get(route('questions.show', Question::factory()->create()->id));
        $response->assertDontSee('Ask Question'); 
    }

    public function test_blocked_user_cannot_see_answer_form()
    {
        $blockedUser = $this->createBlockedUser();
        $question = Question::factory()->create();

        $response = $this->actingAs($blockedUser)->get(route('questions.show', $question->id));
        $response->assertSee('You are blocked and cannot answer.');
        $response->assertDontSee('Post Answer');
    }

    public function test_blocked_user_cannot_see_comment_form()
    {
        $blockedUser = $this->createBlockedUser();
        $question = Question::factory()->create();

        $response = $this->actingAs($blockedUser)->get(route('questions.show', $question->id));
        $response->assertSee('You are blocked and cannot comment.');
        $response->assertDontSee('Add a comment...');
    }

    public function test_blocked_user_sees_disabled_voting_buttons_on_question()
    {
        $blockedUser = $this->createBlockedUser();
        $question = Question::factory()->create();

        $response = $this->actingAs($blockedUser)->get(route('questions.show', $question->id));
        
        // Assert "Blocked" text is gone
        $response->assertDontSee('Blocked');
        $response->assertDontSee('Cannot vote');
        
        // Assert voting buttons are present but have disabled classes/attributes
        $response->assertSee('vote-btn upvote text-gray-400 cursor-not-allowed');
        $response->assertSee('disabled');
    }

    public function test_blocked_user_sees_disabled_voting_buttons_on_answer()
    {
        $blockedUser = $this->createBlockedUser();
        $question = Question::factory()->create();
        $answer = Answer::factory()->create(['question_id' => $question->id]);

        $response = $this->actingAs($blockedUser)->get(route('questions.show', $question->id));
        
        // Assert "Blocked" text is gone for answer
        $response->assertDontSee('Cannot vote');
        
        // Assert voting buttons are present but have disabled classes/attributes for answer
        $response->assertSee('vote-btn upvote text-gray-400 cursor-not-allowed');
        $response->assertSee('disabled');
    }

    public function test_blocked_user_sees_disabled_edit_delete_buttons()
    {
        $blockedUser = $this->createBlockedUser();
        $question = Question::factory()->create(['author_id' => $blockedUser->id]);
        $answer = Answer::factory()->create(['author_id' => $blockedUser->id, 'question_id' => $question->id]);

        $response = $this->actingAs($blockedUser)->get(route('questions.show', $question->id));

        // Check Question Edit Button (disabled variant)
        $response->assertSee('!bg-zinc-900 !text-zinc-600'); 
        
        // Check Question Delete Button (disabled variant)
        $response->assertSee('!bg-zinc-900 !text-zinc-600');

        // Check Answer Edit Button (disabled variant)
        $response->assertSee('!bg-zinc-900 !text-zinc-600'); 
        
        // Check Answer Delete Button (disabled variant)
        $response->assertSee('!bg-zinc-900 !text-zinc-600');
    }
}
