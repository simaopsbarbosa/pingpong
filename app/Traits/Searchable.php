<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

trait Searchable
{
    /**
     * Scope a query to search using PostgreSQL full-text search.
     *
     * @param Builder $query
     * @param string $searchTerm
     * @return Builder
     */
    public function scopeSearch(Builder $query, string $searchTerm): Builder
    {
        if (empty(trim($searchTerm))) {
            return $query;
        }

        $sanitized = $this->sanitizeForTsQuery($searchTerm);

        if (empty($sanitized)) {
            return $query;
        }

        $table = $query->getModel()->getTable();

        return $query
            ->whereRaw("{$table}.search_vector @@ websearch_to_tsquery('english', ?)", [$sanitized])
            ->selectRaw(
                "{$table}.*, ts_rank({$table}.search_vector, websearch_to_tsquery('english', ?)) as relevance",
                [$sanitized]
            )
            ->orderByDesc('relevance');
    }

    /**
     * Scope a query to search and get highlighted results.
     *
     * @param Builder $query
     * @param string $searchTerm
     * @param string $column
     * @return Builder
     */
    public function scopeSearchWithHighlight(Builder $query, string $searchTerm, string $column = 'body'): Builder
    {
        if (empty(trim($searchTerm))) {
            return $query;
        }

        $sanitized = $this->sanitizeForTsQuery($searchTerm);

        if (empty($sanitized)) {
            return $query;
        }

        $table = $query->getModel()->getTable();

        return $query
            ->whereRaw("{$table}.search_vector @@ websearch_to_tsquery('english', ?)", [$sanitized])
            ->selectRaw(
                "{$table}.*, ts_rank({$table}.search_vector, websearch_to_tsquery('english', ?)) as relevance, " .
                "ts_headline('english', {$table}.{$column}, websearch_to_tsquery('english', ?), " .
                "'StartSel=<mark>, StopSel=</mark>, MaxWords=50, MinWords=25') as highlight",
                [$sanitized, $sanitized]
            )
            ->orderByDesc('relevance');
    }

    /**
     * Sanitize the search term for websearch_to_tsquery.
     *
     * @param string $term
     * @return string
     */
    protected function sanitizeForTsQuery(string $term): string
    {
        // Remove special characters that might break the query, but keep quotes for phrase search capability if needed (though websearch_to_tsquery handles them).
        // Actually, websearch_to_tsquery is robust. We just trim.
        return trim(preg_replace('/\s+/', ' ', $term));
    }
}
