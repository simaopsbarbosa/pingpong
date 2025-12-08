<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SearchService;

class SearchController extends Controller
{
    protected $searchService;

    public function __construct(SearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    /**
     * Display search results for questions and answers.
     */
    public function index(Request $request)
    {
        $query = $request->input('q', '');
        
        $searchData = $this->searchService->search($query);

        return view('pages.search', [
            'query' => $query,
            'results' => $searchData['results'],
            'totalResults' => $searchData['totalResults'],
            'isExact' => $searchData['isExact'],
        ]);
    }

    /**
     * API endpoint for search (for AJAX requests).
     */
    public function api(Request $request)
    {
        $query = $request->input('q', '');
        
        $searchData = $this->searchService->search($query);
        $results = $searchData['results'];

        // Format for API
        $formatted = $results->take(10)->map(function ($item) {
            if ($item->result_type === 'question') {
                return [
                    'id' => $item->id,
                    'type' => 'question',
                    'title' => $item->title,
                    'author' => $item->author->display_name ?? $item->author->username,
                    'url' => route('questions.show', $item->id),
                    'relevance' => $item->relevance ?? 0
                ];
            } else {
                return [
                    'id' => $item->id,
                    'type' => 'answer',
                    'title' => 'Answer to: ' . ($item->question->title ?? 'Unknown'),
                    'author' => $item->author->display_name ?? $item->author->username,
                    'url' => route('questions.show', $item->question_id) . '#answer-' . $item->id,
                    'relevance' => $item->relevance ?? 0
                ];
            }
        });

        return response()->json([
            'results' => $formatted->values(),
            'total' => $searchData['totalResults']
        ]);
    }
}
