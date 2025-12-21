<?php

namespace App\Models;

use App\Http\Controllers\FileController;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
// Import Eloquent relationship classes.
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    // Disable default created_at and updated_at timestamps for this model.
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * Only these fields may be filled using methods like create() or update().
     * This protects against mass-assignment vulnerabilities.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'email',
        'password',
        'google_id',
        'github_id',
        'display_name',
        'bio',
        'avatar_url',
        'reputation',
        'role',
        'is_blocked',
        'is_suspended',
        'notification_preferences',
    ];

    /**
     * The attributes that should be hidden when serializing the model
     * (e.g., to arrays or JSON).
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to a specific type.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            // Ensures password is always hashed automatically when set.
            'password' => 'hashed',
            'notification_preferences' => 'array',
        ];
    }

    /**
     * Get the user's avatar URL.
     */
    public function getAvatarUrlAttribute(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        if (str_starts_with($value, 'http')) {
            return $value;
        }

        return asset('avatars/'.$value);
    }

    /**
     * Get the user's profile image using FileController.
     * Returns null if no avatar, allowing views to show initial letter.
     */
    public function getProfileImage(): ?string
    {
        $avatar = $this->getRawOriginal('avatar_url');

        if (! $avatar) {
            return null;
        }

        if (str_starts_with($avatar, 'http')) {
            return $avatar;
        }

        return asset('avatars/'.$avatar);
    }

    /**
     * Check if the user is an administrator.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'Admin';
    }

    /**
     * Check if the user is a moderator.
     */
    public function isModerator(): bool
    {
        return $this->role === 'Moderator';
    }

    /**
     * Check if the user is a regular member.
     */
    public function isMember(): bool
    {
        return $this->role === 'Member';
    }

    /**
     * Check if the user has a specific role.
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Check if the user has moderator or admin privileges.
     */
    public function canModerate(): bool
    {
        return in_array($this->role, ['Moderator', 'Admin']);
    }

    /**
     * Check if the user is blocked.
     */
    public function isBlocked(): bool
    {
        return (bool) $this->is_blocked;
    }

    /**
     * Check if the user is suspended.
     */
    public function isSuspended(): bool
    {
        $activeSuspension = \App\Models\Suspension::where('user_id', $this->id)
            ->whereRaw("created_at + (duration || ' days')::interval > NOW()")
            ->exists();

        return $activeSuspension;
    }

    /**
     * Relationship: User has many notifications.
     */
    public function notifications(): HasMany
    {
        return $this->hasMany('App\Models\Notification', 'user_id');
    }

    /**
     * Relationship: User has many questions.
     */
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class, 'author_id');
    }

    /**
     * Relationship: User has written many answers.
     */
    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class, 'author_id');
    }

    /**
     * Relationship: Tags that the user follows.
     */
    public function followedTags()
    {
        return $this->belongsToMany(Tag::class, 'tag_follow', 'user_id', 'tag_id');
    }

    /**
     * Relationship: Questions that the user follows.
     */
    public function followedQuestions()
    {
        return $this->belongsToMany(Question::class, 'question_follow', 'user_id', 'question_id');
    }

    /**
     * Relationship: Badges that the user has earned.
     */
    public function badges()
    {
        return $this->belongsToMany(Badge::class, 'user_badge', 'user_id', 'badge_id')
            ->withPivot('awarded_at')
            ->orderByPivot('awarded_at', 'desc');
    }

    /**
     * Helper to check if user wants a specific notification.
     *
     * @param  string  $type  The notification type (e.g., 'answer', 'mention')
     * @param  string  $channel  The channel (e.g., 'database', 'mail')
     * @return bool
     */
    public function wantsNotification($type, $channel)
    {
        $prefs = $this->notification_preferences;

        $defaults = [
            'answer' => ['database' => true, 'mail' => true],
            'comment' => ['database' => true, 'mail' => false],
            'accept' => ['database' => true, 'mail' => true],
            'follow' => ['database' => true, 'mail' => false],
            'vote' => ['database' => false, 'mail' => false],
        ];

        $defaultValue = $defaults[$type][$channel] ?? false;

        if ($prefs === null) {
            return $defaultValue;
        }

        if (isset($prefs[$type][$channel])) {
            return filter_var($prefs[$type][$channel], FILTER_VALIDATE_BOOLEAN);
        }

        return $defaultValue;
    }

    /**
     * Get recent questions followed by the user.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getRecentFollowedQuestions(int $limit = 5)
    {
        return $this->followedQuestions()
            ->with(['author', 'tags'])
            ->withCount('answers')
            ->latest('created_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Get followed tags with question counts.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getFollowedTagsWithStats()
    {
        return $this->followedTags()
            ->withCount('questions')
            ->orderBy('name')
            ->get();
    }

    /**
     * Toggle follow status for a question.
     *
     * @return bool True if now following, false if unfollowed
     */
    public function toggleFollowQuestion(int $questionId): bool
    {
        $changes = $this->followedQuestions()->toggle($questionId);

        return ! empty($changes['attached']);
    }

    /**
     * Toggle follow status for a tag.
     *
     * @return bool True if now following, false if unfollowed
     */
    public function toggleFollowTag(int $tagId): bool
    {
        $changes = $this->followedTags()->toggle($tagId);

        return ! empty($changes['attached']);
    }

    /**
     * Add reputation points to the user.
     *
     * @param  int  $points  Points to add (can be negative to subtract)
     */
    public function addReputation(int $points): void
    {
        $this->reputation = max(0, $this->reputation + $points);
        $this->save();
    }

    /**
     * Remove reputation points from the user.
     *
     * @param  int  $points  Points to remove
     */
    public function removeReputation(int $points): void
    {
        $this->reputation = max(0, $this->reputation - $points);
        $this->save();
    }
}
