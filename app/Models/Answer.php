<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    use HasFactory;

    protected $table = 'answer';

    const UPDATED_AT = 'edited_at';

    protected $fillable = [
        'body',
        'question_id',
        'author_id',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}