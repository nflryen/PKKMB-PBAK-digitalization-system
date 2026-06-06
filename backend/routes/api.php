<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Pintu Gerbang Terbuka
Route::post('/login', [AuthController::class, 'login']);

// Pintu Gerbang Tertutup (Butuh Token)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', function (\Illuminate\Http\Request $request) {
        return $request->user();
    });
});