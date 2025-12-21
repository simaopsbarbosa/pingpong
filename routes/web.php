<?php

use App\Http\Controllers\Admin\AdminTagController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\AnswerController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\GithubController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\ModeratorController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\VoteController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', [QuestionController::class, 'home'])->name('home');

// Feed
Route::get('/me/feed', [QuestionController::class, 'index'])
    ->middleware('auth')
    ->name('feed');

// Static Pages

Route::get('/about', [PageController::class, 'about'])
    ->name('pages.about');

Route::get('/features', [PageController::class, 'features'])
    ->name('pages.features');

Route::get('/contact', [PageController::class, 'contact'])
    ->name('pages.contact');

Route::get('/faq', [PageController::class, 'faq'])
    ->name('pages.faq');

// Search
Route::get('/search', [SearchController::class, 'index'])
    ->name('search');

Route::get('/api/search', [SearchController::class, 'api'])
    ->name('search.api');

// Tags
Route::get('/tags', [FollowController::class, 'showTags'])
    ->name('tags.index');

Route::post('/tags/{id}/follow', [FollowController::class, 'toggleTagFollow'])
    ->middleware('auth')
    ->name('tags.follow');

// Follow
Route::post('/questions/{id}/follow', [FollowController::class, 'toggleQuestionFollow'])
    ->middleware('auth')
    ->name('questions.follow');

// Voting
Route::post('/questions/{id}/vote', [VoteController::class, 'voteQuestion'])
    ->middleware('auth')
    ->name('questions.vote');

Route::post('/answers/{id}/vote', [VoteController::class, 'voteAnswer'])
    ->middleware('auth')
    ->name('answers.vote');

// Questions
Route::get('/me/questions', [QuestionController::class, 'myQuestions'])
    ->middleware('auth')
    ->name('questions.mine');

Route::get('/questions/create', [QuestionController::class, 'create'])
    ->middleware('auth')
    ->name('questions.create');

Route::post('/questions', [QuestionController::class, 'store'])
    ->middleware('auth')
    ->name('questions.store');

Route::get('/questions/{id}/edit', [QuestionController::class, 'edit'])
    ->middleware('auth')
    ->name('questions.edit');

Route::put('/questions/{id}', [QuestionController::class, 'update'])
    ->middleware('auth')
    ->name('questions.update');

Route::get('/questions/random', [QuestionController::class, 'random'])
    ->name('questions.random');

Route::get('/questions/{id}', [QuestionController::class, 'show'])
    ->name('questions.show');

Route::get('/top', [QuestionController::class, 'top'])->name('top');

Route::get('/recent', [QuestionController::class, 'recent'])->name('recent');

Route::delete('/questions/{id}', [QuestionController::class, 'destroy'])
    ->middleware('auth')
    ->name('questions.destroy');

// Answers
Route::post('/questions/{id}/answers', [AnswerController::class, 'store'])
    ->middleware('auth')
    ->name('answers.store');


Route::get('/answers/{id}', [AnswerController::class, 'show'])
    ->name('answers.show');

Route::put('/answers/{id}', [AnswerController::class, 'update'])
    ->middleware('auth')
    ->name('answers.update');

Route::delete('/answers/{id}', [AnswerController::class, 'destroy'])
    ->middleware('auth')
    ->name('answers.destroy');

Route::post('/answers/{id}/accept', [AnswerController::class, 'acceptAnswer'])
    ->middleware('auth')
    ->name('answers.accept');

Route::post('/questions/{question}/comments', [CommentController::class, 'storeQuestionComment'])
    ->middleware('auth')
    ->name('comments.question.store');

Route::post('/answers/{answer}/comments', [CommentController::class, 'storeAnswerComment'])
    ->middleware('auth')
    ->name('comments.answer.store');

Route::get('/me/answers', [AnswerController::class, 'myAnswers'])
    ->middleware('auth')
    ->name('answers.mine');

// Comments

Route::put('/comments/{id}', [CommentController::class, 'update'])
    ->middleware('auth')
    ->name('comments.update');

Route::delete('/comments/{id}', [CommentController::class, 'destroy'])
    ->middleware('auth')
    ->name('comments.destroy');

// Notifications

Route::get('/notifications/{id}/read', [NotificationController::class, 'read'])
    ->middleware('auth')
    ->name('notifications.read');

Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
    ->name('notifications.markRead');

Route::post('/notifications/{id}/snooze', [NotificationController::class, 'snooze'])
    ->name('notifications.snooze');

// Reporting
Route::middleware('auth')->group(function () {
    Route::post('/questions/{question}/report', [ReportController::class, 'reportQuestion'])->name('questions.report');
    Route::post('/answers/{answer}/report', [ReportController::class, 'reportAnswer'])->name('answers.report');
    Route::post('/comments/{comment}/report', [ReportController::class, 'reportComment'])->name('comments.report');
});

// Profile
Route::get('/me/profile', [ProfileController::class, 'show'])
    ->middleware('auth')
    ->name('profile');

Route::get('/users/{id}', [ProfileController::class, 'show'])
    ->name('users.show');

Route::get('/users/{id}/badges', [ProfileController::class, 'showBadges'])
    ->name('users.badges');

Route::get('/users/{id}/reputation', [ProfileController::class, 'showReputation'])
    ->name('users.reputation');

Route::get('/me/profile/edit', [ProfileController::class, 'edit'])
    ->middleware('auth')
    ->name('profile.edit');

Route::put('/me/profile', [ProfileController::class, 'update'])
    ->middleware('auth')
    ->name('profile.update');

Route::delete('/me/profile', [ProfileController::class, 'destroy'])
    ->middleware('auth')
    ->name('profile.destroy');

// Authentication
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'authenticate');
});

Route::controller(LogoutController::class)->group(function () {
    Route::post('/logout', 'logout')->name('logout');
});

Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'showRegistrationForm')->name('register');
    Route::post('/register', 'register');
});

Route::controller(ForgotPasswordController::class)->group(function () {
    Route::get('/forgot-password', 'showLinkRequestForm')->name('password.request');
    Route::post('/forgot-password', 'sendResetLinkEmail')->name('password.email');
});

Route::controller(ResetPasswordController::class)->group(function () {
    Route::get('/reset-password/{token}', 'showResetForm')->name('password.reset');
    Route::post('/reset-password', 'reset')->name('password.update');
});

// OAuth

Route::controller(GoogleController::class)->group(function () {
    Route::get('auth/google', 'redirect')->name('google-auth');
    Route::get('auth/google/call-back', 'callbackGoogle')->name('google-call-back');
});

Route::controller(GithubController::class)->group(function () {
    Route::get('auth/github', 'redirect')->name('github-auth');
    Route::get('auth/github/call-back', 'callbackGithub')->name('github-call-back');
});

// Moderator Routes
Route::prefix('moderator')->name('moderator.')->middleware(['auth'])->group(function () {
    Route::get('/reports', [ModeratorController::class, 'index'])->name('reports.index');
    Route::put('/cases/{type}/{id}', [ModeratorController::class, 'updateCaseStatus'])->name('cases.update');

    Route::resource('users', ModeratorController::class);
    Route::put('users/{user}/warn', [ModeratorController::class, 'warnUser'])->name('users.warn');
    Route::put('users/{user}/suspend', [ModeratorController::class, 'suspendUser'])->name('users.suspend');
    Route::put('users/{user}/unsuspend', [ModeratorController::class, 'unsuspendUser'])->name('users.unsuspend');
});

// Admin Routes - Protected by EnsureUserIsAdmin middleware
Route::prefix('admin')->name('admin.')->middleware(['auth', EnsureUserIsAdmin::class])->group(function () {
    // Admin Dashboard
    Route::get('/', function () {
        return view('pages.admin.dashboard');
    })->name('dashboard');

    // User Management
    Route::resource('users', AdminUserController::class);
    Route::put('users/{user}/block', [AdminUserController::class, 'block'])->name('users.block');
    Route::put('users/{user}/unblock', [AdminUserController::class, 'unblock'])->name('users.unblock');

    // Tag Management
    Route::resource('tags', AdminTagController::class);
    Route::get('tags/{tag}/merge', [AdminTagController::class, 'showMergeForm'])->name('tags.merge.form');
    Route::post('tags/{tag}/merge', [AdminTagController::class, 'merge'])->name('tags.merge');
    Route::post('tags/{tag}/synonyms', [AdminTagController::class, 'addSynonym'])->name('tags.synonyms.add');
    Route::delete('tags/{tag}/synonyms', [AdminTagController::class, 'removeSynonym'])->name('tags.synonyms.remove');
});
