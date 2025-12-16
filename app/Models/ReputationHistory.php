<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReputationHistory extends Model
{
    protected $table = 'reputation_history';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'change_amount',
        'reputation_after',
        'reason',
        'question_id',
        'answer_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    /**
     * Get the user that owns this reputation history entry.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the question related to this reputation change (if any).
     */
    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    /**
     * Get the answer related to this reputation change (if any).
     */
    public function answer()
    {
        return $this->belongsTo(Answer::class);
    }
}
