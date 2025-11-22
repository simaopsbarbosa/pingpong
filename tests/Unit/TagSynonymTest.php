<?php

namespace Tests\Unit\Models;

use App\Models\Tag;
use App\Models\TagSynonym;
use Tests\TestCase;

class TagSynonymTest extends TestCase
{
    /**
     * Test that a tag synonym can be created.
     */
    public function test_tag_synonym_can_be_created(): void
    {
        $tag = Tag::create(['name' => 'php-test-' . uniqid()]);
        
        $synonym = TagSynonym::create([
            'tag_id' => $tag->id,
            'name' => 'php8-' . uniqid()
        ]);

        $this->assertNotNull($synonym);
        $this->assertEquals($tag->id, $synonym->tag_id);
        $this->assertDatabaseHas('thingy.tag_synonym', [
            'tag_id' => $tag->id,
            'name' => $synonym->name
        ]);
    }

    /**
     * Test tag synonym belongs to a tag.
     */
    public function test_tag_synonym_belongs_to_tag(): void
    {
        $tag = Tag::create(['name' => 'python']);
        
        $synonym = TagSynonym::create([
            'tag_id' => $tag->id,
            'name' => 'py'
        ]);

        $this->assertNotNull($synonym->tag);
        $this->assertEquals($tag->id, $synonym->tag->id);
        $this->assertEquals('python', $synonym->tag->name);
    }

    /**
     * Test tag synonym name must be unique.
     */
    public function test_tag_synonym_name_must_be_unique(): void
    {
        $tag1 = Tag::create(['name' => 'tag1']);
        $tag2 = Tag::create(['name' => 'tag2']);
        
        TagSynonym::create([
            'tag_id' => $tag1->id,
            'name' => 'unique-synonym'
        ]);

        // Attempting to create the same synonym name should fail
        $this->expectException(\Illuminate\Database\QueryException::class);
        
        TagSynonym::create([
            'tag_id' => $tag2->id,
            'name' => 'unique-synonym'
        ]);
    }
}
