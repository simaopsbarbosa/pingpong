<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Middleware\EnsureUserIsAdmin;

// Home
Route::redirect('/', '/login');

// Feed (dummy for now)
Route::get('/me/feed', function () {
    return view('pages.feed');
})->middleware('auth')->name('feed');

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

// Admin Routes - Protected by EnsureUserIsAdmin middleware
Route::prefix('admin')->name('admin.')->middleware(['auth', EnsureUserIsAdmin::class])->group(function () {
    // Admin Dashboard
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
    // User Management
    Route::resource('users', AdminUserController::class);
    
    // Tag Management
    Route::resource('tags', \App\Http\Controllers\Admin\AdminTagController::class);
    
    // Tag Merge Routes
    Route::get('tags/{tag}/merge', [\App\Http\Controllers\Admin\AdminTagController::class, 'showMergeForm'])
        ->name('tags.merge.form');
    Route::post('tags/{tag}/merge', [\App\Http\Controllers\Admin\AdminTagController::class, 'merge'])
        ->name('tags.merge');
    
    // Tag Synonym Routes
    Route::post('tags/{tag}/synonyms', [\App\Http\Controllers\Admin\AdminTagController::class, 'addSynonym'])
        ->name('tags.synonyms.add');
    Route::delete('tags/{tag}/synonyms/{synonymName}', [\App\Http\Controllers\Admin\AdminTagController::class, 'removeSynonym'])
        ->name('tags.synonyms.remove');
});
