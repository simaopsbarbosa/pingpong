<?php

namespace Tests\Unit\Models;

use App\Models\Tag;
use App\Models\TagSynonym;
use App\Models\User;
use App\Models\Question;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TagTest extends TestCase
{
    /**
     * Test that a tag can be created.
     */
    public function test_tag_can_be_created(): void
    {
        $tag = Tag::create(['name' => 'test-tag-unique-' . uniqid()]);

        $this->assertNotNull($tag);
        $this->assertTrue(strlen($tag->name) > 0);
        $this->assertDatabaseHas('thingy.tag', ['id' => $tag->id]);
    }

    /**
     * Test tag has synonyms relationship.
     */
    public function test_tag_has_synonyms_relationship(): void
    {
        $tag = Tag::create(['name' => 'javascript']);
        
        TagSynonym::create([
            'tag_id' => $tag->id,
            'name' => 'js'
        ]);
        
        TagSynonym::create([
            'tag_id' => $tag->id,
            'name' => 'ecmascript'
        ]);

        $this->assertEquals(2, $tag->synonyms()->count());
        $this->assertContains('js', $tag->synonyms->pluck('name')->toArray());
        $this->assertContains('ecmascript', $tag->synonyms->pluck('name')->toArray());
    }

    /**
     * Test tag has questions relationship.
     */
    public function test_tag_has_questions_relationship(): void
    {
        $tag = Tag::where('name', 'laravel')->first();
        
        $this->assertNotNull($tag);
        $this->assertGreaterThan(0, $tag->questions()->count());
    }

    /**
     * Test tag has followers relationship.
     */
    public function test_tag_has_followers_relationship(): void
    {
        $tag = Tag::where('name', 'laravel')->first();
        
        $this->assertNotNull($tag);
        // The relationship exists even if count is 0
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsToMany::class, $tag->followers());
    }

    /**
     * Test tag merge functionality transfers questions.
     */
    public function test_tag_merge_transfers_questions(): void
    {
        // Create source and target tags
        $sourceTag = Tag::create(['name' => 'source-tag']);
        $targetTag = Tag::create(['name' => 'target-tag']);

        // Get a question and attach source tag
        $question = Question::first();
        $question->tags()->attach($sourceTag->id);

        $initialSourceQuestions = $sourceTag->questions()->count();
        $initialTargetQuestions = $targetTag->questions()->count();

        // Merge source into target
        $sourceTag->mergeInto($targetTag);

        // Verify question is now on target tag
        $this->assertTrue($targetTag->questions()->where('question_id', $question->id)->exists());
        
        // Verify source tag is deleted
        $this->assertDatabaseMissing('thingy.tag', ['id' => $sourceTag->id]);
    }

    /**
     * Test tag merge functionality transfers followers.
     */
    public function test_tag_merge_transfers_followers(): void
    {
        // Create source and target tags
        $sourceTag = Tag::create(['name' => 'source-tag-2']);
        $targetTag = Tag::create(['name' => 'target-tag-2']);

        // Get a user and make them follow source tag
        $user = User::where('role', 'Member')->first();
        $sourceTag->followers()->attach($user->id);

        // Merge source into target
        $sourceTag->mergeInto($targetTag);

        // Verify user now follows target tag
        $this->assertTrue($targetTag->followers()->where('user_id', $user->id)->exists());
        
        // Verify source tag is deleted
        $this->assertDatabaseMissing('thingy.tag', ['id' => $sourceTag->id]);
    }

    /**
     * Test tag merge creates synonym.
     */
    public function test_tag_merge_creates_synonym(): void
    {
        $sourceTag = Tag::create(['name' => 'old-name']);
        $targetTag = Tag::create(['name' => 'new-name']);

        $sourceTag->mergeInto($targetTag);

        // Verify old name is now a synonym of target tag
        $this->assertDatabaseHas('thingy.tag_synonym', [
            'tag_id' => $targetTag->id,
            'name' => 'old-name'
        ]);
    }

    /**
     * Test tag merge transfers existing synonyms.
     */
    public function test_tag_merge_transfers_synonyms(): void
    {
        $sourceTag = Tag::create(['name' => 'source-with-synonyms']);
        $targetTag = Tag::create(['name' => 'target-tag-3']);

        $uniqueId = uniqid();
        // Add synonyms to source tag
        TagSynonym::create([
            'tag_id' => $sourceTag->id,
            'name' => 'synonym1-' . $uniqueId
        ]);
        
        TagSynonym::create([
            'tag_id' => $sourceTag->id,
            'name' => 'synonym2-' . $uniqueId
        ]);

        $sourceTag->mergeInto($targetTag);

        // Verify synonyms are now on target tag
        $this->assertDatabaseHas('thingy.tag_synonym', [
            'tag_id' => $targetTag->id,
            'name' => 'synonym1-' . $uniqueId
        ]);
        
        $this->assertDatabaseHas('thingy.tag_synonym', [
            'tag_id' => $targetTag->id,
            'name' => 'synonym2-' . $uniqueId
        ]);
    }

    /**
     * Test tag cannot merge into itself.
     */
    public function test_tag_cannot_merge_into_itself(): void
    {
        $tag = Tag::create(['name' => 'self-merge-test']);

        $result = $tag->mergeInto($tag);

        $this->assertFalse($result);
        $this->assertDatabaseHas('thingy.tag', ['id' => $tag->id]);
    }

    /**
     * Test getting synonym names attribute.
     */
    public function test_get_synonym_names_attribute(): void
    {
        $tag = Tag::create(['name' => 'test-synonyms']);
        
        TagSynonym::create(['tag_id' => $tag->id, 'name' => 'syn1']);
        TagSynonym::create(['tag_id' => $tag->id, 'name' => 'syn2']);
        TagSynonym::create(['tag_id' => $tag->id, 'name' => 'syn3']);

        $synonymNames = $tag->getSynonymNamesAttribute();

        $this->assertIsArray($synonymNames);
        $this->assertCount(3, $synonymNames);
        $this->assertContains('syn1', $synonymNames);
        $this->assertContains('syn2', $synonymNames);
        $this->assertContains('syn3', $synonymNames);
    }
}
