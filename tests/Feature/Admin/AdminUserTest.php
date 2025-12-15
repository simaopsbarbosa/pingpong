<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Tests\TestCase;

class AdminUserTest extends TestCase
{
    public function test_admin_can_block_user()
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $user = User::factory()->create(['role' => 'Member', 'is_blocked' => false]);

        $response = $this->actingAs($admin)->put(route('admin.users.block', $user->id));

        $response->assertRedirect();
        $response->assertSessionHas('success');
        
        $this->assertTrue($user->fresh()->isBlocked());
    }

    public function test_admin_can_unblock_user()
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $blockedUser = User::factory()->create(['role' => 'Member', 'is_blocked' => true]);

        $response = $this->actingAs($admin)->put(route('admin.users.unblock', $blockedUser->id));

        $response->assertRedirect();
        $response->assertSessionHas('success');
        
        $this->assertFalse($blockedUser->fresh()->isBlocked());
    }

    public function test_non_admin_cannot_block_user()
    {
        $member = User::factory()->create(['role' => 'Member']);
        $targetUser = User::factory()->create(['role' => 'Member', 'is_blocked' => false]);

        $response = $this->actingAs($member)->put(route('admin.users.block', $targetUser->id));

        $response->assertRedirect(route('home'));
        $this->assertFalse($targetUser->fresh()->isBlocked());
    }

    public function test_admin_can_view_user_list_with_actions()
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $user = User::factory()->create(['role' => 'Member']);

        $response = $this->actingAs($admin)->get(route('admin.users.index'));

        $response->assertStatus(200);
        $response->assertSee($user->username);
        $response->assertSee('Block User'); // Check if dropdown content is present
    }

    public function test_admin_cannot_block_self()
    {
        $admin = User::factory()->create(['role' => 'Admin']);

        $response = $this->actingAs($admin)->put(route('admin.users.block', $admin->id));

        $response->assertForbidden();
        $this->assertFalse($admin->fresh()->isBlocked());
    }
}
