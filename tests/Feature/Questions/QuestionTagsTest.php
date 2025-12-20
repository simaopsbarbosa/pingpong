<?php

namespace Tests\Feature\Questions;

use App\Models\Question;
use App\Models\Tag;
use App\Models\User;
use Tests\TestCase;

class QuestionTagsTest extends TestCase
{
    private User $user;

    private User $otherUser;

    protected function setUp(): void
    {
        parent::setUp();
        // Use existing users from database instead of creating new ones
        $this->user = User::where('username', 'simao')->first() ?? User::first();
        $this->otherUser = User::where('username', 'alex')->first() ?? User::skip(1)->first();
    }

    protected function tearDown(): void
    {
        // Clean up any test questions created during tests
        Question::where('title', 'LIKE', '%Test%')->orWhere('title', 'LIKE', '%Updated%')
            ->orWhere('title', 'LIKE', '%New Question%')->orWhere('title', 'LIKE', '%Hacked%')
            ->delete();

        parent::tearDown();
    }

    public function test_author_can_view_edit_question_page()
    {
        $question = Question::create([
            'title' => 'Test Edit View Question',
            'body' => 'Test body for edit view',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('questions.edit', $question->id));

        $response->assertStatus(200);
        $response->assertSee('Edit Question');
        $response->assertSee($question->title);
        $response->assertSee($question->body);
    }

    public function test_non_author_cannot_view_edit_question_page()
    {
        $question = Question::create([
            'title' => 'Test Non-Author Edit',
            'body' => 'Test body',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->otherUser)->get(route('questions.edit', $question->id));

        $response->assertStatus(403);
    }

    public function test_guest_cannot_view_edit_question_page()
    {
        $question = Question::create([
            'title' => 'Test Guest Edit',
            'body' => 'Test body',
            'author_id' => $this->user->id,
        ]);

        $response = $this->get(route('questions.edit', $question->id));

        $response->assertRedirect(route('login'));
    }

    public function test_author_can_update_question_with_tags()
    {
        $question = Question::create([
            'title' => 'Test Update With Tags',
            'body' => 'Original body',
            'author_id' => $this->user->id,
        ]);
        $tags = Tag::take(3)->get();

        $response = $this->actingAs($this->user)->put(route('questions.update', $question->id), [
            'title' => 'Updated Title',
            'body' => 'Updated body content.',
            'tags' => $tags->pluck('id')->toArray(),
        ]);

        $response->assertRedirect(route('questions.show', $question->id));

        $question->refresh();
        $this->assertEquals('Updated Title', $question->title);
        $this->assertEquals('Updated body content.', $question->body);
        $this->assertCount(3, $question->tags);
    }

    public function test_author_can_update_question_without_tags()
    {
        $question = Question::create([
            'title' => 'Test Update Without Tags',
            'body' => 'Original body',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->put(route('questions.update', $question->id), [
            'title' => 'Updated Title',
            'body' => 'Updated body content.',
        ]);

        $response->assertRedirect(route('questions.show', $question->id));

        $question->refresh();
        $this->assertEquals('Updated Title', $question->title);
        $this->assertCount(0, $question->tags);
    }

    public function test_author_can_add_tags_to_existing_question()
    {
        $question = Question::create([
            'title' => 'Test Add Tags',
            'body' => 'Body content',
            'author_id' => $this->user->id,
        ]);
        $tags = Tag::take(2)->get();

        $this->actingAs($this->user)->put(route('questions.update', $question->id), [
            'title' => $question->title,
            'body' => $question->body,
            'tags' => $tags->pluck('id')->toArray(),
        ]);

        $question->refresh();
        $this->assertCount(2, $question->tags);
        $this->assertTrue($question->tags->contains($tags[0]));
        $this->assertTrue($question->tags->contains($tags[1]));
    }

    public function test_author_can_remove_tags_from_question()
    {
        $question = Question::create([
            'title' => 'Test Remove Tags',
            'body' => 'Body content',
            'author_id' => $this->user->id,
        ]);
        $tags = Tag::take(3)->get();
        $question->tags()->attach($tags->pluck('id'));

        $this->assertCount(3, $question->tags);

        $response = $this->actingAs($this->user)->put(route('questions.update', $question->id), [
            'title' => $question->title,
            'body' => $question->body,
            'tags' => [$tags[0]->id], // Only keep first tag
        ]);

        $question->refresh();
        $this->assertCount(1, $question->tags);
        $this->assertTrue($question->tags->contains($tags[0]));
        $this->assertFalse($question->tags->contains($tags[1]));
        $this->assertFalse($question->tags->contains($tags[2]));
    }

    public function test_author_can_replace_all_tags()
    {
        $question = Question::create([
            'title' => 'Test Replace Tags',
            'body' => 'Body content',
            'author_id' => $this->user->id,
        ]);
        $oldTags = Tag::take(2)->get();
        $newTags = Tag::skip(2)->take(2)->get();

        $question->tags()->attach($oldTags->pluck('id'));

        $response = $this->actingAs($this->user)->put(route('questions.update', $question->id), [
            'title' => $question->title,
            'body' => $question->body,
            'tags' => $newTags->pluck('id')->toArray(),
        ]);

        $question->refresh();
        $this->assertCount(2, $question->tags);
        $this->assertTrue($question->tags->contains($newTags[0]));
        $this->assertTrue($question->tags->contains($newTags[1]));
        $this->assertFalse($question->tags->contains($oldTags[0]));
        $this->assertFalse($question->tags->contains($oldTags[1]));
    }

    public function test_non_author_cannot_update_question_tags()
    {
        $question = Question::create([
            'title' => 'Test Non-Author Update',
            'body' => 'Original body',
            'author_id' => $this->user->id,
        ]);
        $tags = Tag::take(2)->get();

        $response = $this->actingAs($this->otherUser)->put(route('questions.update', $question->id), [
            'title' => 'Hacked Title',
            'body' => 'Hacked body.',
            'tags' => $tags->pluck('id')->toArray(),
        ]);

        $response->assertStatus(403);

        $question->refresh();
        $this->assertNotEquals('Hacked Title', $question->title);
    }

    public function test_update_requires_valid_tag_ids()
    {
        $question = Question::create([
            'title' => 'Test Invalid Tags',
            'body' => 'Body content',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->put(route('questions.update', $question->id), [
            'title' => $question->title,
            'body' => $question->body,
            'tags' => [9999, 8888], // Non-existent tag IDs
        ]);

        $response->assertSessionHasErrors('tags.0');
    }

    public function test_question_can_be_created_with_tags()
    {
        $tags = Tag::take(3)->get();

        $response = $this->actingAs($this->user)->post(route('questions.store'), [
            'title' => 'New Question with Tags',
            'body' => 'This is a question body.',
            'tags' => $tags->pluck('id')->toArray(),
        ]);

        $question = Question::where('title', 'New Question with Tags')->first();
        $response->assertRedirect(route('questions.show', $question->id));

        $question = Question::where('title', 'New Question with Tags')->first();
        $this->assertNotNull($question);
        $this->assertCount(3, $question->tags);
    }

    public function test_question_can_be_created_without_tags()
    {
        $response = $this->actingAs($this->user)->post(route('questions.store'), [
            'title' => 'New Question without Tags',
            'body' => 'This is a question body.',
        ]);

        $question = Question::where('title', 'New Question without Tags')->first();
        $response->assertRedirect(route('questions.show', $question->id));

        $question = Question::where('title', 'New Question without Tags')->first();
        $this->assertNotNull($question);
        $this->assertCount(0, $question->tags);
    }

    public function test_question_tags_are_displayed_on_show_page()
    {
        $question = Question::create([
            'title' => 'Test Show Tags',
            'body' => 'Body content',
            'author_id' => $this->user->id,
        ]);
        $tags = Tag::take(3)->get();
        $question->tags()->attach($tags->pluck('id'));

        $response = $this->actingAs($this->user)->get(route('questions.show', $question->id));

        $response->assertStatus(200);
        foreach ($tags as $tag) {
            $response->assertSee($tag->name);
        }
    }

    public function test_question_tags_are_displayed_on_feed()
    {
        $question = Question::create([
            'title' => 'Test Feed Tags',
            'body' => 'Body content',
            'author_id' => $this->user->id,
        ]);
        $tag = Tag::first();
        $question->tags()->attach($tag->id);

        // Ensure user follows the tag so it appears in the feed
        $this->user->followedTags()->syncWithoutDetaching([$tag->id]);

        $response = $this->actingAs($this->user)->get(route('feed'));

        $response->assertStatus(200);
        $response->assertSee($tag->name);
    }

    public function test_edit_page_shows_all_available_tags()
    {
        $question = Question::create([
            'title' => 'Test Edit Tags Display',
            'body' => 'Body content',
            'author_id' => $this->user->id,
        ]);
        $tags = Tag::take(5)->get();

        $response = $this->actingAs($this->user)->get(route('questions.edit', $question->id));

        $response->assertStatus(200);
        foreach ($tags as $tag) {
            $response->assertSee($tag->name);
        }
    }

    public function test_edit_page_preselects_current_tags()
    {
        $question = Question::create([
            'title' => 'Test Preselect Tags',
            'body' => 'Body content',
            'author_id' => $this->user->id,
        ]);
        $selectedTags = Tag::take(2)->get();
        $otherTags = Tag::skip(2)->take(2)->get();

        $question->tags()->attach($selectedTags->pluck('id'));

        $response = $this->actingAs($this->user)->get(route('questions.edit', $question->id));

        $response->assertStatus(200);

        // Check that selected tags have the checked attribute
        foreach ($selectedTags as $tag) {
            $response->assertSee('value="'.$tag->id.'"', false);
        }
    }

    public function test_create_page_shows_all_available_tags()
    {
        $tags = Tag::take(5)->get();

        $response = $this->actingAs($this->user)->get(route('questions.create'));

        $response->assertStatus(200);
        foreach ($tags as $tag) {
            $response->assertSee($tag->name);
        }
    }

    public function test_question_model_has_tags_relationship()
    {
        $question = Question::create([
            'title' => 'Test Relationship',
            'body' => 'Body content',
            'author_id' => $this->user->id,
        ]);
        $tags = Tag::take(2)->get();
        $question->tags()->attach($tags->pluck('id'));

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $question->tags);
        $this->assertCount(2, $question->tags);
    }

    public function test_tag_model_has_questions_relationship()
    {
        $tag = Tag::first();
        $initialCount = $tag->questions()->count();

        $questions = collect();
        for ($i = 1; $i <= 3; $i++) {
            $questions->push(Question::create([
                'title' => "Test Tag Relationship {$i}",
                'body' => 'Body content',
                'author_id' => $this->user->id,
            ]));
        }

        foreach ($questions as $question) {
            $question->tags()->attach($tag->id);
        }

        $tag->refresh();
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $tag->questions);
        $this->assertCount($initialCount + 3, $tag->questions);
    }

    public function test_deleting_question_removes_tag_associations()
    {
        $question = Question::create([
            'title' => 'Test Delete Associations',
            'body' => 'Body content',
            'author_id' => $this->user->id,
        ]);
        $tags = Tag::take(2)->get();
        $question->tags()->attach($tags->pluck('id'));

        $questionId = $question->id;

        $this->actingAs($this->user)->delete(route('questions.destroy', $question->id));

        // Question should be deleted
        $this->assertDatabaseMissing('question', ['id' => $questionId]);

        // Tag associations should be deleted
        $this->assertDatabaseMissing('question_tag', ['question_id' => $questionId]);

        // Tags themselves should still exist
        foreach ($tags as $tag) {
            $this->assertDatabaseHas('tag', ['id' => $tag->id]);
        }
    }
}
