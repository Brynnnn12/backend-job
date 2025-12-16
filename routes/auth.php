<?php

use Illuminate\Support\Facades\Route;

Route::post('/login', [App\Http\Controllers\Api\AuthController::class, 'login']);
Route::post('/register', [App\Http\Controllers\Api\AuthController::class, 'register']);
Route::middleware('auth:sanctum')->get('/me', [App\Http\Controllers\Api\AuthController::class, 'me']);
Route::middleware('auth:sanctum')->post('/logout', [App\Http\Controllers\Api\AuthController::class, 'logout']);
Route::middleware('auth:sanctum')->put('/profile', [App\Http\Controllers\Api\AuthController::class, 'updateProfile']);
Route::middleware('auth:sanctum')->post('/change-password', [App\Http\Controllers\Api\AuthController::class, 'changePassword']);
