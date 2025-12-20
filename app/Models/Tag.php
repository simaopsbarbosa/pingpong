<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

    protected $table = 'tag';

    public $timestamps = false;

    protected $fillable = [
        'name',
    ];

    /**
     * Relationship: Tag belongs to many Questions.
     */
    public function questions()
    {
        return $this->belongsToMany(Question::class, 'question_tag');
    }

    /**
     * Relationship: Users following this tag.
     */
    public function followers()
    {
        return $this->belongsToMany(User::class, 'tag_follow', 'tag_id', 'user_id');
    }

    /**
     * Relationship: Tag has many synonyms.
     */
    public function synonyms()
    {
        return $this->hasMany(TagSynonym::class);
    }

    /**
     * Get all synonyms for this tag.
     *
     * @return \Illuminate\Support\Collection
     */
    public function getSynonyms()
    {
        return $this->synonyms()->pluck('name');
    }

    /**
     * Add a synonym to this tag.
     *
     * @param  string  $synonym  The synonym name to add
     *
     * @throws \Exception If synonym already exists as a tag or synonym
     */
    public function addSynonym(string $synonym): void
    {
        $synonym = strtolower(trim($synonym));

        // Check if synonym is the same as the tag name
        if ($synonym === $this->name) {
            throw new \Exception('Cannot add the tag name as a synonym.');
        }

        // Check if synonym already exists as a tag
        if (Tag::where('name', $synonym)->exists()) {
            throw new \Exception("Cannot add synonym '{$synonym}' because it exists as a tag.");
        }

        // Check if synonym already exists for this or another tag
        $existingSynonym = TagSynonym::where('name', $synonym)->first();

        if ($existingSynonym) {
            if ($existingSynonym->tag_id === $this->id) {
                throw new \Exception("Synonym '{$synonym}' already exists for this tag.");
            } else {
                $otherTag = Tag::find($existingSynonym->tag_id);
                throw new \Exception("Synonym '{$synonym}' already exists for tag '{$otherTag->name}'.");
            }
        }

        // Create the synonym using Eloquent
        $this->synonyms()->create(['name' => $synonym]);
    }

    /**
     * Remove a synonym from this tag.
     *
     * @param  string  $synonym  The synonym name to remove
     * @return bool True if removed, false if not found
     */
    public function removeSynonym(string $synonym): bool
    {
        $synonym = strtolower(trim($synonym));

        $deleted = $this->synonyms()
            ->where('name', $synonym)
            ->delete();

        return $deleted > 0;
    }

    /**
     * Get all synonyms as a comma-separated string.
     */
    public function getSynonymsString(): string
    {
        return $this->getSynonyms()->implode(', ');
    }

    /**
     * Get the count of synonyms for this tag.
     */
    public function getSynonymsCount(): int
    {
        return $this->synonyms()->count();
    }
}
