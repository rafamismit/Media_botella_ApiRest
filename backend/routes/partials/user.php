<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::middleware('auth:sanctum')->prefix('/users')->group(function() {

    Route::get('/index', [UserController::class, 'index']);
    Route::get('/edit/{id}', [UserController::class, 'edit']);
    Route::put('/update/password', [UserController::class, 'updatePassword']);
    Route::put('/update/phone', [UserController::class, 'updatePhone']);
    Route::delete('/delete/{id}', [UserController::class, 'destroy']);
    Route::get('/user', [UserController::class, 'getUser']);
});

