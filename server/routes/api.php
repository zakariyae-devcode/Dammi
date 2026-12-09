<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\authController;

// auth

Route::post("/register",[authController::class,'register']);
Route::post('/login', [authController::class, 'login'])->middleware('throttle:30,1');


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [authController::class, 'logout']);
});

