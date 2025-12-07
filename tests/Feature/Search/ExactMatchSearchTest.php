<?php

namespace Tests\Feature\Search;

use App\Models\User;
use App\Models\Question;
use App\Models\Answer;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ExactMatchSearchTest extends TestCase
{
    use DatabaseTransactions;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_exact_search_finds_question_by_title_substring()
    {
        $question = Question::factory()->create([
            'title' => 'Understanding Docker Containers',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', [
            'q' => 'ocker Cont',
            'match' => 'exact' 
        ]));

        $response->assertStatus(200);
        $response->assertSee($question->title);
    }

    public function test_exact_search_finds_question_by_body_substring()
    {
        $question = Question::factory()->create([
            'title' => 'Random Title',
            'body' => 'The error code is SQLSTATE[23505] unique violation',
            'author_id' => $this->user->id,
        ]);

     
        $response = $this->actingAs($this->user)->get(route('search', [
            'q' => 'SQLSTATE[23505]',
            'match' => 'exact'
        ]));

        $response->assertStatus(200);
        $response->assertSee('Random Title');
    }

    public function test_exact_search_finds_parent_question_via_answer_content()
    {
        $question = Question::factory()->create([
            'title' => 'Parent Question Title',
            'author_id' => $this->user->id,
        ]);

        $answer = Answer::factory()->create([
            'question_id' => $question->id,
            'body' => 'You should run php artisan migrate:refresh',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', [
            'q' => 'migrate:refresh',
            'match' => 'exact'
        ]));

        $response->assertStatus(200);
        $response->assertSee('Parent Question Title');
    }

    public function test_exact_search_respects_word_order()
    {
        Question::factory()->create([
            'title' => 'Laravel Framework Guide',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', [
            'q' => 'Framework Laravel',
            'match' => 'exact'
        ]));

        $response->assertStatus(200);
        $response->assertSee('No results found');
    }

    public function test_exact_search_is_case_insensitive()
    {
        $question = Question::factory()->create([
            'title' => 'HELLO WORLD',
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', [
            'q' => 'hello',
            'match' => 'exact'
        ]));

        $response->assertStatus(200);
        $response->assertSee('HELLO WORLD');
    }

    public function test_exact_search_sorts_by_date_descending()
    {
       
        $oldQ = Question::factory()->create([
            'title' => 'Common Topic',
            'created_at' => now()->subDays(5),
            'author_id' => $this->user->id,
        ]);

        // New question
        $newQ = Question::factory()->create([
            'title' => 'Common Topic',
            'created_at' => now()->subDay(),
            'author_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('search', [
            'q' => 'Common Topic',
            'match' => 'exact'
        ]));

        $response->assertStatus(200);
        
        $results = $response->viewData('results');
        
        $this->assertEquals($newQ->id, $results->first()->id);
        $this->assertEquals($oldQ->id, $results->last()->id);
    }
}
