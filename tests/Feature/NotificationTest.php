<?php

namespace Tests\Feature;

use App\Models\Answer;
use App\Models\Notification;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_receives_notification_when_answer_is_posted()
    {
        $author = User::factory()->create();
        $responder = User::factory()->create();

        $question = Question::factory()->create([
            'author_id' => $author->id,
            'title' => 'Test Question',
        ]);

        $this->actingAs($responder)
            ->post(route('answers.store', $question->id), [
                'body' => 'This is a helpful answer.',
            ]);

        $this->assertDatabaseHas('notification', [
            'user_id' => $author->id,
            'type' => 'Answer Posted',
            'is_read' => false,
        ]);
    }

    public function test_user_receives_notification_on_upvote()
    {
        $author = User::factory()->create();
        $voter = User::factory()->create();

        $question = Question::factory()->create();
        $answer = Answer::factory()->create([
            'author_id' => $author->id,
            'question_id' => $question->id,
        ]);

        $author->notification_preferences = ['vote' => ['database' => true]];
        $author->save();

        $this->actingAs($voter)
            ->postJson(route('answers.vote', $answer->id), [
                'is_positive' => true,
            ]);

        $this->assertDatabaseHas('notification', [
            'user_id' => $author->id,
            'type' => 'Vote Received',
            'is_read' => false,
        ]);
    }

    public function test_user_does_not_receive_notification_on_downvote()
    {
        $author = User::factory()->create();
        $voter = User::factory()->create();

        $question = Question::factory()->create();
        $answer = Answer::factory()->create([
            'author_id' => $author->id,
            'question_id' => $question->id,
        ]);

        $author->notification_preferences = ['vote' => ['database' => true]];
        $author->save();

        $this->actingAs($voter)
            ->postJson(route('answers.vote', $answer->id), [
                'is_positive' => false,
            ]);

        $this->assertDatabaseMissing('notification', [
            'user_id' => $author->id,
            'type' => 'Vote Received',
        ]);
    }

    public function test_user_can_mark_notification_as_read()
    {
        $user = User::factory()->create();

        $notification = Notification::factory()->for($user)->create();

        $response = $this->actingAs($user)
            ->post(route('notifications.markRead', $notification->id));

        $this->assertDatabaseHas('notification', [
            'id' => $notification->id,
            'is_read' => true,
        ]);

        $response->assertRedirect();
    }

    public function test_user_can_snooze_notification()
    {
        $user = User::factory()->create();

        $notification = Notification::factory()->for($user)->create();

        $this->actingAs($user)
            ->post(route('notifications.snooze', $notification->id), [
                'minutes' => 60,
            ]);

        $freshNotif = $notification->fresh();

        $this->assertNotNull($freshNotif->snoozed_until);
        $this->assertTrue($freshNotif->snoozed_until->gt(now()));
    }

    public function test_user_cannot_read_others_notifications()
    {
        $user = User::factory()->create();
        $attacker = User::factory()->create();

        $notification = Notification::factory()->for($user)->create();

        $response = $this->actingAs($attacker)
            ->post(route('notifications.markRead', $notification->id));

        $response->assertStatus(403);

        $this->assertDatabaseHas('notification', [
            'id' => $notification->id,
            'is_read' => false,
        ]);
    }
}
