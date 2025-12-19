<?php

namespace App\Models;

use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    use HasFactory, Searchable;

    protected $table = 'answer';

    const UPDATED_AT = 'edited_at';

    protected $fillable = [
        'body',
        'question_id',
        'author_id',
    ];

    /**
     * Append relevance and highlight when they're in the query result
     */
    public function getRelevanceAttribute()
    {
        return $this->attributes['relevance'] ?? null;
    }

    public function getHighlightAttribute()
    {
        return $this->attributes['highlight'] ?? null;
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Relationship: Answer has many votes.
     */
    public function votes()
    {
        return $this->hasMany(AnswerVote::class);
    }

    /**
     * Get the vote score (upvotes - downvotes).
     */
    public function getVoteScoreAttribute()
    {
        $upvotes = $this->votes()->where('is_positive', true)->count();
        $downvotes = $this->votes()->where('is_positive', false)->count();

        return $upvotes - $downvotes;
    }

    /**
     * Get the total number of votes.
     */
    public function getTotalVotesAttribute()
    {
        return $this->votes()->count();
    }

    /**
     * Check if a user has voted on this answer.
     */
    public function userVote($userId)
    {
        return $this->votes()->where('user_id', $userId)->first();
    }
}
