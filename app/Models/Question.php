<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    use HasFactory;

    // Disable default created_at and updated_at timestamps for this model.
    public $timestamps = false;

    // Explicitly set the table name with schema
    protected $table = 'thingy.question';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'author_id',
        'accepted_answer_id',
        'title',
        'body',
        'created_at',
        'edited_at',
    ];

    /**
     * The attributes that should be cast to native types.
     */
    protected $casts = [
        'created_at' => 'datetime',
        'edited_at' => 'datetime',
    ];

    /**
     * Relationship: Question belongs to an author (User).
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Relationship: Question belongs to many tags (via question_tag pivot).
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(
            Tag::class,
            'thingy.question_tag',
            'question_id',
            'tag_id'
        );
    }

    /**
     * Relationship: Question has many answers.
     */
    public function answers(): HasMany
    {
        return $this->hasMany('App\Models\Answer', 'question_id');
    }

    /**
     * Relationship: Question has many comments.
     */
    public function comments(): HasMany
    {
        return $this->hasMany('App\Models\Comment', 'question_id');
    }

    /**
     * Relationship: Question belongs to many users who follow it.
     */
    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'thingy.question_follow',
            'question_id',
            'user_id'
        );
    }

    /**
     * Relationship: Question has many attachments.
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }
}
