<?php

namespace Tests\Feature\Questions;

use App\Models\Question;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeedTest extends TestCase
{
    public function test_feed_is_empty_when_user_follows_nothing()
    {
        $user = User::factory()->create();
        $question = Question::factory()->create();

        // User follows nothing
        $this->assertEquals(0, $user->followedTags()->count());
        $this->assertEquals(0, $user->followedQuestions()->count());

        $response = $this->actingAs($user)->get(route('feed'));

        $response->assertStatus(200);
        $response->assertDontSee($question->title);
        $response->assertViewHas('questions', function ($questions) {
            return $questions->isEmpty();
        });
    }

    public function test_feed_shows_questions_with_followed_tags()
    {
        $user = User::factory()->create();
        $tag = Tag::factory()->create();
        $question = Question::factory()->create();
        $question->tags()->attach($tag);
        
        $otherQuestion = Question::factory()->create();

        $user->followedTags()->attach($tag);

        $response = $this->actingAs($user)->get(route('feed'));

        $response->assertStatus(200);
        $response->assertSee($question->title);
        $response->assertDontSee($otherQuestion->title);
    }
}
