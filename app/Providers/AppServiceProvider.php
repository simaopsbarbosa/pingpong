<?php

namespace App\Providers;

use App\Models\Question;
use App\Models\Report;
use App\Models\User;
use App\Policies\AnswerPolicy;
use App\Policies\QuestionPolicy;
use App\Policies\ReportPolicy;
use App\Policies\TagPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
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
    }
}
