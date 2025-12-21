<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Services\SearchService;
use Illuminate\Http\Request;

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
        $orderBy = $request->input('order_by', 'relevance');
        $tagIds = $request->input('tags', []);
        $contentType = $request->input('type', 'all');

        // Ensure tagIds is an array
        if (! is_array($tagIds)) {
            $tagIds = $tagIds ? explode(',', $tagIds) : [];
        }

        // Filter out empty values and convert to integers
        $tagIds = array_filter(array_map('intval', $tagIds));

        $searchData = $this->searchService->search($query, 50, $orderBy, $tagIds, $contentType);

        // Get all tags for the filter dropdown
        $allTags = Tag::orderBy('name')->get();

        return view('pages.search.index', [
            'query' => $query,
            'results' => $searchData['results'],
            'totalResults' => $searchData['totalResults'],
            'isExact' => $searchData['isExact'],
            'orderBy' => $orderBy,
            'selectedTags' => $tagIds,
            'allTags' => $allTags,
            'contentType' => $contentType,
        ]);
    }

    /**
     * API endpoint for search (for AJAX requests).
     */
    public function api(Request $request)
    {
        $query = $request->input('q', '');
        $orderBy = $request->input('order_by', 'relevance');
        $tagIds = $request->input('tags', []);
        $contentType = $request->input('type', 'all');

        // Ensure tagIds is an array
        if (! is_array($tagIds)) {
            $tagIds = $tagIds ? explode(',', $tagIds) : [];
        }

        // Filter out empty values and convert to integers
        $tagIds = array_filter(array_map('intval', $tagIds));

        $searchData = $this->searchService->search($query, 50, $orderBy, $tagIds, $contentType);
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
                    'relevance' => $item->relevance ?? 0,
                    'votes' => $item->vote_score ?? 0,
                ];
            } else {
                return [
                    'id' => $item->id,
                    'type' => 'answer',
                    'title' => 'Answer to: '.($item->question->title ?? 'Unknown'),
                    'author' => $item->author->display_name ?? $item->author->username,
                    'url' => route('questions.show', $item->question_id).'#answer-'.$item->id,
                    'relevance' => $item->relevance ?? 0,
                    'votes' => $item->vote_score ?? 0,
                ];
            }
        });

        return response()->json([
            'results' => $formatted->values(),
            'total' => $searchData['totalResults'],
        ]);
    }
}
