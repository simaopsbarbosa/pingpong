<?php

namespace App\Services;

use App\Models\Question;
use App\Models\Answer;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class SearchService
{
    /**
     * Perform a search operation.
     *
     * @param string $query
     * @param int $limit
     * @return array
     */
    public function search(?string $query, int $limit = 50): array
    {
        if (is_null($query) || strlen(trim($query)) < 2) {
            return [
                'results' => collect([]),
                'totalResults' => 0,
                'isExact' => false,
            ];
        }

        $isExact = $this->isExactSearch($query);
        $cleanQuery = $this->cleanQuery($query);

        if ($isExact) {
            $results = $this->performExactSearch($cleanQuery, $limit);
        } else {
            $results = $this->performFullTextSearch($cleanQuery, $limit);
        }

        return [
            'results' => $results,
            'totalResults' => $results->count(),
            'isExact' => $isExact,
        ];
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
    private function performExactSearch(string $term, int $limit): Collection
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
            ->limit($limit)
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
            ->limit($limit)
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
    private function performFullTextSearch(string $term, int $limit): Collection
    {
        // 1. Questions: FTS on Vector OR Match on Author/Tags
        $ftsQuestions = Question::searchWithHighlight($term, 'body')
            ->with(['author', 'tags'])
            ->withCount('answers')
            ->limit($limit)
            ->get();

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

        $questions = $ftsQuestions->concat($attrQuestions)->map(function ($q) use ($term) {
            $q->result_type = 'question';
            if (!$q->highlight) {
                $q->highlight = $this->highlightText($q->body, $term);
            }
            return $q;
        });

        // 2. Answers: FTS on Vector OR Match on Author
        $ftsAnswers = Answer::searchWithHighlight($term, 'body')
            ->with(['author', 'question'])
            ->limit($limit)
            ->get();

        $existingAnswerIds = $ftsAnswers->pluck('id')->toArray();

        $attrAnswers = Answer::query()
            ->with(['author', 'question'])
            ->whereNotIn('id', $existingAnswerIds)
            ->whereHas('author', fn($q) => $q->where('username', 'ILIKE', "%{$term}%")->orWhere('display_name', 'ILIKE', "%{$term}%"))
            ->orderByDesc('created_at')
            ->limit(20)
            ->get();

        $answers = $ftsAnswers->concat($attrAnswers)->map(function ($a) use ($term) {
            $a->result_type = 'answer';
            if (!$a->highlight) {
                $a->highlight = $this->highlightText($a->body, $term);
            }
            return $a;
        });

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
        $text = strip_tags($text); 
        $term = preg_quote($term, '/');
        
        $pos = stripos($text, $term);
        if ($pos !== false) {
            $start = max(0, $pos - 50);
            $length = strlen($term) + 100;
            $excerpt = '...' . substr($text, $start, $length) . '...';
        } else {
            $excerpt = Str::limit($text, 150);
        }

        return preg_replace("/($term)/i", '<mark>$1</mark>', $excerpt);
    }
}
