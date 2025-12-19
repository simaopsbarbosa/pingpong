<?php

namespace App\Models;

use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory, Searchable;

    protected $table = 'question';

    const UPDATED_AT = 'edited_at';

    protected $fillable = [
        'title',
        'body',
        'author_id',
        'accepted_answer_id',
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

    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    /**
     * Relationship: The accepted answer for this question.
     */
    public function acceptedAnswer()
    {
        return $this->belongsTo(Answer::class, 'accepted_answer_id');
    }

    /**
     * Relationship: Question belongs to many Tags.
     */
    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'question_tag');
    }

    /**
     * Relationship: Users following this question.
     */
    public function followers()
    {
        return $this->belongsToMany(User::class, 'question_follow', 'question_id', 'user_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Relationship: Question has many votes.
     */
    public function votes()
    {
        return $this->hasMany(QuestionVote::class);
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
     * Check if a user has voted on this question.
     */
    public function userVote($userId)
    {
        return $this->votes()->where('user_id', $userId)->first();
    }
}
