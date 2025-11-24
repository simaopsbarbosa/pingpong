<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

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

        // Sanitize the search term - replace special characters that could cause issues
        $sanitized = preg_replace('/[^\w\s]/', ' ', $searchTerm);
        $sanitized = trim(preg_replace('/\s+/', ' ', $sanitized));

        if (empty($sanitized)) {
            return $query;
        }

        // Use websearch_to_tsquery for Google-like search (supports quotes, OR, -, etc.)
        $table = $query->getModel()->getTable();

        return $query
            ->whereRaw("search_vector @@ websearch_to_tsquery('english', ?)", [$sanitized])
            ->selectRaw(
                "{$table}.*, ts_rank(search_vector, websearch_to_tsquery('english', ?)) as relevance",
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

        $sanitized = preg_replace('/[^\w\s]/', ' ', $searchTerm);
        $sanitized = trim(preg_replace('/\s+/', ' ', $sanitized));

        if (empty($sanitized)) {
            return $query;
        }

        $table = $query->getModel()->getTable();

        return $query
            ->whereRaw("search_vector @@ websearch_to_tsquery('english', ?)", [$sanitized])
            ->selectRaw(
                "{$table}.*, ts_rank(search_vector, websearch_to_tsquery('english', ?)) as relevance, " .
                "ts_headline('english', {$column}, websearch_to_tsquery('english', ?), " .
                "'StartSel=<mark>, StopSel=</mark>, MaxWords=50, MinWords=25') as highlight",
                [$sanitized, $sanitized]
            )
            ->orderByDesc('relevance');
    }
}
