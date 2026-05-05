<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\SummaryController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', [AuthController::class, 'user']);
    Route::put('/user/profile', [AuthController::class, 'updateProfile']);
    Route::post('/logout', [AuthController::class, 'logout']);

   
    Route::apiResource('categories', CategoryController::class);

     Route::apiResource('expenses', ExpenseController::class);
     

    Route::prefix('summary')->controller(SummaryController::class)->group(function () {
        Route::get('/daily', 'daily');
        Route::get('/category', 'categoryBreakdown');
        Route::get('/streak', 'streak');
    });

});