<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AIController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\ApiDocTestController;
use App\Http\Controllers\Api\PasswordResetController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/test', [ApiDocTestController::class, 'index']);



Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
});

Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink']);
Route::post('/reset-password', [PasswordResetController::class, 'reset']);

// Verification link hit from email (can be unauthenticated)
Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])
    ->name('verification.verify');

// Resend verification requires user to be logged in
Route::middleware('auth:sanctum')->post('/email/resend', [AuthController::class, 'resendVerification'])
    ->name('verification.resend');

Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::post('/generate', [AIController::class, 'generate']);
});
