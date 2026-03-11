<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// ── Public ────────────────────────────────────────────────────────────────────
Route::get('/', fn () => view('welcome'))->name('home');

// ── Auth ──────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login',   [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register',[RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ── Authenticated ─────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Project submission (all authenticated users)
    Route::get('/projects/create',  [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects',        [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}',[ProjectController::class, 'show'])->name('projects.show');

    // Admin-only routes
    Route::middleware('admin')->group(function () {
        Route::post('/projects/{project}/approve',  [ProjectController::class, 'approve'])->name('projects.approve');
        Route::post('/projects/{project}/reject',   [ProjectController::class, 'reject'])->name('projects.reject');
        Route::post('/projects/bulk-action',        [ProjectController::class, 'bulkAction'])->name('projects.bulk');
    });
});
