<?php

use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\TokenController;
use Illuminate\Support\Facades\Route;

Route::post('/tokens', [TokenController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {
    Route::delete('/tokens', [TokenController::class, 'destroy']);

    Route::middleware('ability:tasks:read')->group(function () {
        Route::get('/projects/{project}/tasks', [TaskController::class, 'index']);
        Route::get('/tasks/{task}', [TaskController::class, 'show']);
    });

    Route::post('/projects/{project}/tasks', [TaskController::class, 'store'])
        ->middleware('ability:tasks:write');
});
