<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    protected $table = 'attachment';

    public $timestamps = false;

    protected $fillable = [
        'question_id',
        'file_path',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
