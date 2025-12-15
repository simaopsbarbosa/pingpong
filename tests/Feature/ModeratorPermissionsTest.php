<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\Report;
use App\Models\User;
use Tests\TestCase;

class ModeratorPermissionsTest extends TestCase
{
    public function test_admin_can_update_own_report_case()
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $question = Question::factory()->create(['author_id' => $admin->id]);
        
        Report::create([
            'reporter_id' => User::factory()->create()->id,
            'reported_user_id' => $admin->id,
            'question_id' => $question->id,
            'reason' => 'Test reason',
            'status' => 'Pending',
        ]);

        $response = $this->actingAs($admin)
            ->put(route('moderator.cases.update', ['type' => 'question', 'id' => $question->id]), [
                'db_status' => 'Resolved',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('report', [
            'question_id' => $question->id,
            'status' => 'Resolved',
        ]);
    }

    public function test_moderator_cannot_update_own_report_case()
    {
        $moderator = User::factory()->create(['role' => 'Moderator']);
        $question = Question::factory()->create(['author_id' => $moderator->id]);
        
        Report::create([
            'reporter_id' => User::factory()->create()->id,
            'reported_user_id' => $moderator->id,
            'question_id' => $question->id,
            'reason' => 'Test reason',
            'status' => 'Pending',
        ]);

        $response = $this->actingAs($moderator)
            ->put(route('moderator.cases.update', ['type' => 'question', 'id' => $question->id]), [
                'db_status' => 'Resolved',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'You cannot moderate your own content.');
        
        // Status should NOT change
        $this->assertDatabaseHas('report', [
            'question_id' => $question->id,
            'status' => 'Pending',
        ]);
    }

    public function test_moderator_can_update_others_report_case()
    {
        $moderator = User::factory()->create(['role' => 'Moderator']);
        $otherUser = User::factory()->create();
        $question = Question::factory()->create(['author_id' => $otherUser->id]);
        
        Report::create([
            'reporter_id' => User::factory()->create()->id,
            'reported_user_id' => $otherUser->id,
            'question_id' => $question->id,
            'reason' => 'Test reason',
            'status' => 'Pending',
        ]);

        $response = $this->actingAs($moderator)
            ->put(route('moderator.cases.update', ['type' => 'question', 'id' => $question->id]), [
                'db_status' => 'Resolved',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('report', [
            'question_id' => $question->id,
            'status' => 'Resolved',
        ]);
    }
}
