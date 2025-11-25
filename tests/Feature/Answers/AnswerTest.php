<?php

namespace Tests\Feature\Answers;

use App\Models\User;
use App\Models\Question;
use App\Models\Answer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnswerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_post_answer()
    {

        $user = User::factory()->create();
        $question = Question::factory()->create();

        $response = $this->actingAs($user)->post(route('answers.store', $question->id), [
            'body' => 'This is a helpful answer to your problem.',
        ]);

        $response->assertRedirect(route('questions.show', $question->id));
        
        $this->assertDatabaseHas('answer', [
            'body' => 'This is a helpful answer to your problem.',
            'author_id' => $user->id,
            'question_id' => $question->id,
        ]);
    }

    public function test_answer_requires_body()
    {
        $user = User::factory()->create();
        $question = Question::factory()->create();

        $response = $this->actingAs($user)->post(route('answers.store', $question->id), [
            'body' => '', 
        ]);

        $response->assertSessionHasErrors('body');
        
        $this->assertDatabaseMissing('answer', ['question_id' => $question->id]);
    }


    public function test_answers_are_displayed_on_question_page()
    {
        $user = User::factory()->create();
        $question = Question::factory()->create();
        
        // Create an answer linked to this question
        $answer = Answer::factory()->create([
            'question_id' => $question->id,
            'body' => 'Unique Content 12345'
        ]);

        $response = $this->actingAs($user)->get(route('questions.show', $question->id));

        $response->assertStatus(200);
     
        $response->assertSee('Unique Content 12345');
    }

    public function test_author_can_delete_own_answer()
    {
        $user = User::factory()->create();
        $question = Question::factory()->create();
        
        // Create an answer belonging to the user
        $answer = Answer::factory()->create([
            'author_id' => $user->id,
            'question_id' => $question->id
        ]);

        $response = $this->actingAs($user)->from(route('questions.show', $question->id))->delete(route('answers.destroy', $answer->id));

        $response->assertRedirect(route('questions.show', $question->id));
        
        $this->assertDatabaseMissing('answer', ['id' => $answer->id]);
    }

    public function test_user_cannot_delete_others_answer()
    {
        $owner = User::factory()->create();
        $attacker = User::factory()->create();
        
        $answer = Answer::factory()->create(['author_id' => $owner->id]);

        $response = $this->actingAs($attacker)->delete(route('answers.destroy', $answer->id));

        $response->assertStatus(403);
        
        $this->assertDatabaseHas('answer', ['id' => $answer->id]);
    }

    public function test_moderator_can_delete_others_answer()
    {
        $moderator = User::factory()->create(['role' => 'Moderator']);
        $regularUser = User::factory()->create();
        $question = Question::factory()->create();
        
        $answer = Answer::factory()->create([
            'author_id' => $regularUser->id, 
            'question_id' => $question->id
        ]);

        $response = $this->actingAs($moderator)->from(route('questions.show', $question->id))->delete(route('answers.destroy', $answer->id));

        $response->assertRedirect(route('questions.show', $question->id));
        $this->assertDatabaseMissing('answer', ['id' => $answer->id]);
    }

    public function test_user_can_view_my_answers_page()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('answers.mine'));

        $response->assertStatus(200);
        $response->assertSee('My Answers'); 
    }

    public function test_my_answers_page_shows_only_my_answers()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $question = Question::factory()->create();

        $userAnswer = Answer::factory()->create([
            'author_id' => $user->id,
            'question_id' => $question->id,
            'body' => 'This is the user s personal answer content.'
        ]);

        $otherAnswer = Answer::factory()->create([
            'author_id' => $otherUser->id,
            'question_id' => $question->id,
            'body' => 'This is someone elses answer content.'
        ]);

        $response = $this->actingAs($user)->get(route('answers.mine'));

        $response->assertStatus(200);
        $response->assertSee('This is the user s personal answer content.'); 
        $response->assertDontSee('This is someone elses answer content.'); 
    }

    public function test_guest_cannot_view_my_answers()
    {
        $response = $this->get(route('answers.mine'));

        $response->assertRedirect(route('login')); 
    }

    public function test_author_can_update_own_answer()
    {
        $user = User::factory()->create();
        $question = Question::factory()->create();
        $answer = Answer::factory()->create([
            'author_id' => $user->id, 
            'question_id' => $question->id
        ]);

        $updatedBody = 'Updated text.';

        $response = $this->actingAs($user)->put(route('answers.update', $answer->id), [
            'body' => $updatedBody
        ]);

        $response->assertRedirect(route('questions.show', $question->id));
        
        $this->assertDatabaseHas('answer', [
            'id' => $answer->id,
            'body' => $updatedBody
        ]);
    }

    public function test_user_cannot_update_others_answer()
    {
        $owner = User::factory()->create();
        $attacker = User::factory()->   create();
        
        $answer = Answer::factory()->create([
            'author_id' => $owner->id,
            'body' => 'Original Body'
        ]);

        $response = $this->actingAs($attacker)->put(route('answers.update', $answer->id), [
            'body' => 'Hacked Body'
        ]);

        $response->assertStatus(403);
        
        $this->assertDatabaseHas('answer', [
            'id' => $answer->id,
            'body' => 'Original Body'
        ]);
    }

    public function test_moderator_can_update_others_answer()
    {
        $moderator = User::factory()->create(['role' => 'Moderator']);
        
        $user = User::factory()->create();
        $question = Question::factory()->create();
        
        $answer = Answer::factory()->create([
            'author_id' => $user->id,
            'question_id' => $question->id
        ]);

        $response = $this->actingAs($moderator)->put(route('answers.update', $answer->id), [
            'body' => 'Moderated Content'
        ]);

        $response->assertRedirect(route('questions.show', $question->id));
        
        $this->assertDatabaseHas('answer', [
            'id' => $answer->id,
            'body' => 'Moderated Content'
        ]);
    }

    public function test_update_requires_body()
    {
        $user = User::factory()->create();
        $answer = Answer::factory()->create(['author_id' => $user->id]);

        $response = $this->actingAs($user)->put(route('answers.update', $answer->id), [
            'body' => '' 
        ]);

        $response->assertSessionHasErrors('body');

    }
}