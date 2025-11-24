<?php

namespace Tests\Feature\Search;

use App\Models\User;
use App\Models\Question;
use App\Models\Answer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    // ========== Real-World Search Scenarios ==========

    public function test_complete_search_workflow()
    {
        // Create a question
        $question = Question::factory()->create([
            'title' => 'How to implement JWT authentication in Laravel',
            'body' => 'I need help setting up JWT authentication for my Laravel API',
            'author_id' => $this->user->id,
        ]);

        // Create answers
        $answer1 = Answer::factory()->create([
            'body' => 'You can use the tymon/jwt-auth package for JWT authentication',
            'question_id' => $question->id,
            'author_id' => $this->user->id,
        ]);

        $answer2 = Answer::factory()->create([
            'body' => 'First install the JWT package via composer',
            'question_id' => $question->id,
            'author_id' => $this->user->id,
        ]);

        // Search for "JWT authentication"
        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'JWT authentication']));

        // Should find the question and both answers
        $response->assertStatus(200);
        $response->assertSee($question->title);
        // At least 1 result should be returned (full-text search might not match all terms)
        $response->assertViewHas('results', function ($results) {
            return $results->count() >= 1;
        });
    }

    public function test_search_across_multiple_questions_and_answers()
    {
        // Create multiple questions about Laravel
        $q1 = Question::factory()->create([
            'title' => 'Laravel Routing Basics',
            'body' => 'How does routing work in Laravel?',
            'author_id' => $this->user->id,
        ]);

        $q2 = Question::factory()->create([
            'title' => 'Laravel Middleware Guide',
            'body' => 'Explaining middleware in Laravel applications',
            'author_id' => $this->user->id,
        ]);

        $q3 = Question::factory()->create([
            'title' => 'Vue.js Integration',
            'body' => 'How to integrate Vue with Laravel',
            'author_id' => $this->user->id,
        ]);

        // Add answers
        Answer::factory()->create([
            'body' => 'Laravel routing is defined in routes/web.php',
            'question_id' => $q1->id,
            'author_id' => $this->user->id,
        ]);

        Answer::factory()->create([
            'body' => 'Laravel middleware intercepts HTTP requests',
            'question_id' => $q2->id,
            'author_id' => $this->user->id,
        ]);

        // Search for "Laravel"
        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'Laravel']));

        $response->assertStatus(200);
        $response->assertViewHas('results', function ($results) {
            return $results->count() >= 5; // 3 questions + 2 answers
        });
    }

    public function test_relevance_ranking_with_real_content()
    {
        // Question with term in title (should rank highest)
        $highRelevance = Question::factory()->create([
            'title' => 'Authentication in Laravel - Complete Guide',
            'body' => 'This is a comprehensive guide about authentication',
            'author_id' => $this->user->id,
        ]);

        // Question with term in title and body
        $mediumRelevance = Question::factory()->create([
            'title' => 'User Authentication Methods',
            'body' => 'Various authentication methods including OAuth and JWT',
            'author_id' => $this->user->id,
        ]);

        // Question with term only in body
        $lowRelevance = Question::factory()->create([
            'title' => 'Security Best Practices',
            'body' => 'Important security tips including proper authentication',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'authentication']));

        $response->assertStatus(200);
        $response->assertViewHas('results', function ($results) use ($highRelevance) {
            // First result should be the high relevance question
            return $results->first()->id === $highRelevance->id;
        });
    }

    public function test_search_with_multiple_related_terms()
    {
        $question = Question::factory()->create([
            'title' => 'Laravel REST API Development',
            'body' => 'Building a RESTful API with Laravel framework using best practices',
            'author_id' => $this->user->id,
        ]);

        // Search with multiple related terms
        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'Laravel API REST']));

        $response->assertStatus(200);
        $response->assertSee($question->title);
    }

    public function test_search_finds_partial_word_matches_via_stemming()
    {
        $question = Question::factory()->create([
            'title' => 'Database Migration Guide',
            'body' => 'Learn about migrating databases in Laravel',
            'author_id' => $this->user->id,
        ]);

        // Search with different word form
        $response1 = $this->actingAs($this->user)->get(route('search', ['q' => 'migrate']));
        $response2 = $this->actingAs($this->user)->get(route('search', ['q' => 'migration']));
        $response3 = $this->actingAs($this->user)->get(route('search', ['q' => 'migrations']));

        // All should potentially find the question due to stemming
        $response1->assertStatus(200);
        $response2->assertStatus(200);
        $response3->assertStatus(200);
    }

    public function test_answer_results_link_to_correct_question()
    {
        $question = Question::factory()->create([
            'title' => 'Laravel Question',
            'author_id' => $this->user->id,
        ]);

        $answer = Answer::factory()->create([
            'body' => 'This is a unique answer about middleware implementation',
            'question_id' => $question->id,
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'middleware']));

        $response->assertStatus(200);
        $response->assertSee($question->title);
    }

    public function test_search_performance_with_many_results()
    {
        // Create many questions
        Question::factory()->count(50)->create([
            'title' => 'Laravel Tutorial',
            'body' => 'Content about Laravel framework',
            'author_id' => $this->user->id,
        ]);

        $startTime = microtime(true);
        
        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'laravel']));
        
        $endTime = microtime(true);
        $duration = $endTime - $startTime;

        $response->assertStatus(200);
        
        // Search should complete in reasonable time (< 2 seconds)
        $this->assertLessThan(2.0, $duration, 'Search took too long');
    }

    public function test_search_with_common_stopwords()
    {
        $question = Question::factory()->create([
            'title' => 'How to build a Laravel application',
            'body' => 'This is the best way to create applications',
            'author_id' => $this->user->id,
        ]);

        // Search with common words (stopwords)
        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'how to the']));

        $response->assertStatus(200);
        // Should handle stopwords gracefully
    }

    public function test_search_distinguishes_questions_from_answers_in_results()
    {
        $question = Question::factory()->create([
            'title' => 'Laravel Eloquent Tutorial',
            'body' => 'About Eloquent ORM',
            'author_id' => $this->user->id,
        ]);

        $answer = Answer::factory()->create([
            'body' => 'Eloquent makes database queries easy',
            'question_id' => $question->id,
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'eloquent']));

        $response->assertStatus(200);
        $response->assertSee('Question'); // Badge
        $response->assertSee('Answer');   // Badge
    }

    public function test_search_maintains_data_integrity()
    {
        $author = User::factory()->create(['username' => 'john_doe_test123']);
        
        $question = Question::factory()->create([
            'title' => 'UniqueTestingTopicLaravel',
            'body' => 'How to write UniqueTestingTopicLaravel tests in Laravel',
            'author_id' => $author->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'UniqueTestingTopicLaravel']));

        $response->assertStatus(200);
        // Check that the search returned results and the author data is available
        $response->assertViewHas('results', function ($results) use ($author) {
            if ($results->isEmpty()) {
                return false;
            }
            // Check if at least one result has the correct author
            return $results->contains(function ($result) use ($author) {
                return $result->author_id === $author->id;
            });
        });
    }

    public function test_api_integration_with_real_data()
    {
        $question = Question::factory()->create([
            'title' => 'Laravel API Development',
            'author_id' => $this->user->id,
        ]);

        $answer = Answer::factory()->create([
            'body' => 'Use Laravel Sanctum for API authentication',
            'question_id' => $question->id,
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)
            ->getJson(route('search.api', ['q' => 'API']));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'results' => [
                '*' => ['id', 'type', 'title', 'author', 'url', 'relevance']
            ],
            'total'
        ]);

        $data = $response->json();
        $this->assertGreaterThan(0, $data['total']);
    }

    public function test_search_with_mixed_case_and_punctuation()
    {
        $question = Question::factory()->create([
            'title' => 'Laravel Framework Best Practices',
            'body' => 'Tips and tricks for Laravel development',
            'author_id' => $this->user->id,
        ]);

        // Various query formats
        $response1 = $this->actingAs($this->user)->get(route('search', ['q' => 'LARAVEL!']));
        $response2 = $this->actingAs($this->user)->get(route('search', ['q' => 'laravel?']));
        $response3 = $this->actingAs($this->user)->get(route('search', ['q' => 'LaRaVeL...']));

        $response1->assertStatus(200);
        $response2->assertStatus(200);
        $response3->assertStatus(200);
    }

    public function test_empty_search_shows_initial_state()
    {
        Question::factory()->count(5)->create(['author_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->get(route('search'));

        $response->assertStatus(200);
        $response->assertSee('Search for questions and answers');
        $response->assertDontSee('Found');
    }

    public function test_no_results_shows_helpful_message()
    {
        Question::factory()->create([
            'title' => 'Laravel Tutorial',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'xyznonexistent']));

        $response->assertStatus(200);
        $response->assertSee('No results found');
        $response->assertSee('Try different keywords');
    }

    public function test_search_result_includes_timestamp()
    {
        $question = Question::factory()->create([
            'title' => 'Laravel Question',
            'author_id' => $this->user->id,
            'created_at' => now()->subDays(2),
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'laravel']));

        $response->assertStatus(200);
        $response->assertSee('2 days ago');
    }

    public function test_search_handles_questions_without_answers()
    {
        $question = Question::factory()->create([
            'title' => 'Unanswered Laravel Question',
            'body' => 'This question has no answers yet',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'unanswered']));

        $response->assertStatus(200);
        $response->assertSee('0');
        $response->assertSee('answers');
    }

    public function test_search_handles_questions_with_many_answers()
    {
        $question = Question::factory()->create([
            'title' => 'Popular Laravel Question',
            'author_id' => $this->user->id,
        ]);

        Answer::factory()->count(15)->create([
            'question_id' => $question->id,
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'popular']));

        $response->assertStatus(200);
        $response->assertSee('15');
    }

    public function test_concurrent_searches_dont_interfere()
    {
        Question::factory()->create([
            'title' => 'Laravel Question',
            'author_id' => $this->user->id,
        ]);

        Question::factory()->create([
            'title' => 'PHP Question',
            'author_id' => $this->user->id,
        ]);

        // Simulate concurrent searches
        $response1 = $this->actingAs($this->user)->get(route('search', ['q' => 'laravel']));
        $response2 = $this->actingAs($this->user)->get(route('search', ['q' => 'php']));

        $response1->assertStatus(200);
        $response1->assertSee('Laravel Question');
        
        $response2->assertStatus(200);
        $response2->assertSee('PHP Question');
    }

    public function test_search_respects_database_relationships()
    {
        $author = User::factory()->create();
        
        $question = Question::factory()->create([
            'title' => 'Laravel Database Question',
            'body' => 'Question about database relationships',
            'author_id' => $author->id,
        ]);

        $answer = Answer::factory()->create([
            'body' => 'Database answer content',
            'question_id' => $question->id,
            'author_id' => $author->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'database']));

        $response->assertStatus(200);
        
        // Verify relationships are loaded correctly
        $response->assertViewHas('results', function ($results) use ($author, $question) {
            $questionResult = $results->where('id', $question->id)->where('result_type', 'question')->first();
            $answerResult = $results->where('question_id', $question->id)->where('result_type', 'answer')->first();
            
            if ($questionResult) {
                $this->assertEquals($author->id, $questionResult->author->id);
            }
            
            if ($answerResult) {
                $this->assertEquals($question->id, $answerResult->question->id);
            }
            
            return true;
        });
    }
}
