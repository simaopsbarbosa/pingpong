<?php

namespace Tests\Feature\Search;

use App\Models\Answer;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SearchControllerTest extends TestCase
{
    use DatabaseTransactions;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        // Create a user for authentication
        $this->user = User::factory()->create();
    }

    // ========== Authentication Tests ==========

    public function test_guest_can_access_search_page()
    {
        $response = $this->get(route('search'));

        $response->assertStatus(200);
    }

    public function test_guest_can_access_search_api()
    {
        $response = $this->get(route('search.api', ['q' => 'test']));

        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_access_search_page()
    {
        $response = $this->actingAs($this->user)->get(route('search'));

        $response->assertStatus(200);
        $response->assertViewIs('pages.search.index');
    }

    public function test_authenticated_user_can_access_search_api()
    {
        // Use a unique term that won't match any seeded data
        $response = $this->actingAs($this->user)->get(route('search.api', ['q' => 'xyznonexistent12345']));

        $response->assertStatus(200);
        $response->assertJson(['results' => [], 'total' => 0]);
    }

    // ========== Query Validation Tests ==========

    public function test_search_with_empty_query_returns_empty_results()
    {
        Question::factory()->count(3)->create(['author_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => '']));

        $response->assertStatus(200);
        $response->assertViewHas('totalResults', 0);
        $response->assertViewHas('results');
    }

    public function test_search_with_single_character_returns_empty_results()
    {
        Question::factory()->create([
            'title' => 'Laravel Question',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'a']));

        $response->assertStatus(200);
        $response->assertViewHas('totalResults', 0);
    }

    public function test_search_with_valid_query_returns_results()
    {
        Question::factory()->create([
            'title' => 'Laravel Authentication Guide',
            'body' => 'How to implement authentication',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'laravel']));

        $response->assertStatus(200);
        $response->assertViewHas('query', 'laravel');
    }

    // ========== Search Results Tests ==========

    public function test_search_finds_questions_by_title()
    {
        $question = Question::factory()->create([
            'title' => 'Laravel Authentication Tutorial',
            'body' => 'Some content',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'authentication']));

        $response->assertStatus(200);
        $response->assertSee($question->title);
    }

    public function test_search_finds_questions_by_body()
    {
        $question = Question::factory()->create([
            'title' => 'Test Question',
            'body' => 'This body contains unique searchable content',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'searchable']));

        $response->assertStatus(200);
        $response->assertSee($question->title);
    }

    public function test_search_finds_answers()
    {
        $question = Question::factory()->create(['author_id' => $this->user->id]);

        $answer = Answer::factory()->create([
            'body' => 'This answer discusses routing in Laravel',
            'question_id' => $question->id,
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'routing']));

        $response->assertStatus(200);
        $response->assertSee($question->title); // Answer result should show parent question
    }

    public function test_search_combines_questions_and_answers()
    {
        $question = Question::factory()->create([
            'title' => 'Laravel Question',
            'body' => 'About Laravel',
            'author_id' => $this->user->id,
        ]);

        $answer = Answer::factory()->create([
            'body' => 'Laravel answer content',
            'question_id' => $question->id,
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'laravel']));

        $response->assertStatus(200);
        $response->assertViewHas('results', function ($results) {
            return $results->count() >= 2; // At least question and answer
        });
    }

    public function test_search_orders_results_by_relevance()
    {
        // High relevance: term in title multiple times
        $highRelevance = Question::factory()->create([
            'title' => 'Laravel Laravel Laravel Framework',
            'body' => 'Content',
            'author_id' => $this->user->id,
        ]);

        // Low relevance: term in body once
        $lowRelevance = Question::factory()->create([
            'title' => 'PHP Tutorial',
            'body' => 'Mentions Laravel once',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'laravel']));

        $response->assertStatus(200);
        $response->assertViewHas('results', function ($results) use ($highRelevance) {
            return $results->isNotEmpty() &&
                   $results->first()->id === $highRelevance->id;
        });
    }

    public function test_search_includes_author_relationship()
    {
        $question = Question::factory()->create([
            'title' => 'Laravel Question',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'laravel']));

        $response->assertStatus(200);
        $response->assertSee($this->user->display_name ?? $this->user->username);
    }

    public function test_search_includes_answers_count_for_questions()
    {
        $question = Question::factory()->create([
            'title' => 'Laravel Question',
            'author_id' => $this->user->id,
        ]);

        Answer::factory()->count(3)->create([
            'question_id' => $question->id,
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'laravel']));

        $response->assertStatus(200);
        $response->assertSee('3');
        $response->assertSee('answers');
    }

    public function test_search_shows_no_results_message_when_no_matches()
    {
        Question::factory()->create([
            'title' => 'Laravel Question',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'nonexistentterm12345']));

        $response->assertStatus(200);
        $response->assertSee('No results found');
    }

    public function test_search_displays_result_count()
    {
        Question::factory()->count(3)->create([
            'title' => 'Laravel Tutorial',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'laravel']));

        $response->assertStatus(200);
        $response->assertSee('Found');
        $response->assertSee('results');
    }

    // ========== API Endpoint Tests ==========

    public function test_api_returns_json_response()
    {
        $response = $this->actingAs($this->user)->get(route('search.api', ['q' => 'test']));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/json');
    }

    public function test_api_returns_correct_json_structure()
    {
        $question = Question::factory()->create([
            'title' => 'Laravel API Question',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search.api', ['q' => 'laravel']));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'results' => [
                '*' => ['id', 'type', 'title', 'author', 'url', 'relevance'],
            ],
            'total',
        ]);
    }

    public function test_api_limits_results_to_10()
    {
        Question::factory()->count(15)->create([
            'title' => 'Laravel Question',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search.api', ['q' => 'laravel']));

        $response->assertStatus(200);

        $data = $response->json();
        $this->assertLessThanOrEqual(10, count($data['results']));
    }

    public function test_api_differentiates_question_and_answer_types()
    {
        // Use unique terms to avoid seeded data interference
        $question = Question::factory()->create([
            'title' => 'UniqueApiTypeTest Question',
            'body' => 'UniqueApiTypeTest content',
            'author_id' => $this->user->id,
        ]);

        $answer = Answer::factory()->create([
            'body' => 'UniqueApiTypeTest answer',
            'question_id' => $question->id,
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search.api', ['q' => 'UniqueApiTypeTest']));

        $response->assertStatus(200);

        $data = $response->json();
        $types = array_column($data['results'], 'type');

        $this->assertContains('question', $types);
        $this->assertContains('answer', $types);
    }

    public function test_api_includes_proper_urls_for_results()
    {
        $question = Question::factory()->create([
            'title' => 'Laravel Question',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search.api', ['q' => 'laravel']));

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'url' => route('questions.show', $question->id),
        ]);
    }

    public function test_api_answer_url_includes_anchor()
    {
        $question = Question::factory()->create(['author_id' => $this->user->id]);
        $answer = Answer::factory()->create([
            'body' => 'Laravel answer content',
            'question_id' => $question->id,
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search.api', ['q' => 'laravel']));

        $response->assertStatus(200);

        $data = $response->json();
        $answerResults = array_filter($data['results'], fn ($r) => $r['type'] === 'answer');

        if (! empty($answerResults)) {
            $answerResult = reset($answerResults);
            $this->assertStringContainsString('#answer-', $answerResult['url']);
        }
    }

    public function test_api_with_short_query_returns_empty_results()
    {
        Question::factory()->create([
            'title' => 'Laravel Question',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search.api', ['q' => 'a']));

        $response->assertStatus(200);
        $response->assertJson(['results' => [], 'total' => 0]);
    }

    // ========== Edge Cases ==========

    public function test_search_handles_special_characters()
    {
        $question = Question::factory()->create([
            'title' => 'Laravel & PHP Tutorial',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'laravel & php']));

        $response->assertStatus(200);
        // Should not throw error
    }

    public function test_search_handles_unicode_characters()
    {
        $question = Question::factory()->create([
            'title' => 'Laravel Tutorial für Anfänger',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'tutorial']));

        $response->assertStatus(200);
    }

    public function test_search_handles_very_long_query()
    {
        $longQuery = str_repeat('laravel ', 100);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => $longQuery]));

        $response->assertStatus(200);
        // Should not throw error
    }

    public function test_search_with_null_query_parameter()
    {
        $response = $this->actingAs($this->user)->get(route('search'));

        $response->assertStatus(200);
        $response->assertViewHas('query', '');
    }

    public function test_search_shows_initial_state_without_query()
    {
        $response = $this->actingAs($this->user)->get(route('search'));

        $response->assertStatus(200);
        $response->assertSee('Search for questions and answers');
    }

    // ========== View Data Tests ==========

    public function test_search_page_has_required_view_data()
    {
        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'test']));

        $response->assertStatus(200);
        $response->assertViewHas(['query', 'results', 'totalResults']);
    }

    public function test_search_results_include_result_type()
    {
        $question = Question::factory()->create([
            'title' => 'Laravel Question',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'laravel']));

        $response->assertStatus(200);
        $response->assertViewHas('results', function ($results) {
            return $results->isNotEmpty() &&
                   isset($results->first()->result_type);
        });
    }

    public function test_search_highlights_matching_text()
    {
        $question = Question::factory()->create([
            'title' => 'Test',
            'body' => 'This contains the word Laravel in the body',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', ['q' => 'laravel']));

        $response->assertStatus(200);
        $response->assertViewHas('results', function ($results) {
            return $results->isNotEmpty() &&
                   isset($results->first()->highlight);
        });
    }
}
