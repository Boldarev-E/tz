<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ParserSettingController;
use App\Http\Controllers\ReviewController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Health check для Docker
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toIso8601String(),
        'database' => 'connected'
    ]);
});

// Публичные маршруты аутентификации
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1'); // 5 запросов в минуту

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');
});

// Защищенные маршруты (требуют аутентификации)
Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });

    // Parser Settings
    Route::get('/parser-settings', [ParserSettingController::class, 'show']);
    Route::put('/parser-settings', [ParserSettingController::class, 'update']);
    Route::get('/parser-settings/status', [ParserSettingController::class, 'status']);

    // Reviews
    Route::get('/reviews', [ReviewController::class, 'index']);
    Route::get('/reviews/stats', [ReviewController::class, 'stats']);
});
