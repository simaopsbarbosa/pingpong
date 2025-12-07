<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Answer;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class SearchController extends Controller
{
    /**
     * Display search results for questions and answers.
     */
    public function index(Request $request)
    {
        $query = $request->input('q', '');
        
        // Return empty results if query is too short
        if (strlen(trim($query)) < 2) {
            return view('pages.search', [
                'query' => $query,
                'results' => collect([]),
                'totalResults' => 0,
                'isExact' => false,
            ]);
        }

        $isExact = $this->isExactSearch($query);
        $cleanQuery = $this->cleanQuery($query);

        if ($isExact) {
            $results = $this->performExactSearch($cleanQuery);
        } else {
            $results = $this->performFullTextSearch($cleanQuery);
        }

        return view('pages.search', [
            'query' => $query,
            'results' => $results,
            'totalResults' => $results->count(),
            'isExact' => $isExact,
        ]);
    }

    /**
     * API endpoint for search (for AJAX requests).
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

        $isExact = $this->isExactSearch($query);
        $cleanQuery = $this->cleanQuery($query);

        if ($isExact) {
            $results = $this->performExactSearch($cleanQuery);
        } else {
            $results = $this->performFullTextSearch($cleanQuery);
        }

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
            'total' => $results->count()
        ]);
    }

    /**
     * Check if the query indicates an exact match search (surrounded by quotes).
     */
    private function isExactSearch(string $query): bool
    {
        return preg_match('/^".+"$/', trim($query));
    }

    /**
     * Remove quotes for processing.
     */
    private function cleanQuery(string $query): string
    {
        return trim($query, '" ');
    }

    /**
     * Perform Exact Match Search (ILIKE) across multiple attributes.
     */
    private function performExactSearch(string $term): Collection
    {
        // 1. Questions: Title, Body, Author, Tags
        $questions = Question::query()
            ->with(['author', 'tags'])
            ->withCount('answers')
            ->where(function ($q) use ($term) {
                $q->where('title', 'ILIKE', "%{$term}%")
                  ->orWhere('body', 'ILIKE', "%{$term}%")
                  ->orWhereHas('author', fn($q) => $q->where('username', 'ILIKE', "%{$term}%")->orWhere('display_name', 'ILIKE', "%{$term}%"))
                  ->orWhereHas('tags', fn($q) => $q->where('name', 'ILIKE', "%{$term}%"));
            })
            ->orderByDesc('created_at')
            ->limit(50)
            ->get()
            ->map(function ($q) use ($term) {
                $q->result_type = 'question';
                $q->highlight = $this->highlightText($q->body, $term);
                return $q;
            });

        // 2. Answers: Body, Author
        $answers = Answer::query()
            ->with(['author', 'question'])
            ->where(function ($q) use ($term) {
                $q->where('body', 'ILIKE', "%{$term}%")
                  ->orWhereHas('author', fn($q) => $q->where('username', 'ILIKE', "%{$term}%")->orWhere('display_name', 'ILIKE', "%{$term}%"));
            })
            ->orderByDesc('created_at')
            ->limit(50)
            ->get()
            ->map(function ($a) use ($term) {
                $a->result_type = 'answer';
                $a->highlight = $this->highlightText($a->body, $term);
                return $a;
            });

        return $questions->concat($answers)->sortByDesc('created_at')->values();
    }

    /**
     * Perform Full Text Search (Postgres) + Attribute matching.
     */
    private function performFullTextSearch(string $term): Collection
    {
        // 1. Questions: FTS on Vector OR Match on Author/Tags
        // Note: We can't easily mix FTS ranking with simple matches, so we fetch both and merge.
        
        // FTS matches
        $ftsQuestions = Question::searchWithHighlight($term, 'body')
            ->with(['author', 'tags'])
            ->withCount('answers')
            ->limit(50)
            ->get();

        // Attribute matches (Author/Tags) that might not be in FTS results
        // We exclude IDs we already found to avoid duplicates
        $existingIds = $ftsQuestions->pluck('id')->toArray();
        
        $attrQuestions = Question::query()
            ->with(['author', 'tags'])
            ->withCount('answers')
            ->whereNotIn('id', $existingIds)
            ->where(function ($q) use ($term) {
                $q->whereHas('author', fn($q) => $q->where('username', 'ILIKE', "%{$term}%")->orWhere('display_name', 'ILIKE', "%{$term}%"))
                  ->orWhereHas('tags', fn($q) => $q->where('name', 'ILIKE', "%{$term}%"));
            })
            ->orderByDesc('created_at')
            ->limit(20)
            ->get();

        // Merge Questions
        $questions = $ftsQuestions->concat($attrQuestions)->map(function ($q) use ($term) {
            $q->result_type = 'question';
            if (!$q->highlight) {
                // Fallback highlight for attribute matches
                $q->highlight = $this->highlightText($q->body, $term);
            }
            return $q;
        });

        // 2. Answers: FTS on Vector OR Match on Author
        $ftsAnswers = Answer::searchWithHighlight($term, 'body')
            ->with(['author', 'question'])
            ->limit(50)
            ->get();

        $existingAnswerIds = $ftsAnswers->pluck('id')->toArray();

        $attrAnswers = Answer::query()
            ->with(['author', 'question'])
            ->whereNotIn('id', $existingAnswerIds)
            ->whereHas('author', fn($q) => $q->where('username', 'ILIKE', "%{$term}%")->orWhere('display_name', 'ILIKE', "%{$term}%"))
            ->orderByDesc('created_at')
            ->limit(20)
            ->get();

        // Merge Answers
        $answers = $ftsAnswers->concat($attrAnswers)->map(function ($a) use ($term) {
            $a->result_type = 'answer';
            if (!$a->highlight) {
                $a->highlight = $this->highlightText($a->body, $term);
            }
            return $a;
        });

        // Combine and sort
        // Prioritize relevance (if exists), then date
        return $questions->concat($answers)->sort(function ($a, $b) {
            $relA = $a->relevance ?? 0;
            $relB = $b->relevance ?? 0;
            
            if (abs($relA - $relB) > 0.01) {
                return $relB <=> $relA;
            }
            
            return $b->created_at <=> $a->created_at;
        })->values();
    }

    /**
     * Simple PHP highlighter for Exact Match or fallback.
     */
    private function highlightText(string $text, string $term): string
    {
        $text = strip_tags($text); // Safety
        $term = preg_quote($term, '/');
        
        // Find first occurrence to create an excerpt
        $pos = stripos($text, $term);
        if ($pos !== false) {
            $start = max(0, $pos - 50);
            $length = strlen($term) + 100;
            $excerpt = '...' . substr($text, $start, $length) . '...';
        } else {
            $excerpt = Str::limit($text, 150);
        }

        // Highlight
        return preg_replace("/($term)/i", '<mark>$1</mark>', $excerpt);
    }
}
