<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\ExternalApiController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::apiResource('projects', ProjectController::class);
Route::apiResource('tasks', TaskController::class);
Route::apiResource('tasks.comments', CommentController::class)->shallow();

Route::prefix('external/tasks')->group(function () {
    Route::get('/', [ExternalApiController::class, 'index']);
    Route::get('/{id}', [ExternalApiController::class, 'show']);
    Route::post('/', [ExternalApiController::class, 'store']);
});
