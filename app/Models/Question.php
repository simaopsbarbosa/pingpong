<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Question extends Model
{
    use HasFactory;

    protected $table = 'question';

    const UPDATED_AT = 'edited_at';

    protected $fillable = [
        'title',
        'body',
        'author_id',
    ];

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
}
