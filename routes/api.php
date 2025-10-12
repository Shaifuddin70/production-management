<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\Api\WorkLogController;
use App\Http\Controllers\Api\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public authentication routes (no authentication required)
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Protected routes (authentication required)
Route::middleware('auth:sanctum')->group(function () {
    // Authentication routes
    Route::prefix('auth')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('logout-all', [AuthController::class, 'logoutAll']);
    });
    
    // Ticket management routes
    Route::apiResource('tickets', TicketController::class);
    Route::get('tickets/statistics', [TicketController::class, 'statistics']);
    
    // Work log management routes
    Route::apiResource('work-logs', WorkLogController::class);
    Route::post('work-logs/{workLog}/approve', [WorkLogController::class, 'approve']);
    Route::post('work-logs/{workLog}/reject', [WorkLogController::class, 'reject']);
    Route::get('work-logs/statistics', [WorkLogController::class, 'statistics']);
    
    // User management routes
    Route::apiResource('users', UserController::class);
    Route::get('users/{user}/statistics', [UserController::class, 'statistics']);
    Route::get('users/{user}/work-logs', [UserController::class, 'workLogs']);
    Route::get('users/{user}/tickets', [UserController::class, 'tickets']);
});
