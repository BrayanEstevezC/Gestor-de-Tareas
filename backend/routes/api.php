<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TaskController;

Route::get('/tasks/stats', [TaskController::class, 'stats']);

Route::apiResource('tasks', TaskController::class);

Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus']);