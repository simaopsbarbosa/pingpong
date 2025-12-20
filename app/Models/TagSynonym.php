<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TagSynonym extends Model
{
    protected $table = 'tag_synonym';

    public $timestamps = false;

    protected $fillable = [
        'tag_id',
        'name',
    ];

    /**
     * Relationship: TagSynonym belongs to a Tag.
     */
    public function tag()
    {
        return $this->belongsTo(Tag::class);
    }
}
