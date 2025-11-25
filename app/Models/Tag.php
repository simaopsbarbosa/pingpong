<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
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
}
