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
}
