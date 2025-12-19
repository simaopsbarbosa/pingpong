<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class ModeratorWarningTest extends TestCase
{
    public function test_moderator_can_warn_user()
    {
        $moderator = User::factory()->create(['role' => 'Moderator']);
        $userToWarn = User::factory()->create();

        $response = $this->actingAs($moderator)
            ->put(route('moderator.users.warn', $userToWarn->id), [
                'reason' => 'Inappropriate behavior',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'User warned successfully.');

        $this->assertDatabaseHas('warnings', [
            'user_id' => $userToWarn->id,
            'moderator_id' => $moderator->id,
            'reason' => 'Inappropriate behavior',
        ]);

        $this->assertDatabaseHas('notification', [
            'user_id' => $userToWarn->id,
            'content' => 'You have received a warning: Inappropriate behavior',
            'type' => 'General',
        ]);
    }

    public function test_member_cannot_warn_user()
    {
        $member = User::factory()->create(['role' => 'Member']);
        $userToWarn = User::factory()->create();

        $response = $this->actingAs($member)
            ->put(route('moderator.users.warn', $userToWarn->id), [
                'reason' => 'Inappropriate behavior',
            ]);

        $response->assertStatus(403);
    }

    public function test_member_cannot_suspend_user()
    {
        $member = User::factory()->create(['role' => 'Member']);
        $userToSuspend = User::factory()->create();

        $response = $this->actingAs($member)
            ->put(route('moderator.users.suspend', $userToSuspend->id), [
                'reason' => 'Spam',
                'duration' => 7,
            ]);

        $response->assertStatus(403);
    }
}
