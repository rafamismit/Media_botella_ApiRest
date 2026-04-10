<?php

use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;


Route::middleware('auth:sanctum')->prefix('/cart')->group(function() {

    Route::get('/index', [CartController::class, 'index']);
    Route::post('/register', [CartController::class, 'store']);
    Route::delete('/delete/{id}', [CartController::class, 'destroy']);
    Route::put('/update/{id}', [CartController::class, 'update']);

});