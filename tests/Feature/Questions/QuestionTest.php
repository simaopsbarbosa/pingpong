<?php

namespace Tests\Feature\Questions;

use App\Models\Attachment;
use App\Models\Question;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class QuestionTest extends TestCase
{
    public function test_user_can_view_feed()
    {
        $user = User::factory()->create();
        $question = Question::factory()->create();

        // User must follow the question or a tag to see it in feed
        $user->followedQuestions()->attach($question->id);

        $response = $this->actingAs($user)->get(route('feed'));

        $response->assertStatus(200);
        $response->assertSee($question->title);
    }

    public function test_feed_shows_attachment_count()
    {
        $user = User::factory()->create();
        $question = Question::factory()->create();

        // User must follow the question to see it in feed
        $user->followedQuestions()->attach($question->id);

        // Create an attachment for the question
        $attachment = new Attachment;
        $attachment->question_id = $question->id;
        $attachment->file_path = 'dummy/path.jpg';
        $attachment->save();

        $response = $this->actingAs($user)->get(route('feed'));

        $response->assertStatus(200);
        $response->assertSee('1 Attachment');
    }

    public function test_user_can_view_create_question_form()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('questions.create'));

        $response->assertStatus(200);
    }

    public function test_user_can_create_question_without_attachment()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('questions.store'), [
            'title' => 'New Question',
            'body' => 'This is the body of the new question.',
        ]);

        $question = Question::where('title', 'New Question')->first();
        $response->assertRedirect(route('questions.show', $question->id));
        $this->assertDatabaseHas('question', [
            'title' => 'New Question',
            'author_id' => $user->id,
        ]);
    }

    public function test_user_can_create_question_with_image_attachment()
    {
        Storage::fake('pingpong');
        $user = User::factory()->create();
        $file = UploadedFile::fake()->image('photo.jpg');

        $response = $this->actingAs($user)->post(route('questions.store'), [
            'title' => 'Question with Image',
            'body' => 'Look at this image.',
            'attachment' => $file,
        ]);

        $question = Question::where('title', 'Question with Image')->first();
        $response->assertRedirect(route('questions.show', $question->id));

        $question = Question::where('title', 'Question with Image')->first();
        $this->assertNotNull($question);

        $this->assertDatabaseHas('attachment', [
            'question_id' => $question->id,
        ]);

        // Get the attachment path from DB to verify storage
        $attachment = $question->attachments()->first();
        $this->assertTrue(Storage::disk('pingpong')->exists('attachments/'.$attachment->file_path));
    }

    public function test_user_cannot_upload_non_image_attachment()
    {
        Storage::fake('pingpong');
        $user = User::factory()->create();
        $file = UploadedFile::fake()->create('document.pdf', 100);

        $response = $this->actingAs($user)->post(route('questions.store'), [
            'title' => 'Question with PDF',
            'body' => 'This should fail.',
            'attachment' => $file,
        ]);

        $response->assertSessionHasErrors('attachment');
        $this->assertDatabaseMissing('question', ['title' => 'Question with PDF']);
    }

    public function test_user_can_view_question_details()
    {
        $user = User::factory()->create();
        $question = Question::factory()->create();

        $response = $this->actingAs($user)->get(route('questions.show', $question->id));

        $response->assertStatus(200);
        $response->assertSee($question->title);
        $response->assertSee($question->body);
    }

    public function test_author_can_delete_own_question()
    {
        Storage::fake('pingpong');
        $user = User::factory()->create();
        $question = Question::factory()->create(['author_id' => $user->id]);

        // Add an attachment to verify it gets deleted
        $file = UploadedFile::fake()->image('photo.jpg');
        $fileName = $file->hashName();
        $file->storeAs('attachments', $fileName, 'pingpong');

        $attachment = new Attachment;
        $attachment->question_id = $question->id;
        $attachment->file_path = $fileName;
        $attachment->save();

        $response = $this->actingAs($user)->delete(route('questions.destroy', $question->id));

        $response->assertRedirect(route('questions.mine'));
        $this->assertDatabaseMissing('question', ['id' => $question->id]);
        $this->assertDatabaseMissing('attachment', ['id' => $attachment->id]);
        $this->assertFalse(Storage::disk('pingpong')->exists('attachments/'.$fileName));
    }

    public function test_user_cannot_delete_others_question()
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $question = Question::factory()->create(['author_id' => $owner->id]);

        $response = $this->actingAs($otherUser)->delete(route('questions.destroy', $question->id));

        $response->assertStatus(403);
        $this->assertDatabaseHas('question', ['id' => $question->id]);
    }
}
