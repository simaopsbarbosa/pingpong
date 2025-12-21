<?php

namespace App\Providers;

use App\Models\Notification;
use App\Models\Question;
use App\Models\Report;
use App\Models\User;
use App\Policies\QuestionPolicy;
use App\Policies\ReportPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Report::class => ReportPolicy::class,
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register User Policy
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Question::class, QuestionPolicy::class);
        Gate::policy(\App\Models\Tag::class, \App\Policies\TagPolicy::class);
        Gate::policy(\App\Models\Answer::class, \App\Policies\AnswerPolicy::class);
        Gate::policy(Report::class, ReportPolicy::class);

        // Define gates for VotePolicy (not tied to a specific model)
        Gate::define('vote', [\App\Policies\VotePolicy::class, 'vote']);
        Gate::define('downvote', [\App\Policies\VotePolicy::class, 'downvote']);

        // Define gates for ModerationPolicy
        Gate::define('viewReports', [\App\Policies\ModerationPolicy::class, 'viewReports']);
        Gate::define('warnUser', [\App\Policies\ModerationPolicy::class, 'warnUser']);
        Gate::define('suspendUser', [\App\Policies\ModerationPolicy::class, 'suspendUser']);
        Gate::define('unsuspendUser', [\App\Policies\ModerationPolicy::class, 'unsuspendUser']);

        View::composer('layouts.app', function ($view) {
            if (Auth::check()) {

                $notifications = Notification::where('user_id', Auth::id())
                    ->where(function ($q) {
                        $q->whereNull('snoozed_until')
                            ->orWhere('snoozed_until', '<', now());
                    })
                    ->orderByRaw('COALESCE(snoozed_until, created_at) DESC')
                    ->limit(10)
                    ->get();

                $unreadCount = Notification::where('user_id', Auth::id())
                    ->where('is_read', false)
                    ->where(function ($q) {
                        $q->whereNull('snoozed_until')
                            ->orWhere('snoozed_until', '<', now());
                    })
                    ->count();

                $view->with('globalNotifications', $notifications)
                    ->with('unreadCount', $unreadCount);
            }
        });

        // Global check: Blocked users cannot publish content.
        Gate::before(function ($user, $ability) {
            if ($user->isBlocked()) {
                // List of abilities that constitute "publishing" or modifying content.
                // We allow 'view', 'viewAny', and custom viewing abilities.
                // We strictly block creation, updates, and deletion.
                $blockedAbilities = [
                    'create',
                    'store',
                    'update',
                    'delete',
                    'restore',
                    'forceDelete',
                    // Also block voting if it's handled via policy (VoteController currently doesn't use policy, handled separately)
                ];

                if (in_array($ability, $blockedAbilities)) {
                    return false;
                }
            }
        });
    }
}
