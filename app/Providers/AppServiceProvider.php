<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Policies\UserPolicy;
use App\Models\Question;
use App\Policies\QuestionPolicy;

class AppServiceProvider extends ServiceProvider
{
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
    }
}
