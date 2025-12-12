<?php

namespace App\Services;

use App\Models\Answer;
use App\Models\Question;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SearchService
{
    /**
     * Perform a search operation.
     */
    public function search(?string $query, int $limit = 50, ?string $orderBy = 'relevance', ?array $tagIds = null, ?string $contentType = 'all'): array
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
            $results = $this->performExactSearch($cleanQuery, $limit, $orderBy, $tagIds, $contentType);
        } else {
            $results = $this->performFullTextSearch($cleanQuery, $limit, $orderBy, $tagIds, $contentType);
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
    private function performExactSearch(string $term, int $limit, ?string $orderBy = 'date', ?array $tagIds = null, ?string $contentType = 'all'): Collection
    {
        // 1. Questions: Title, Body, Author, Tags
        $questions = collect([]);
        $answers = collect([]);

        if ($contentType === 'all' || $contentType === 'questions') {
            $questionsQuery = Question::query()
            ->with(['author', 'tags'])
            ->withCount('answers')
            ->where(function ($q) use ($term) {
                $q->where('title', 'ILIKE', "%{$term}%")
                    ->orWhere('body', 'ILIKE', "%{$term}%")
                    ->orWhereHas('author', fn ($q) => $q->where('username', 'ILIKE', "%{$term}%")->orWhere('display_name', 'ILIKE', "%{$term}%"))
                    ->orWhereHas('tags', fn ($q) => $q->where('name', 'ILIKE', "%{$term}%"));
            });

        // Apply tag filter if provided
        if ($tagIds && !empty($tagIds)) {
            $questionsQuery->whereHas('tags', function ($q) use ($tagIds) {
                $q->whereIn('tag.id', $tagIds);
            });
        }

        // Add vote score calculation for sorting
        $questionsQuery->selectRaw('question.*, 
            (SELECT COALESCE(SUM(CASE WHEN is_positive THEN 1 ELSE -1 END), 0) 
             FROM question_vote 
             WHERE question_vote.question_id = question.id) as vote_score');

        // Apply ordering (for exact search, default is by date)
        $questionsQuery = $this->applyOrdering($questionsQuery, $orderBy, 'question');

            $questions = $questionsQuery->limit($limit)
                ->get()
                ->map(function ($q) use ($term) {
                    $q->result_type = 'question';
                    $q->highlight = $this->highlightText($q->body, $term);

                    return $q;
                });
        }

        // 2. Answers: Body, Author
        if ($contentType === 'all' || $contentType === 'answers') {
            $answersQuery = Answer::query()
            ->with(['author', 'question'])
            ->where(function ($q) use ($term) {
                $q->where('body', 'ILIKE', "%{$term}%")
                    ->orWhereHas('author', fn ($q) => $q->where('username', 'ILIKE', "%{$term}%")->orWhere('display_name', 'ILIKE', "%{$term}%"));
            });

        // Apply tag filter for answers (through their questions)
        if ($tagIds && !empty($tagIds)) {
            $answersQuery->whereHas('question.tags', function ($q) use ($tagIds) {
                $q->whereIn('tag.id', $tagIds);
            });
        }

        // Add vote score calculation for answers
        $answersQuery->selectRaw('answer.*, 
            (SELECT COALESCE(SUM(CASE WHEN is_positive THEN 1 ELSE -1 END), 0) 
             FROM answer_vote 
             WHERE answer_vote.answer_id = answer.id) as vote_score');

        $answersQuery = $this->applyOrdering($answersQuery, $orderBy, 'answer');

            $answers = $answersQuery->limit($limit)
                ->get()
                ->map(function ($a) use ($term) {
                    $a->result_type = 'answer';
                    $a->highlight = $this->highlightText($a->body, $term);

                    return $a;
                });
        }

        // Combine and sort results
        return $this->combineAndSort($questions, $answers, $orderBy);
    }

    /**
     * Perform Full Text Search (Postgres) + Attribute matching.
     */
    private function performFullTextSearch(string $term, int $limit, ?string $orderBy = 'relevance', ?array $tagIds = null, ?string $contentType = 'all'): Collection
    {
        $questions = collect([]);
        $answers = collect([]);

        // 1. Questions: FTS on Vector OR Match on Author/Tags
        if ($contentType === 'all' || $contentType === 'questions') {
            $ftsQuestionsQuery = Question::searchWithHighlight($term, 'body')
            ->with(['author', 'tags'])
            ->withCount('answers');

        // Apply tag filter if provided
        if ($tagIds && !empty($tagIds)) {
            $ftsQuestionsQuery->whereHas('tags', function ($q) use ($tagIds) {
                $q->whereIn('tag.id', $tagIds);
            });
        }

        // Add vote score calculation (addSelect to avoid overriding existing columns)
        $ftsQuestionsQuery->addSelect([
            DB::raw('(SELECT COALESCE(SUM(CASE WHEN is_positive THEN 1 ELSE -1 END), 0) 
                       FROM question_vote 
                       WHERE question_vote.question_id = question.id) as vote_score')
        ]);

        $ftsQuestionsQuery = $this->applyOrdering($ftsQuestionsQuery, $orderBy, 'question');
        $ftsQuestions = $ftsQuestionsQuery->limit($limit)->get();

        $existingIds = $ftsQuestions->pluck('id')->toArray();

        $attrQuestionsQuery = Question::query()
            ->with(['author', 'tags'])
            ->withCount('answers')
            ->whereNotIn('id', $existingIds)
            ->where(function ($q) use ($term) {
                $q->whereHas('author', fn ($q) => $q->where('username', 'ILIKE', "%{$term}%")->orWhere('display_name', 'ILIKE', "%{$term}%"))
                    ->orWhereHas('tags', fn ($q) => $q->where('name', 'ILIKE', "%{$term}%"));
            });

        // Apply tag filter
        if ($tagIds && !empty($tagIds)) {
            $attrQuestionsQuery->whereHas('tags', function ($q) use ($tagIds) {
                $q->whereIn('tag.id', $tagIds);
            });
        }

        // Add vote score
        $attrQuestionsQuery->selectRaw('question.*, 
            (SELECT COALESCE(SUM(CASE WHEN is_positive THEN 1 ELSE -1 END), 0) 
             FROM question_vote 
             WHERE question_vote.question_id = question.id) as vote_score,
            0 as relevance');

        $attrQuestionsQuery = $this->applyOrdering($attrQuestionsQuery, $orderBy, 'question');

        $attrQuestions = $attrQuestionsQuery->limit(20)->get();

            $questions = $ftsQuestions->concat($attrQuestions)->map(function ($q) use ($term) {
                $q->result_type = 'question';
                if (! $q->highlight) {
                    $q->highlight = $this->highlightText($q->body, $term);
                }

                return $q;
            });
        }

        // 2. Answers: FTS on Vector OR Match on Author
        if ($contentType === 'all' || $contentType === 'answers') {
            $ftsAnswersQuery = Answer::searchWithHighlight($term, 'body')
            ->with(['author', 'question']);

        // Apply tag filter for answers
        if ($tagIds && !empty($tagIds)) {
            $ftsAnswersQuery->whereHas('question.tags', function ($q) use ($tagIds) {
                $q->whereIn('tag.id', $tagIds);
            });
        }

        // Add vote score for answers (addSelect to avoid overriding existing columns)
        $ftsAnswersQuery->addSelect([
            DB::raw('(SELECT COALESCE(SUM(CASE WHEN is_positive THEN 1 ELSE -1 END), 0) 
                       FROM answer_vote 
                       WHERE answer_vote.answer_id = answer.id) as vote_score')
        ]);

        $ftsAnswersQuery = $this->applyOrdering($ftsAnswersQuery, $orderBy, 'answer');
        $ftsAnswers = $ftsAnswersQuery->limit($limit)->get();

        $existingAnswerIds = $ftsAnswers->pluck('id')->toArray();

        $attrAnswersQuery = Answer::query()
            ->with(['author', 'question'])
            ->whereNotIn('id', $existingAnswerIds)
            ->whereHas('author', fn ($q) => $q->where('username', 'ILIKE', "%{$term}%")->orWhere('display_name', 'ILIKE', "%{$term}%"));

        // Apply tag filter for answers
        if ($tagIds && !empty($tagIds)) {
            $attrAnswersQuery->whereHas('question.tags', function ($q) use ($tagIds) {
                $q->whereIn('tag.id', $tagIds);
            });
        }

        // Add vote score
        $attrAnswersQuery->selectRaw('answer.*, 
            (SELECT COALESCE(SUM(CASE WHEN is_positive THEN 1 ELSE -1 END), 0) 
             FROM answer_vote 
             WHERE answer_vote.answer_id = answer.id) as vote_score,
            0 as relevance');

        $attrAnswersQuery = $this->applyOrdering($attrAnswersQuery, $orderBy, 'answer');

        $attrAnswers = $attrAnswersQuery->limit(20)->get();

            $answers = $ftsAnswers->concat($attrAnswers)->map(function ($a) use ($term) {
                $a->result_type = 'answer';
                if (! $a->highlight) {
                    $a->highlight = $this->highlightText($a->body, $term);
                }

                return $a;
            });
        }

        // Combine and sort results
        return $this->combineAndSort($questions, $answers, $orderBy);
    }

    /**
     * Simple PHP highlighter for Exact Match or fallback.
     */
    private function highlightText(string $text, string $term): string
    {
        if (empty($term)) {
            return Str::limit(strip_tags($text), 150);
        }

        $text = strip_tags($text);
        $escapedTerm = preg_quote($term, '/');

        $pos = stripos($text, $term);
        if ($pos !== false) {
            $start = max(0, $pos - 50);
            $length = strlen($term) + 100;
            $excerpt = '...'.substr($text, $start, $length).'...';
        } else {
            $excerpt = Str::limit($text, 150);
        }

        // Escape HTML entities first to prevent XSS
        $escapedExcerpt = e($excerpt);

        return preg_replace("/($escapedTerm)/i", '<mark>$1</mark>', $escapedExcerpt);
    }

    /**
     * Apply ordering to query based on the orderBy parameter.
     */
    private function applyOrdering($query, ?string $orderBy, string $table): mixed
    {
        switch ($orderBy) {
            case 'votes':
                return $query->orderByDesc('vote_score');
            case 'date':
                return $query->orderByDesc($table . '.created_at');
            case 'relevance':
            default:
                // Relevance ordering is handled differently for FTS vs non-FTS
                // For non-FTS queries, fall back to date
                if (method_exists($query, 'getQuery') && !str_contains($query->toSql(), 'ts_rank')) {
                    return $query->orderByDesc($table . '.created_at');
                }
                return $query->orderByDesc('relevance');
        }
    }

    /**
     * Combine questions and answers, then sort by the specified order.
     */
    private function combineAndSort(Collection $questions, Collection $answers, ?string $orderBy): Collection
    {
        $combined = $questions->concat($answers);

        switch ($orderBy) {
            case 'votes':
                return $combined->sortByDesc(function ($item) {
                    return $item->vote_score ?? 0;
                })->values();
            case 'date':
                return $combined->sortByDesc('created_at')->values();
            case 'relevance':
            default:
                return $combined->sort(function ($a, $b) {
                    $relA = $a->relevance ?? 0;
                    $relB = $b->relevance ?? 0;

                    if (abs($relA - $relB) > 0.01) {
                        return $relB <=> $relA;
                    }

                    return $b->created_at <=> $a->created_at;
                })->values();
        }
    }
}
