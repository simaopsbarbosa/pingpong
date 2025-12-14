<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnswerVote extends Model
{
    protected $table = 'answer_vote';

    public $timestamps = false;

    public $incrementing = false;

    protected $primaryKey = ['user_id', 'answer_id'];

    protected $fillable = [
        'user_id',
        'answer_id',
        'is_positive',
    ];

    protected $casts = [
        'is_positive' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function answer()
    {
        return $this->belongsTo(Answer::class);
    }
}
