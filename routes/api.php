<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/posts', [PostController::class, 'index']);

    Route::post('/posts', [PostController::class, 'store'])
        ->middleware('role:author');

    Route::put('/posts/{id}', [PostController::class, 'update'])
        ->middleware('role:author');

    Route::post('/posts/{id}/approve', [PostController::class, 'approve'])
        ->middleware('role:manager,admin');

    Route::post('/posts/{id}/reject', [PostController::class, 'reject'])
        ->middleware('role:manager,admin');

    Route::delete('/posts/{id}', [PostController::class, 'destroy'])
        ->middleware('role:admin');
});
