<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\User;
use App\Models\Notification;
use App\Events\BadgeAwarded;
use App\Events\NotificationSend;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BadgeService
{
    /**
     * Define badge conditions here.
     * Example: [ 'badge_name' => fn(User $user): bool => ... ]
     */
    protected array $badgeConditions;

    public function __construct()
    {
        $this->badgeConditions = [
            // Posted your first question
            'First Question' => function (User $user) {
                return $user->questions()->count() >= 1;
            },
            // Posted your first answer
            'First Answer' => function (User $user) {
                return $user->answers()->count() >= 1;
            },
            // Question received 10 upvotes
            'Good Question' => function (User $user) {
                // Any of the user's questions with 10+ upvotes
                return $user->questions()->whereHas('votes', function ($q) {
                    $q->where('is_positive', true);
                })
                ->get()
                ->filter(function ($question) {
                    // Count only upvotes
                    return $question->votes()->where('is_positive', true)->count() >= 10;
                })->isNotEmpty();
            },
            // Answer received 10 upvotes
            'Helpful Answer' => function (User $user) {
                // Any of the user's answers with 10+ upvotes
                return $user->answers()->whereHas('votes', function ($q) {
                    $q->where('is_positive', true);
                })
                ->get()
                ->filter(function ($answer) {
                    return $answer->votes()->where('is_positive', true)->count() >= 10;
                })->isNotEmpty();
            },
            // Left 10 comments
            'Commentator' => function (User $user) {
                // Comments on questions
                $questionComments = \App\Models\Comment::where('author_id', $user->id)
                    ->whereNotNull('question_id')->count();
                // Comments on answers
                $answerComments = \App\Models\Comment::where('author_id', $user->id)
                    ->whereNotNull('answer_id')->count();
                return ($questionComments + $answerComments) >= 10;
            },
        ];
    }

    /**
     * Check and award badges to the user if conditions are met.
     */
    public function checkAndAwardBadges(User $user): void
    {
        $badges = Badge::all();
        $ownedBadgeIds = $user->badges->pluck('id')->toArray();

        foreach ($badges as $badge) {
            if (in_array($badge->id, $ownedBadgeIds)) {
                continue; // Already has badge
            }
            $condition = $this->badgeConditions[$badge->name] ?? null;
            if ($condition && $condition($user)) {
                $user->badges()->attach($badge->id, ['awarded_at' => Carbon::now()]);
                // Create notification for new badge
                $content = 'Congratulations! You earned the "' . $badge->name . '" badge.';
                $link = route('users.show', $user->id) . '#badges';
                
                $notification=Notification::create([
                    'user_id' => $user->id,
                    'content' => $content,
                    'type' => 'Badge Awarded',
                    'link' => $link,
                    'is_read' => false,
                    'created_at' => now(),
                ]);
                // Broadcast event for real-time notification

                event(new NotificationSend($notification));
                event(new BadgeAwarded($user->id, $badge->name, $content));
            }
        }
    }
}
