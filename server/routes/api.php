<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BloodRequestController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:30,1');
Route::post('/forgot-password', [PasswordController::class, 'forgot'])->middleware('throttle:5,1');
Route::post('/reset-password', [PasswordController::class, 'reset'])->middleware('throttle:5,1');
Route::get('/hospitals', [HospitalController::class, 'index']);
Route::get('/hospitals/{id}', [HospitalController::class, 'show']);

Route::get('/blood-requests/open', [BloodRequestController::class, 'open']);

// Authenticated routes (auth:sanctum)
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::patch('/change-password', [PasswordController::class, 'change'])->middleware('throttle:5,1');

    Route::post('/profiles', [ProfileController::class, 'store']);
    Route::get('/profiles/{id}', [ProfileController::class, 'show']);
    Route::patch('/profiles/{id}', [ProfileController::class, 'update']);
    Route::delete('/profiles/{id}', [ProfileController::class, 'destroy']);

    Route::post('/blood', [BloodRequestController::class, 'store'])
        ->middleware('throttle:blood-requests');
    Route::post('/blood/{bloodRequest}/renew', [BloodRequestController::class, 'renew']);
    Route::get('/blood/mine', [BloodRequestController::class, 'show']);
    Route::delete('/blood/{id}', [BloodRequestController::class, 'destroy']);



});

// Admin routes
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {

    Route::post('/hospitals', [HospitalController::class, 'store']);
    Route::patch('/hospitals/{id}', [HospitalController::class, 'update']);
    Route::delete('/hospitals/{id}', [HospitalController::class, 'destroy']);

    Route::get('/blood', [BloodRequestController::class, 'index']);
    Route::patch('blood/{id}/status', [BloodRequestController::class, 'update']);

});
//SuperAdmin routes
Route::middleware(['auth:sanctum', 'superadmin'])->prefix('super-admin')->group(function () {

    Route::get('/users',[UserController::class,'index'])->middleware('throttle:60,1');
    Route::patch('/users/{id}',[UserController::class,"updateRole"]);
    Route::delete("/users/{id}",[UserController::class,'destroy']);
});