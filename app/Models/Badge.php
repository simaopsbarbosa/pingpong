<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Badge extends Model
{
    use HasFactory;

    // Specify the table name
    protected $table = 'badge';

    // Disable timestamps since the badge table doesn't have them
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Relationship: Badge belongs to many users.
     * Uses user_badge pivot table with awarded_at timestamp.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_badge', 'badge_id', 'user_id')
            ->withPivot('awarded_at')
            ->orderByPivot('awarded_at', 'desc');
    }
}
