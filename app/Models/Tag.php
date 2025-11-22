<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tag extends Model
{
    // Disable default created_at and updated_at timestamps for this model.
    public $timestamps = false;

    // Explicitly set the table name with schema
    protected $table = 'thingy.tag';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
    ];

    /**
     * Relationship: Tag has many synonyms.
     */
    public function synonyms(): HasMany
    {
        return $this->hasMany(TagSynonym::class, 'tag_id');
    }

    /**
     * Relationship: Tag belongs to many questions (via question_tag pivot).
     */
    public function questions(): BelongsToMany
    {
        return $this->belongsToMany(
            'App\Models\Question',
            'thingy.question_tag',
            'tag_id',
            'question_id'
        );
    }

    /**
     * Relationship: Tag belongs to many users who follow it.
     */
    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'thingy.tag_follow',
            'tag_id',
            'user_id'
        );
    }

    /**
     * Get the count of questions using this tag.
     */
    public function getQuestionsCountAttribute(): int
    {
        return $this->questions()->count();
    }

    /**
     * Get the count of followers for this tag.
     */
    public function getFollowersCountAttribute(): int
    {
        return $this->followers()->count();
    }

    /**
     * Get all synonym names as an array.
     */
    public function getSynonymNamesAttribute(): array
    {
        return $this->synonyms()->pluck('name')->toArray();
    }

    /**
     * Merge this tag into another tag.
     * All questions and followers are transferred to the target tag.
     * 
     * @param Tag $targetTag The tag to merge into
     * @return bool
     */
    public function mergeInto(Tag $targetTag): bool
    {
        if ($this->id === $targetTag->id) {
            return false;
        }

        // Refresh the model to ensure we have the latest data
        $this->refresh();

        // Save source tag name before any modifications
        $sourceTagName = $this->name;

        // Transfer all questions to the target tag
        $questions = $this->questions()->pluck('question_id')->toArray();
        foreach ($questions as $questionId) {
            // Attach to target tag if not already attached
            $targetTag->questions()->syncWithoutDetaching([$questionId]);
        }

        // Transfer all followers to the target tag
        $followers = $this->followers()->pluck('user_id')->toArray();
        foreach ($followers as $userId) {
            // Attach to target tag if not already following
            $targetTag->followers()->syncWithoutDetaching([$userId]);
        }

        // Convert this tag's name to a synonym of the target tag
        // Only create if this name doesn't already exist globally (unique constraint)
        if (!TagSynonym::where('name', $sourceTagName)->exists()) {
            TagSynonym::create([
                'tag_id' => $targetTag->id,
                'name' => $sourceTagName,
            ]);
        }

        // Transfer existing synonyms to the target tag
        $existingSynonyms = $this->synonyms()->get();
        foreach ($existingSynonyms as $synonym) {
            // Delete the old synonym first using query builder (composite key issue with delete())
            TagSynonym::where('tag_id', $synonym->tag_id)
                ->where('name', $synonym->name)
                ->delete();
                
            // Only create if this synonym name doesn't already exist for another tag
            if (!TagSynonym::where('name', $synonym->name)->exists()) {
                TagSynonym::create([
                    'tag_id' => $targetTag->id,
                    'name' => $synonym->name,
                ]);
            }
        }

        // Delete this tag (cascading deletes handle the rest)
        return $this->delete();
    }
}
