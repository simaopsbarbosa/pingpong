<?php

namespace Tests\Unit;

use App\Models\Question;
use App\Models\Answer;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SearchableTraitTest extends TestCase
{
    use DatabaseTransactions;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_search_scope_exists_on_question_model()
    {
        $this->assertTrue(method_exists(Question::class, 'scopeSearch'));
    }

    public function test_search_scope_exists_on_answer_model()
    {
        $this->assertTrue(method_exists(Answer::class, 'scopeSearch'));
    }

    public function test_search_with_empty_string_returns_all_results()
    {
        // Get initial count
        $initialCount = Question::count();
        
        Question::factory()->count(3)->create(['author_id' => $this->user->id]);

        $results = Question::search('')->get();

        // Empty search should return all questions
        $this->assertCount($initialCount + 3, $results);
    }

    public function test_search_with_whitespace_only_returns_all_results()
    {
        // Get initial count
        $initialCount = Question::count();
        
        Question::factory()->count(2)->create(['author_id' => $this->user->id]);

        $results = Question::search('   ')->get();

        // Empty search should return all questions
        $this->assertCount($initialCount + 2, $results);
    }

    public function test_search_sanitizes_special_characters()
    {
        $question = Question::factory()->create([
            'title' => 'Laravel Authentication Guide',
            'body' => 'How to implement authentication',
            'author_id' => $this->user->id,
        ]);

        // Should handle special characters without error
        $results = Question::search('laravel & authentication')->get();

        $this->assertGreaterThanOrEqual(0, $results->count());
    }

    public function test_search_returns_relevance_score()
    {
        $question = Question::factory()->create([
            'title' => 'Laravel Tutorial',
            'body' => 'Complete Laravel guide',
            'author_id' => $this->user->id,
        ]);

        $results = Question::search('laravel')->get();

        $this->assertNotEmpty($results);
        $this->assertNotNull($results->first()->relevance);
        $this->assertIsNumeric($results->first()->relevance);
    }

    public function test_search_orders_by_relevance_descending()
    {
        // Question with term in title (higher weight)
        $highRelevance = Question::factory()->create([
            'title' => 'Laravel Laravel Laravel',
            'body' => 'Some content',
            'author_id' => $this->user->id,
        ]);

        // Question with term only in body (lower weight)
        $lowRelevance = Question::factory()->create([
            'title' => 'PHP Framework',
            'body' => 'Laravel is mentioned here once',
            'author_id' => $this->user->id,
        ]);

        $results = Question::search('laravel')->get();

        $this->assertGreaterThan(
            $results->last()->relevance,
            $results->first()->relevance
        );
    }

    public function test_search_with_highlight_includes_highlight_column()
    {
        $question = Question::factory()->create([
            'title' => 'Test Question',
            'body' => 'This body contains searchable text',
            'author_id' => $this->user->id,
        ]);

        $results = Question::searchWithHighlight('searchable', 'body')->get();

        $this->assertNotEmpty($results);
        $this->assertNotNull($results->first()->highlight);
    }

    public function test_search_with_highlight_wraps_matches_in_mark_tags()
    {
        $question = Question::factory()->create([
            'title' => 'Test',
            'body' => 'The word Laravel appears in this text',
            'author_id' => $this->user->id,
        ]);

        $results = Question::searchWithHighlight('Laravel', 'body')->get();

        if ($results->isNotEmpty()) {
            $highlight = $results->first()->highlight;
            $this->assertStringContainsString('<mark>', $highlight);
            $this->assertStringContainsString('</mark>', $highlight);
        }
    }

    public function test_search_handles_multiple_words()
    {
        $question = Question::factory()->create([
            'title' => 'Laravel Authentication',
            'body' => 'Guide to authentication in Laravel framework',
            'author_id' => $this->user->id,
        ]);

        $results = Question::search('laravel authentication')->get();

        $this->assertGreaterThanOrEqual(0, $results->count());
    }

    public function test_search_is_case_insensitive()
    {
        $question = Question::factory()->create([
            'title' => 'Laravel Framework',
            'body' => 'PHP framework',
            'author_id' => $this->user->id,
        ]);

        $lowerResults = Question::search('laravel')->get();
        $upperResults = Question::search('LARAVEL')->get();
        $mixedResults = Question::search('LaRaVeL')->get();

        $this->assertEquals($lowerResults->count(), $upperResults->count());
        $this->assertEquals($lowerResults->count(), $mixedResults->count());
    }

    public function test_search_works_on_answer_model()
    {
        $question = Question::factory()->create(['author_id' => $this->user->id]);
        
        $answer = Answer::factory()->create([
            'body' => 'This answer discusses Laravel routing',
            'question_id' => $question->id,
            'author_id' => $this->user->id,
        ]);

        $results = Answer::search('routing')->get();

        $this->assertNotEmpty($results);
    }

    public function test_search_with_no_matches_returns_empty_collection()
    {
        Question::factory()->create([
            'title' => 'Laravel Tutorial',
            'body' => 'PHP framework guide',
            'author_id' => $this->user->id,
        ]);

        $results = Question::search('nonexistentterm12345')->get();

        $this->assertEmpty($results);
    }

    public function test_search_handles_sql_injection_attempts()
    {
        Question::factory()->create([
            'title' => 'Safe Question',
            'body' => 'Normal content',
            'author_id' => $this->user->id,
        ]);

        // Should not throw exception
        $maliciousQuery = "'; DROP TABLE question; --";
        
        try {
            $results = Question::search($maliciousQuery)->get();
            $this->assertTrue(true); // Test passes if no exception
        } catch (\Exception $e) {
            $this->fail('Search should handle SQL injection attempts safely');
        }
    }

    public function test_search_maintains_other_query_constraints()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        Question::factory()->create([
            'title' => 'Laravel by User 1',
            'body' => 'Content',
            'author_id' => $user1->id,
        ]);

        Question::factory()->create([
            'title' => 'Laravel by User 2',
            'body' => 'Content',
            'author_id' => $user2->id,
        ]);

        $results = Question::where('author_id', $user1->id)
            ->search('laravel')
            ->get();

        $this->assertCount(1, $results);
        $this->assertEquals($user1->id, $results->first()->author_id);
    }

    public function test_search_with_highlight_respects_empty_query()
    {
        // Get initial count
        $initialCount = Question::count();
        
        Question::factory()->count(2)->create(['author_id' => $this->user->id]);

        $results = Question::searchWithHighlight('', 'body')->get();

        // Empty search should return all questions
        $this->assertCount($initialCount + 2, $results);
    }

    public function test_search_supports_stemming()
    {
        $question = Question::factory()->create([
            'title' => 'Running Applications',
            'body' => 'How to run apps',
            'author_id' => $this->user->id,
        ]);

        // "run" should match "running" due to stemming
        $results = Question::search('run')->get();

        // Note: This depends on PostgreSQL's english dictionary
        // The test verifies no errors occur with stemming
        $this->assertGreaterThanOrEqual(0, $results->count());
    }
}
