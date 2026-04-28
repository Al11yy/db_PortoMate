<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\CertificationController;
use App\Http\Controllers\UserController;

Route::post('/login', [AuthenticatedSessionController::class, 'store']);



Route::middleware(['auth:sanctum'])->group(function () {
    
    // Route untuk User Profile (Ini yang bikin error 404 tadi)
    Route::get('/profile', [UserController::class, 'show']);
    Route::put('/profile/update', [UserController::class, 'update']);
    
    // Route Portofolio & Sertifikasi
    Route::apiResource('portofolios', PortfolioController::class);
    Route::apiResource('sertifikasis', CertificationController::class);
});


Route::post('/register', [RegisteredUserController::class, 'store']);
    

