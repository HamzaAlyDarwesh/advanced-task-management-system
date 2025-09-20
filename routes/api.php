<?php

use App\Domains\Auth\Controllers\AuthController;
use App\Domains\TagManagement\Controllers\TagController;
use App\Domains\TaskManagement\Controllers\TaskController;
use App\Domains\TaskManagement\Controllers\TaskStatusController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
|
*/

// Authentication routes
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);
    Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:api');
    Route::post('refresh', [AuthController::class, 'refresh'])->middleware('auth:api');
});

Route::middleware('auth:api')->group(function () {
    Route::apiResource('tasks', TaskController::class)
        ->only(['index', 'store', 'show', 'update', 'destroy'])
        ->parameters(['tasks' => 'task']);

    // Additional Task Management Routes with Model Binding
    Route::prefix('tasks')->group(function () {
        Route::patch('{task}/toggle-status', [TaskStatusController::class, 'toggle'])
            ->name('tasks.toggle-status');
        Route::patch('{task}/restore', [TaskController::class, 'restore'])
            ->name('tasks.restore');
        Route::get('{task}/logs', [TaskController::class, 'logs'])
            ->name('tasks.logs');
    });

    // Tag Management Routes with Model Binding
    Route::apiResource('tags', TagController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->parameters(['tags' => 'tag']);

});
