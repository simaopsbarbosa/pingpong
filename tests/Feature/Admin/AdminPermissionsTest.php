<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Tests\TestCase;

class AdminPermissionsTest extends TestCase
{
    protected User $admin;
    protected User $moderator;
    protected User $member;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'Admin']);
        $this->moderator = User::factory()->create(['role' => 'Moderator']);
        $this->member = User::factory()->create(['role' => 'Member']);
    }

    public function test_admin_can_access_permissions_page(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/permissions');

        $response->assertStatus(200);
        $response->assertViewIs('pages.admin.users.permissions');
        $response->assertViewHas(['admins', 'moderators']);
    }

    public function test_moderator_cannot_access_permissions_page(): void
    {
        $response = $this->actingAs($this->moderator)->get('/admin/permissions');

        $response->assertStatus(302);
        $response->assertRedirect('/me/feed');
    }

    public function test_member_cannot_access_permissions_page(): void
    {
        $response = $this->actingAs($this->member)->get('/admin/permissions');

        $response->assertStatus(302);
        $response->assertRedirect('/me/feed');
    }

    public function test_guest_cannot_access_permissions_page(): void
    {
        $response = $this->get('/admin/permissions');

        $response->assertStatus(302);
        $response->assertRedirect('/login');
    }

    public function test_admin_can_promote_member_to_moderator(): void
    {
        $user = User::factory()->create(['role' => 'Member']);

        $response = $this->actingAs($this->admin)->post("/admin/users/{$user->id}/promote", [
            'role' => 'Moderator',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'Moderator',
        ]);
    }

    public function test_admin_can_promote_moderator_to_admin(): void
    {
        $user = User::factory()->create(['role' => 'Moderator']);

        $response = $this->actingAs($this->admin)->post("/admin/users/{$user->id}/promote", [
            'role' => 'Admin',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'Admin',
        ]);
    }

    public function test_admin_can_demote_admin_to_member(): void
    {
        $user = User::factory()->create(['role' => 'Admin']);

        $response = $this->actingAs($this->admin)->post("/admin/users/{$user->id}/demote");

        $response->assertStatus(302);
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'Member',
        ]);
    }

    public function test_admin_can_demote_moderator_to_member(): void
    {
        $user = User::factory()->create(['role' => 'Moderator']);

        $response = $this->actingAs($this->admin)->post("/admin/users/{$user->id}/demote");

        $response->assertStatus(302);
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'Member',
        ]);
    }

    public function test_admin_cannot_promote_to_invalid_role(): void
    {
        $user = User::factory()->create(['role' => 'Member']);

        $response = $this->actingAs($this->admin)->post("/admin/users/{$user->id}/promote", [
            'role' => 'SuperAdmin',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors('role');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'Member',
        ]);
    }

    public function test_admin_cannot_change_own_role(): void
    {
        $response = $this->actingAs($this->admin)->post("/admin/users/{$this->admin->id}/demote");

        $response->assertStatus(403);

        $this->assertDatabaseHas('users', [
            'id' => $this->admin->id,
            'role' => 'Admin',
        ]);
    }

    public function test_moderator_cannot_promote_users(): void
    {
        $user = User::factory()->create(['role' => 'Member']);

        $response = $this->actingAs($this->moderator)->post("/admin/users/{$user->id}/promote", [
            'role' => 'Moderator',
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/me/feed');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'Member',
        ]);
    }

    public function test_moderator_cannot_demote_users(): void
    {
        $user = User::factory()->create(['role' => 'Admin']);

        $response = $this->actingAs($this->moderator)->post("/admin/users/{$user->id}/demote");

        $response->assertStatus(302);
        $response->assertRedirect('/me/feed');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'Admin',
        ]);
    }

    public function test_member_cannot_promote_users(): void
    {
        $user = User::factory()->create(['role' => 'Member']);

        $response = $this->actingAs($this->member)->post("/admin/users/{$user->id}/promote", [
            'role' => 'Moderator',
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/me/feed');
    }

    public function test_permissions_page_displays_all_admins(): void
    {
        $admin1 = User::factory()->create(['role' => 'Admin', 'username' => 'admin1']);
        $admin2 = User::factory()->create(['role' => 'Admin', 'username' => 'admin2']);

        $response = $this->actingAs($this->admin)->get('/admin/permissions');

        $response->assertStatus(200);
        $response->assertSee($admin1->username);
        $response->assertSee($admin2->username);
    }

    public function test_permissions_page_displays_all_moderators(): void
    {
        $mod1 = User::factory()->create(['role' => 'Moderator', 'username' => 'moderator1']);
        $mod2 = User::factory()->create(['role' => 'Moderator', 'username' => 'moderator2']);

        $response = $this->actingAs($this->admin)->get('/admin/permissions');

        $response->assertStatus(200);
        $response->assertSee($mod1->username);
        $response->assertSee($mod2->username);
    }

    public function test_permissions_page_does_not_display_regular_members(): void
    {
        $member = User::factory()->create(['role' => 'Member', 'username' => 'regularmember']);

        $response = $this->actingAs($this->admin)->get('/admin/permissions');

        $response->assertStatus(200);
        $response->assertDontSee($member->username);
    }

    public function test_promote_redirects_back_with_success_message(): void
    {
        $user = User::factory()->create(['role' => 'Member']);

        $response = $this->actingAs($this->admin)
            ->from('/admin/permissions')
            ->post("/admin/users/{$user->id}/promote", [
                'role' => 'Moderator',
            ]);

        $response->assertRedirect('/admin/permissions');
        $response->assertSessionHas('success');
    }

    public function test_demote_redirects_back_with_success_message(): void
    {
        $user = User::factory()->create(['role' => 'Moderator']);

        $response = $this->actingAs($this->admin)
            ->from('/admin/permissions')
            ->post("/admin/users/{$user->id}/demote");

        $response->assertRedirect('/admin/permissions');
        $response->assertSessionHas('success');
    }

    public function test_role_changes_are_immediate(): void
    {
        $user = User::factory()->create(['role' => 'Member']);

        $this->actingAs($this->admin)->post("/admin/users/{$user->id}/promote", [
            'role' => 'Moderator',
        ]);

        $user->refresh();
        $this->assertEquals('Moderator', $user->role);
        $this->assertTrue($user->isModerator());
    }

    public function test_promotion_maintains_other_user_data(): void
    {
        $user = User::factory()->create([
            'role' => 'Member',
            'username' => 'testuser',
            'email' => 'test@example.com',
            'reputation' => 100,
        ]);

        $this->actingAs($this->admin)->post("/admin/users/{$user->id}/promote", [
            'role' => 'Moderator',
        ]);

        $user->refresh();
        $this->assertEquals('testuser', $user->username);
        $this->assertEquals('test@example.com', $user->email);
        $this->assertEquals(100, $user->reputation);
        $this->assertEquals('Moderator', $user->role);
    }
}
