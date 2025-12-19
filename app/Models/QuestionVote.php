<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuestionVote extends Model
{
    protected $table = 'question_vote';

    public $timestamps = false;

    public $incrementing = false;

    protected $primaryKey = ['user_id', 'question_id'];

    protected $fillable = [
        'user_id',
        'question_id',
        'is_positive',
    ];

    protected $casts = [
        'is_positive' => 'boolean',
    ];

    /**
     * Relationship: Vote belongs to a User.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relationship: Vote belongs to a Question.
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'question_id');
    }
}
