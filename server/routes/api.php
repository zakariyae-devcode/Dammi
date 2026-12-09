<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controller\AuthController;

// auth

Route::post("/register",[AuthController::class,'register']);
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:30,1');


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});

