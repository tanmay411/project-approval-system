<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes();

Route::middleware('auth')->group(function () {

    Route::get('/',          [ProjectController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard', [ProjectController::class, 'dashboard'])->name('dashboard.index');

    Route::get('/projects',           [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create',    [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects',          [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

    Route::patch('/projects/{project}/approve', [AdminController::class, 'approveProject'])->name('projects.approve');
    Route::patch('/projects/{project}/reject',  [AdminController::class, 'rejectProject'])->name('projects.reject');

    Route::get('/admin/projects',              [AdminController::class, 'projectsIndex'])->name('admin.projects.index');
    Route::get('/admin/projects/{project}',    [AdminController::class, 'projectShow'])->name('admin.projects.show');
    Route::post('/admin/projects/bulk-action', [AdminController::class, 'bulkAction'])->name('admin.projects.bulk-action');
    Route::get('/admin/users',                 [AdminController::class, 'usersIndex'])->name('admin.users.index');
    Route::get('/admin/audit-logs',            [AdminController::class, 'auditLogs'])->name('admin.audit-logs');

    Route::get('/notifications/{id}/read', function ($id) {
        $n = auth()->user()->notifications()->findOrFail($id);
        $n->markAsRead();
        return redirect($n->data['url'] ?? '/dashboard');
    })->name('notifications.read');

    Route::get('/notifications/mark-all-read', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return back()->with('success', 'All notifications marked as read.');
    })->name('notifications.markAllRead');

    Route::get('/profile', fn() => view('profile.edit'))->name('profile.edit');
});
