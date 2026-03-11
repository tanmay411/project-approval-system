<?php

use App\Http\Controllers\Api\ProjectController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {

    // Current user info
    Route::get('/user', fn (Request $request) => $request->user());

    // Projects
    Route::get('/projects',                       [ProjectController::class, 'index']);
    Route::post('/projects',                      [ProjectController::class, 'store']);
    Route::patch('/projects/{project}/approve',   [ProjectController::class, 'approve']);
});
