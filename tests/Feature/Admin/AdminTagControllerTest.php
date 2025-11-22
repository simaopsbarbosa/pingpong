<?php

namespace Tests\Feature\Admin;

use App\Models\Tag;
use App\Models\TagSynonym;
use App\Models\User;
use Tests\TestCase;

class AdminTagControllerTest extends TestCase
{
    private User $admin;
    private User $member;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->withoutVite();
        
        $this->admin = User::where('role', 'Admin')->first();
        $this->member = User::where('role', 'Member')->first();
    }

    /**
     * Test admin can access tag index page.
     */
    public function test_admin_can_access_tag_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.tags.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.tags.index');
        $response->assertViewHas('tags');
    }

    /**
     * Test non-admin cannot access tag index page.
     */
    public function test_non_admin_cannot_access_tag_index(): void
    {
        $response = $this->actingAs($this->member)->get(route('admin.tags.index'));

        $response->assertRedirect(route('feed'));
        $response->assertSessionHasErrors('access');
    }

    /**
     * Test guest cannot access tag index page.
     */
    public function test_guest_cannot_access_tag_index(): void
    {
        $response = $this->get(route('admin.tags.index'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test admin can search tags.
     */
    public function test_admin_can_search_tags(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.tags.index', ['search' => 'laravel']));

        $response->assertStatus(200);
        $response->assertViewHas('tags');
    }

    /**
     * Test admin can access create tag page.
     */
    public function test_admin_can_access_create_tag_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.tags.create'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.tags.create');
    }

    /**
     * Test admin can create a tag.
     */
    public function test_admin_can_create_tag(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.tags.store'), [
            'name' => 'new-test-tag',
            'synonyms' => 'test-syn1, test-syn2',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('thingy.tag', ['name' => 'new-test-tag']);
        $this->assertDatabaseHas('thingy.tag_synonym', ['name' => 'test-syn1']);
        $this->assertDatabaseHas('thingy.tag_synonym', ['name' => 'test-syn2']);
    }

    /**
     * Test admin cannot create duplicate tag.
     */
    public function test_admin_cannot_create_duplicate_tag(): void
    {
        Tag::create(['name' => 'duplicate-tag']);

        $response = $this->actingAs($this->admin)->post(route('admin.tags.store'), [
            'name' => 'duplicate-tag',
        ]);

        $response->assertSessionHasErrors('name');
    }

    /**
     * Test admin can create tag without synonyms.
     */
    public function test_admin_can_create_tag_without_synonyms(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.tags.store'), [
            'name' => 'tag-no-synonyms',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('thingy.tag', ['name' => 'tag-no-synonyms']);
    }

    /**
     * Test admin can view tag details.
     */
    public function test_admin_can_view_tag_details(): void
    {
        $tag = Tag::first();

        $response = $this->actingAs($this->admin)->get(route('admin.tags.show', $tag));

        $response->assertStatus(200);
        $response->assertViewIs('admin.tags.show');
        $response->assertViewHas('tag');
        $response->assertViewHas('recentQuestions');
    }

    /**
     * Test admin can access edit tag page.
     */
    public function test_admin_can_access_edit_tag_page(): void
    {
        $tag = Tag::first();

        $response = $this->actingAs($this->admin)->get(route('admin.tags.edit', $tag));

        $response->assertStatus(200);
        $response->assertViewIs('admin.tags.edit');
        $response->assertViewHas('tag');
    }

    /**
     * Test admin can update tag.
     */
    public function test_admin_can_update_tag(): void
    {
        $tag = Tag::create(['name' => 'old-name-' . uniqid()]);
        $uniqueSyn1 = 'syn1-' . uniqid();
        $uniqueSyn2 = 'syn2-' . uniqid();

        $response = $this->actingAs($this->admin)->put(route('admin.tags.update', $tag), [
            'name' => 'updated-name-' . uniqid(),
            'synonyms' => "$uniqueSyn1, $uniqueSyn2",
        ]);

        $response->assertRedirect(route('admin.tags.show', $tag));
    }

    /**
     * Test admin can update tag synonyms.
     */
    public function test_admin_can_update_tag_synonyms(): void
    {
        $tag = Tag::create(['name' => 'tag-with-synonyms']);
        TagSynonym::create(['tag_id' => $tag->id, 'name' => 'old-syn']);

        $response = $this->actingAs($this->admin)->put(route('admin.tags.update', $tag), [
            'name' => 'tag-with-synonyms',
            'synonyms' => 'new-syn1, new-syn2',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseMissing('thingy.tag_synonym', [
            'tag_id' => $tag->id,
            'name' => 'old-syn'
        ]);
        $this->assertDatabaseHas('thingy.tag_synonym', [
            'tag_id' => $tag->id,
            'name' => 'new-syn1'
        ]);
    }

    /**
     * Test admin can delete tag without questions.
     */
    public function test_admin_can_delete_tag_without_questions(): void
    {
        $tag = Tag::create(['name' => 'deletable-tag']);

        $response = $this->actingAs($this->admin)->delete(route('admin.tags.destroy', $tag));

        $response->assertRedirect(route('admin.tags.index'));
        $this->assertDatabaseMissing('thingy.tag', ['id' => $tag->id]);
    }

    /**
     * Test admin cannot delete tag with questions.
     */
    public function test_admin_cannot_delete_tag_with_questions(): void
    {
        $tag = Tag::whereHas('questions')->first();

        if (!$tag) {
            $this->markTestSkipped('No tag with questions found in database');
        }

        $response = $this->actingAs($this->admin)->delete(route('admin.tags.destroy', $tag));

        $response->assertSessionHasErrors();
        $this->assertDatabaseHas('thingy.tag', ['id' => $tag->id]);
    }

    /**
     * Test admin can access merge form.
     */
    public function test_admin_can_access_merge_form(): void
    {
        $tag = Tag::first();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.tags.merge.form', $tag));

        $response->assertStatus(200);
        $response->assertViewIs('admin.tags.merge');
        $response->assertViewHas('tag');
        $response->assertViewHas('availableTags');
    }

    /**
     * Test admin can merge tags.
     */
    public function test_admin_can_merge_tags(): void
    {
        $sourceTag = Tag::create(['name' => 'source-merge']);
        $targetTag = Tag::create(['name' => 'target-merge']);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.tags.merge', $sourceTag), [
                'target_tag_id' => $targetTag->id,
            ]);

        $response->assertRedirect(route('admin.tags.show', $targetTag));
        $this->assertDatabaseMissing('thingy.tag', ['id' => $sourceTag->id]);
        $this->assertDatabaseHas('thingy.tag_synonym', [
            'tag_id' => $targetTag->id,
            'name' => 'source-merge'
        ]);
    }

    /**
     * Test admin cannot merge tag into itself.
     */
    public function test_admin_cannot_merge_tag_into_itself(): void
    {
        $tag = Tag::create(['name' => 'self-merge']);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.tags.merge', $tag), [
                'target_tag_id' => $tag->id,
            ]);

        $response->assertSessionHasErrors();
    }

    /**
     * Test admin can add synonym to tag.
     */
    public function test_admin_can_add_synonym(): void
    {
        $tag = Tag::create(['name' => 'tag-for-synonym']);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.tags.synonyms.add', $tag), [
                'synonym' => 'new-synonym',
            ]);

        $response->assertRedirect(route('admin.tags.show', $tag));
        $this->assertDatabaseHas('thingy.tag_synonym', [
            'tag_id' => $tag->id,
            'name' => 'new-synonym'
        ]);
    }

    /**
     * Test admin cannot add duplicate synonym.
     */
    public function test_admin_cannot_add_duplicate_synonym(): void
    {
        $tag = Tag::create(['name' => 'tag-dup-syn']);
        TagSynonym::create(['tag_id' => $tag->id, 'name' => 'existing-synonym']);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.tags.synonyms.add', $tag), [
                'synonym' => 'existing-synonym',
            ]);

        $response->assertSessionHasErrors();
    }

    /**
     * Test admin can remove synonym from tag.
     */
    public function test_admin_can_remove_synonym(): void
    {
        $tag = Tag::create(['name' => 'tag-remove-syn']);
        TagSynonym::create(['tag_id' => $tag->id, 'name' => 'removable-synonym']);

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.tags.synonyms.remove', [$tag, 'removable-synonym']));

        $response->assertRedirect(route('admin.tags.show', $tag));
        $this->assertDatabaseMissing('thingy.tag_synonym', [
            'tag_id' => $tag->id,
            'name' => 'removable-synonym'
        ]);
    }

    /**
     * Test non-admin cannot create tag.
     */
    public function test_non_admin_cannot_create_tag(): void
    {
        $response = $this->actingAs($this->member)
            ->post(route('admin.tags.store'), [
                'name' => 'unauthorized-tag',
            ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('access');
        $this->assertDatabaseMissing('thingy.tag', ['name' => 'unauthorized-tag']);
    }

    /**
     * Test non-admin cannot update tag.
     */
    public function test_non_admin_cannot_update_tag(): void
    {
        $tag = Tag::create(['name' => 'protected-tag']);

        $response = $this->actingAs($this->member)
            ->put(route('admin.tags.update', $tag), [
                'name' => 'hacked-name',
            ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('access');
        $this->assertDatabaseHas('thingy.tag', ['name' => 'protected-tag']);
    }

    /**
     * Test non-admin cannot delete tag.
     */
    public function test_non_admin_cannot_delete_tag(): void
    {
        $tag = Tag::create(['name' => 'protected-delete-tag']);

        $response = $this->actingAs($this->member)
            ->delete(route('admin.tags.destroy', $tag));

        $response->assertRedirect();
        $response->assertSessionHasErrors('access');
        $this->assertDatabaseHas('thingy.tag', ['id' => $tag->id]);
    }

    /**
     * Test non-admin cannot merge tags.
     */
    public function test_non_admin_cannot_merge_tags(): void
    {
        $sourceTag = Tag::create(['name' => 'source-protected']);
        $targetTag = Tag::create(['name' => 'target-protected']);

        $response = $this->actingAs($this->member)
            ->post(route('admin.tags.merge', $sourceTag), [
                'target_tag_id' => $targetTag->id,
            ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('access');
        $this->assertDatabaseHas('thingy.tag', ['id' => $sourceTag->id]);
    }

    /**
     * Test non-admin cannot add synonym.
     */
    public function test_non_admin_cannot_add_synonym(): void
    {
        $tag = Tag::create(['name' => 'protected-syn-tag']);

        $response = $this->actingAs($this->member)
            ->post(route('admin.tags.synonyms.add', $tag), [
                'synonym' => 'unauthorized-synonym',
            ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('access');
        $this->assertDatabaseMissing('thingy.tag_synonym', ['name' => 'unauthorized-synonym']);
    }
}
