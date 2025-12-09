<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\User;
use App\Models\Tag;
use Tests\TestCase;

class VisitorAccessTest extends TestCase
{
    public function test_visitor_is_redirected_to_top_from_root()
    {
        $response = $this->get('/');
        $response->assertRedirect(route('top'));
    }

    public function test_visitor_can_view_feed()
    {
        $question = Question::factory()->create();
        
        $response = $this->get(route('feed'));
        
        $response->assertStatus(200);
        $response->assertSee($question->title);
    }

    public function test_visitor_can_view_top_questions()
    {
        $question = Question::factory()->create();
        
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
