<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GitHubController;
use App\Http\Controllers\ReviewController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/auth/github', [GitHubController::class, 'redirect'])->name('github.login');
Route::get('/auth/github/callback', [GitHubController::class, 'callback']);

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [ReviewController::class, 'dashboard'])->name('dashboard');
    Route::post('/review/pr', [ReviewController::class, 'analyzePr'])->name('review.pr');
});
