<?php

namespace Tests\Feature\User;

use App\Models\Answer;
use App\Models\Comment;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DeleteAccountTest extends TestCase
{
    // Use RefreshDatabase to ensure a clean state, 
    // but we need to be careful if the parent TestCase also seeds.
    // Given the project structure, I will try without RefreshDatabase first 
    // and rely on the parent TestCase setup if it's doing full resets.
    // However, for safety in standard Laravel apps, RefreshDatabase is good.
    // Let's assume standard behavior + the seeded data from TestCase.
    
    // use RefreshDatabase;

    public function test_user_can_delete_their_own_account_with_correct_password()
    {
        $password = 'password123';
        $user = User::factory()->create([
            'password' => Hash::make($password),
        ]);

        $this->actingAs($user);

        // Create some content to verify anonymization
        $question = Question::factory()->create(['author_id' => $user->id]);
        $answer = Answer::factory()->create(['author_id' => $user->id, 'question_id' => $question->id]);
        // Note: Comment factory might need adjustments if it requires specific relations
        // Assuming simple factory usage works based on UserFactory
        $comment = Comment::factory()->create(['author_id' => $user->id, 'question_id' => $question->id]);

        $response = $this->delete('/me/profile', [
            'password' => $password,
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('success', 'Your account has been deleted.');
        
        $this->assertGuest();

        // Verify user is deleted
        $this->assertDatabaseMissing('users', ['id' => $user->id]);

        // Verify content remains but author_id is null (anonymized)
        $this->assertDatabaseHas('question', [
            'id' => $question->id,
            'author_id' => null,
        ]);
        
        $this->assertDatabaseHas('answer', [
            'id' => $answer->id,
            'author_id' => null,
        ]);

        $this->assertDatabaseHas('comment', [
            'id' => $comment->id,
            'author_id' => null,
        ]);
    }

    public function test_user_cannot_delete_account_with_incorrect_password()
    {
        $user = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);

        $this->actingAs($user);

        $response = $this->delete('/me/profile', [
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrorsIn('userDeletion', ['password']);
        
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    public function test_admin_can_delete_user_account()
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $userToDelete = User::factory()->create(['role' => 'Member']);

        $question = Question::factory()->create(['author_id' => $userToDelete->id]);

        $this->actingAs($admin);

        $response = $this->delete(route('admin.users.destroy', $userToDelete));

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $userToDelete->id]);
        
        // Check anonymization
        $this->assertDatabaseHas('question', [
            'id' => $question->id,
            'author_id' => null,
        ]);
    }

    public function test_unauthenticated_user_cannot_delete_account()
    {
        $response = $this->delete('/me/profile', [
            'password' => 'password',
        ]);

        $response->assertRedirect('/login');
    }
}
