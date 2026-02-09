<?php

use App\Http\Controllers\Api\AdController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('ads')->group(function () {
    Route::post('/', [AdController::class, 'store']);
    Route::get('/{ad}', [AdController::class, 'show']);
    Route::post('/{ad}/claim', [AdController::class, 'claim'])->middleware('auth:api');
    Route::post('/{ad}/track', [AdController::class, 'track']);
    Route::options('/{ad}/track', fn () => response()->noContent());
});

Route::get('/dashboard', [AdController::class, 'dashboard'])
    ->middleware('auth:api');

Route::get('/dashboard/data', [AdController::class, 'dashboardData'])
    ->middleware('auth:api');

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api');
    Route::post('/refresh', [AuthController::class, 'refresh'])->middleware('auth:api');
    Route::get('/me', [AuthController::class, 'me'])->middleware('auth:api');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->middleware('auth:api');
});