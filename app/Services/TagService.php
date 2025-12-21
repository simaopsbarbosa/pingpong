<?php

namespace App\Services;

use App\Models\Tag;
use App\Models\TagSynonym;

class TagService
{
    /**
     * Create a new tag.
     */
    public function createTag(array $data): Tag
    {
        $tag = Tag::create([
            'name' => strtolower(trim($data['name'])),
        ]);

        if (! empty($data['synonyms'])) {
            $synonyms = array_filter(array_map('trim', explode(',', $data['synonyms'])));
            foreach ($synonyms as $synonym) {
                $tag->addSynonym($synonym);
            }
        }

        return $tag;
    }

    /**
     * Update an existing tag.
     */
    public function updateTag(Tag $tag, array $data): Tag
    {
        $tag->update([
            'name' => strtolower(trim($data['name'])),
        ]);

        return $tag;
    }

    /**
     * Delete a tag and clean up dependencies.
     */
    public function deleteTag(Tag $tag): void
    {
        // Remove all question associations using Eloquent
        $tag->questions()->detach();

        // Remove all tag follows using Eloquent
        $tag->followers()->detach();

        // Remove all synonyms using Eloquent
        $tag->synonyms()->delete();

        // Delete the tag
        $tag->delete();
    }

    /**
     * Merge a source tag into a target tag.
     */
    public function mergeTags(Tag $sourceTag, Tag $targetTag): void
    {
        $sourceTagId = $sourceTag->id;
        $sourceTagName = $sourceTag->name;

        // Get all questions with the source tag
        $questions = $sourceTag->questions()->get();

        foreach ($questions as $question) {
            // Check if the question already has the target tag
            if (! $question->tags()->where('tag_id', $targetTag->id)->exists()) {
                // Add the target tag
                $question->tags()->attach($targetTag->id);
            }
            // Remove the source tag
            $question->tags()->detach($sourceTagId);
        }

        // Move synonyms from source to target (avoid duplicates)
        $sourceSynonyms = $sourceTag->synonyms()->pluck('name');

        foreach ($sourceSynonyms as $synonymName) {
            // Check if synonym doesn't already exist for target
            $exists = $targetTag->synonyms()
                ->where('name', $synonymName)
                ->exists();

            if (! $exists) {
                // Update the synonym to point to target tag
                TagSynonym::where('tag_id', $sourceTagId)
                    ->where('name', $synonymName)
                    ->update(['tag_id' => $targetTag->id]);
            } else {
                // Delete duplicate synonym
                TagSynonym::where('tag_id', $sourceTagId)
                    ->where('name', $synonymName)
                    ->delete();
            }
        }

        // Add source tag name as synonym to target tag if it doesn't conflict
        if ($sourceTagName && $sourceTagName !== $targetTag->name) {
            try {
                $targetTag->addSynonym($sourceTagName);
            } catch (\Exception $e) {
                // Synonym already exists or conflicts, ignore
            }
        }

        // Delete the source tag
        $sourceTag->delete();
    }

    /**
     * Add a synonym to a tag.
     */
    public function addSynonym(Tag $tag, string $synonym): void
    {
        $tag->addSynonym($synonym);
    }

    /**
     * Remove a synonym from a tag.
     */
    public function removeSynonym(Tag $tag, string $synonym): bool
    {
        return $tag->removeSynonym($synonym);
    }
}
