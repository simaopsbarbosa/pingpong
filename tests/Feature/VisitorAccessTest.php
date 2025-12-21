<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class VisitorAccessTest extends TestCase
{
    use DatabaseTransactions;

    public function test_visitor_can_view_home_page()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Discover the most interesting questions and join the discussion.');
    }

    public function test_visitor_cannot_view_feed()
    {
        $question = Question::factory()->create();

        $response = $this->get(route('feed'));

        $response->assertRedirect(route('login'));
    }

    public function test_visitor_can_view_top_questions()
    {
        // Create a question with high votes to ensure it appears on the first page
        $question = Question::factory()->create([
            'title' => 'UniqueVisitorTestQuestion'.uniqid(),
        ]);

        // Add votes to ensure it appears at the top
        for ($i = 0; $i < 15; $i++) {
            \App\Models\QuestionVote::create([
                'user_id' => User::factory()->create()->id,
                'question_id' => $question->id,
                'is_positive' => true,
            ]);
        }

        $response = $this->get(route('top'));

        $response->assertStatus(200);
        $response->assertSee($question->title);
    }

    public function test_visitor_can_view_tags()
    {
        $tag = Tag::factory()->create();

        $response = $this->get(route('tags.index'));

        $response->assertStatus(200);
        $response->assertSee($tag->name);
    }

    public function test_visitor_can_search()
    {
        $question = Question::factory()->create(['title' => 'UniqueSearchTerm']);

        $response = $this->get(route('search', ['q' => 'UniqueSearchTerm']));

        $response->assertStatus(200);
        $response->assertSee('UniqueSearchTerm');
    }

    public function test_visitor_can_view_question_details()
    {
        $question = Question::factory()->create();

        $response = $this->get(route('questions.show', $question->id));

        $response->assertStatus(200);
        $response->assertSee($question->title);
    }

    public function test_visitor_can_view_user_profile()
    {
        $user = User::factory()->create();

        $response = $this->get(route('users.show', $user->id));

        $response->assertStatus(200);
        $response->assertSee($user->display_name);
    }

    public function test_visitor_cannot_create_question()
    {
        $response = $this->get(route('questions.create'));
        $response->assertRedirect(route('login'));

        $response = $this->post(route('questions.store'), [
            'title' => 'New Question',
            'body' => 'Body',
        ]);
        $response->assertRedirect(route('login'));
    }

    public function test_visitor_cannot_follow_question()
    {
        $question = Question::factory()->create();

        $response = $this->post(route('questions.follow', $question->id));

        $response->assertRedirect(route('login'));
    }
}
