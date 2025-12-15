<?php

namespace App\Providers;

use App\Models\Question;
use App\Models\Report;
use App\Models\User;
<<<<<<< HEAD
use App\Models\Notification;
=======
>>>>>>> 840d1ec7cdf15d3d0c60d8b16a828a541abfebe1
use App\Policies\AnswerPolicy;
use App\Policies\QuestionPolicy;
use App\Policies\ReportPolicy;
use App\Policies\TagPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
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
<<<<<<< HEAD

        View::composer('layouts.app', function ($view) {
        if (Auth::check()) {
    
            $notifications = Notification::where('user_id', Auth::id())
                ->where(function($q) {
                    $q->whereNull('snoozed_until')
                    ->orWhere('snoozed_until', '<', now());
                })
                ->orderByRaw('COALESCE(snoozed_until, created_at) DESC')
                ->limit(10)
                ->get();

            $unreadCount = Notification::where('user_id', Auth::id())
                ->where('is_read', false)
                ->where(function($q) {
                    $q->whereNull('snoozed_until')
                    ->orWhere('snoozed_until', '<', now());
                })
                ->count();

            $view->with('globalNotifications', $notifications)
                 ->with('unreadCount', $unreadCount);
        }
    });
=======
>>>>>>> 840d1ec7cdf15d3d0c60d8b16a828a541abfebe1
    }
}
