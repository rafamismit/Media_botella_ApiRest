<?php

use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;


Route::middleware('auth:sanctum')->prefix('/order')->group(function() {

    Route::get('/index', [OrderController::class, 'index']);
    Route::get('/index-user', [OrderController::class, 'indexUser']);
    Route::post('/register', [OrderController::class, 'store']);
    Route::put('/update/{id}', [OrderController::class, 'update']);
    // Ruta que muestra el detalle de los productos de la orden
    Route::get('/index-detail/{id}', [OrderController::class, 'indexDetail']);

});