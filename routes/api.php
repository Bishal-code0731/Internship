<?php

use App\Http\Controllers\Api\MedicationController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


// Public routes
Route::get('/medications', [MedicationController::class, 'index']);
Route::get('/medications/{id}', [MedicationController::class, 'show']);

// Authentication
Route::post('/register', [Api\AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (require auth)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/medications', [MedicationController::class, 'store']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});