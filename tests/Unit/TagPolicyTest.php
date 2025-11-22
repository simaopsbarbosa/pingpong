<?php

namespace Tests\Unit\Policies;

use App\Models\Tag;
use App\Models\User;
use App\Policies\TagPolicy;
use Tests\TestCase;

class TagPolicyTest extends TestCase
{
    private TagPolicy $policy;
    private User $admin;
    private User $moderator;
    private User $member;
    private Tag $tag;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->policy = new TagPolicy();
        $this->admin = User::where('role', 'Admin')->first();
        $this->moderator = User::where('role', 'Moderator')->first();
        $this->member = User::where('role', 'Member')->first();
        $this->tag = Tag::first();
    }

    /**
     * Test anyone can view tags.
     */
    public function test_anyone_can_view_tags(): void
    {
        $this->assertTrue($this->policy->viewAny(null));
        $this->assertTrue($this->policy->viewAny($this->member));
        $this->assertTrue($this->policy->viewAny($this->admin));
    }

    /**
     * Test anyone can view a specific tag.
     */
    public function test_anyone_can_view_specific_tag(): void
    {
        $this->assertTrue($this->policy->view(null, $this->tag));
        $this->assertTrue($this->policy->view($this->member, $this->tag));
        $this->assertTrue($this->policy->view($this->admin, $this->tag));
    }

    /**
     * Test only admin can create tags.
     */
    public function test_only_admin_can_create_tags(): void
    {
        $this->assertTrue($this->policy->create($this->admin));
        $this->assertFalse($this->policy->create($this->moderator));
        $this->assertFalse($this->policy->create($this->member));
    }

    /**
     * Test only admin can update tags.
     */
    public function test_only_admin_can_update_tags(): void
    {
        $this->assertTrue($this->policy->update($this->admin, $this->tag));
        $this->assertFalse($this->policy->update($this->moderator, $this->tag));
        $this->assertFalse($this->policy->update($this->member, $this->tag));
    }

    /**
     * Test only admin can delete tags.
     */
    public function test_only_admin_can_delete_tags(): void
    {
        $this->assertTrue($this->policy->delete($this->admin, $this->tag));
        $this->assertFalse($this->policy->delete($this->moderator, $this->tag));
        $this->assertFalse($this->policy->delete($this->member, $this->tag));
    }

    /**
     * Test only admin can merge tags.
     */
    public function test_only_admin_can_merge_tags(): void
    {
        $this->assertTrue($this->policy->merge($this->admin));
        $this->assertFalse($this->policy->merge($this->moderator));
        $this->assertFalse($this->policy->merge($this->member));
    }

    /**
     * Test only admin can manage synonyms.
     */
    public function test_only_admin_can_manage_synonyms(): void
    {
        $this->assertTrue($this->policy->manageSynonyms($this->admin));
        $this->assertFalse($this->policy->manageSynonyms($this->moderator));
        $this->assertFalse($this->policy->manageSynonyms($this->member));
    }
}
