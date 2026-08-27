<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/tasks', [TaskController::class, 'index']);      // Get all tasks

Route::post('/tasks', [TaskController::class, 'store']);     // Add new task

Route::put('/tasks/{id}', [TaskController::class, 'update']); // Update task

Route::delete('/tasks/{id}', [TaskController::class, 'destroy']); // Delete task

Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle']);