<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\AssistantController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : redirect('/login');
});

Route::prefix('api')->group(function () {
    Route::get('/packages', [PackageController::class, 'index']);
    Route::get('/recommendations', [PackageController::class, 'recommend']);

    Route::post('/chat', [ChatController::class, 'send']);
    Route::post('/assistant', [AssistantController::class, 'handle']);
});

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    Route::get('/dashboard/packages', [PackageController::class, 'manage']);
    Route::get('/dashboard/packages/create', [PackageController::class, 'create']);
    Route::post('/dashboard/packages', [PackageController::class, 'store']);
    Route::get('/dashboard/packages/{package}/edit', [PackageController::class, 'edit']);
    Route::put('/dashboard/packages/{package}', [PackageController::class, 'update']);
    Route::delete('/dashboard/packages/{package}', [PackageController::class, 'destroy']);
});
