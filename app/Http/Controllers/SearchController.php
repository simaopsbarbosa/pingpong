<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Answer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    /**
     * Display search results for questions and answers.
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $query = $request->input('q', '');
        $matchType = $request->input('match', 'full');
        
        // Return empty results if query is too short
        if (strlen(trim($query)) < 2) {
            return view('pages.search', [
                'query' => $query,
                'results' => collect([]),
                'totalResults' => 0
            ]);
        }

        //Exact Match Search Mode
        if ($matchType === 'exact') {
            // 1. Search Questions (Title OR Body)
            $questions = Question::where(function($q) use ($query) {
                    $q->where('title', 'ILIKE', "%{$query}%")
                      ->orWhere('body', 'ILIKE', "%{$query}%");
                })
                ->with('author')
                ->withCount('answers')
                ->limit(50)
                ->get()
                ->map(function ($question) {
                    $question->result_type = 'question';
                    return $question;
                });

            // 2. Search Answers (Body)
            $answers = Answer::where('body', 'ILIKE', "%{$query}%")
                ->with(['author', 'question'])
                ->limit(50)
                ->get()
                ->map(function ($answer) {
                    $answer->result_type = 'answer';
                    return $answer;
                });

            // 3. Merge and Sort by Date 
            $results = $questions->concat($answers)
                ->sortByDesc('created_at')
                ->values();

        //Full Text Seach Mode
        } else {

            // Search questions with highlighted excerpts
            $questions = Question::searchWithHighlight($query, 'body')
                ->with('author')
                ->withCount('answers')
                ->selectRaw('*, \'question\' as result_type')
                ->limit(50)
                ->get()
                ->map(function ($question) {
                    $question->result_type = 'question';
                    return $question;
                });

            // Search answers with highlighted excerpts
            $answers = Answer::searchWithHighlight($query, 'body')
                ->with(['author', 'question'])
                ->selectRaw('*, \'answer\' as result_type')
                ->limit(50)
                ->get()
                ->map(function ($answer) {
                    $answer->result_type = 'answer';
                    return $answer;
                });

            // Merge and sort by relevance
            $results = $questions->concat($answers)
                ->sortByDesc('relevance')
                ->values();
        }

        $totalResults = $results->count();

        return view('pages.search', [
            'query' => $query,
            'results' => $results,
            'totalResults' => $totalResults
        ]);
    }

    /**
     * API endpoint for search (for AJAX requests).
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function api(Request $request)
    {
        $query = $request->input('q', '');
        
        if (strlen(trim($query)) < 2) {
            return response()->json([
                'results' => [],
                'total' => 0
            ]);
        }

        // Quick search without highlights for faster AJAX responses
        $questions = Question::search($query)
            ->with('author')
            ->limit(5)
            ->get()
            ->map(function ($question) {
                return [
                    'id' => $question->id,
                    'type' => 'question',
                    'title' => $question->title,
                    'author' => $question->author->display_name ?? $question->author->username,
                    'url' => route('questions.show', $question->id),
                    'relevance' => $question->relevance ?? 0
                ];
            });

        $answers = Answer::search($query)
            ->with(['author', 'question'])
            ->limit(5)
            ->get()
            ->map(function ($answer) {
                return [
                    'id' => $answer->id,
                    'type' => 'answer',
                    'title' => 'Answer to: ' . $answer->question->title,
                    'author' => $answer->author->display_name ?? $answer->author->username,
                    'url' => route('questions.show', $answer->question_id) . '#answer-' . $answer->id,
                    'relevance' => $answer->relevance ?? 0
                ];
            });

        $results = $questions->concat($answers)
            ->sortByDesc('relevance')
            ->take(10)
            ->values();

        return response()->json([
            'results' => $results,
            'total' => $results->count()
        ]);
    }
}
