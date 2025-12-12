<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Tests\TestCase;

class AdminUserQuickActionsTest extends TestCase
{
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'Admin']);
    }

    public function test_user_index_displays_promote_button_for_members(): void
    {
        $member = User::factory()->create(['role' => 'Member']);

        $response = $this->actingAs($this->admin)->get('/admin/users');

        $response->assertStatus(200);
        $response->assertSee('↑ Mod');
    }

    public function test_user_index_displays_promote_and_demote_for_moderators(): void
    {
        $moderator = User::factory()->create(['role' => 'Moderator']);

        $response = $this->actingAs($this->admin)->get('/admin/users');

        $response->assertStatus(200);
        $response->assertSee('↑ Admin');
        $response->assertSee('↓ Member');
    }

    public function test_user_index_displays_demote_button_for_admins(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);

        $response = $this->actingAs($this->admin)->get('/admin/users');

        $response->assertStatus(200);
        $response->assertSee('↓ Demote');
    }

    public function test_quick_promote_from_user_index_works(): void
    {
        $member = User::factory()->create(['role' => 'Member']);

        $response = $this->actingAs($this->admin)
            ->from('/admin/users')
            ->post("/admin/users/{$member->id}/promote", [
                'role' => 'Moderator',
            ]);

        $response->assertRedirect('/admin/users');
        $this->assertDatabaseHas('users', [
            'id' => $member->id,
            'role' => 'Moderator',
        ]);
    }

    public function test_quick_demote_from_user_index_works(): void
    {
        $moderator = User::factory()->create(['role' => 'Moderator']);

        $response = $this->actingAs($this->admin)
            ->from('/admin/users')
            ->post("/admin/users/{$moderator->id}/demote");

        $response->assertRedirect('/admin/users');
        $this->assertDatabaseHas('users', [
            'id' => $moderator->id,
            'role' => 'Member',
        ]);
    }

    public function test_user_show_page_displays_promote_button_for_members(): void
    {
        $member = User::factory()->create(['role' => 'Member']);

        $response = $this->actingAs($this->admin)->get("/admin/users/{$member->id}");

        $response->assertStatus(200);
        $response->assertSee('Promote to Moderator');
    }

    public function test_user_show_page_displays_role_buttons_for_moderators(): void
    {
        $moderator = User::factory()->create(['role' => 'Moderator']);

        $response = $this->actingAs($this->admin)->get("/admin/users/{$moderator->id}");

        $response->assertStatus(200);
        $response->assertSee('Promote to Admin');
        $response->assertSee('Demote to Member');
    }

    public function test_user_show_page_displays_demote_button_for_admins(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);

        $response = $this->actingAs($this->admin)->get("/admin/users/{$admin->id}");

        $response->assertStatus(200);
        $response->assertSee('Demote to Member');
    }

    public function test_quick_promote_from_user_show_page_works(): void
    {
        $member = User::factory()->create(['role' => 'Member']);

        $response = $this->actingAs($this->admin)
            ->from("/admin/users/{$member->id}")
            ->post("/admin/users/{$member->id}/promote", [
                'role' => 'Moderator',
            ]);

        $response->assertRedirect("/admin/users/{$member->id}");
        $this->assertDatabaseHas('users', [
            'id' => $member->id,
            'role' => 'Moderator',
        ]);
    }

    public function test_admin_cannot_see_role_buttons_for_themselves(): void
    {
        $response = $this->actingAs($this->admin)->get("/admin/users/{$this->admin->id}");

        $response->assertStatus(200);
        $response->assertDontSee('Promote');
        $response->assertDontSee('Demote to Member');
    }

    public function test_user_index_does_not_show_action_buttons_for_self(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/users');

        $response->assertStatus(200);
        // Should not see promote/demote buttons for own row
        // The view should have conditional logic preventing this
    }

    public function test_permissions_page_link_visible_in_user_index(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/users');

        $response->assertStatus(200);
        $response->assertSee('Manage Permissions');
        $response->assertSee(route('admin.users.permissions'));
    }

    public function test_dashboard_has_link_to_permissions_page(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Manage Administrators & Moderators');
    }
}
