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
}
