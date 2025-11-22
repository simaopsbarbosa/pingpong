<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TagSynonym extends Model
{
    // Disable default created_at and updated_at timestamps for this model.
    public $timestamps = false;

    // Explicitly set the table name with schema
    protected $table = 'thingy.tag_synonym';

    // Composite primary key
    protected $primaryKey = ['tag_id', 'name'];
    
    // Indicate that the primary key is not auto-incrementing
    public $incrementing = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'tag_id',
        'name',
    ];

    /**
     * Relationship: Synonym belongs to a Tag.
     */
    public function tag(): BelongsTo
    {
        return $this->belongsTo(Tag::class, 'tag_id');
    }
}
