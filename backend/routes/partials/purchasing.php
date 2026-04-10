<?php

use App\Http\Controllers\PurchasingController;
use Illuminate\Support\Facades\Route;


Route::middleware('auth:sanctum')->prefix('/purchase')->group(function() {

    Route::get('/index', [PurchasingController::class, 'index']);
    Route::post('/register', [PurchasingController::class, 'store']);
    Route::get('/edit/{id}', [PurchasingController::class, 'edit']);
    Route::put('/update/{id}', [PurchasingController::class, 'update']);
    Route::delete('/delete/{id}', [PurchasingController::class, 'destroy']);
    //Ruta para obtener los productos a la venta y mostrarlos
    Route::get('/index-products', [PurchasingController::class, 'indexProducts']); 
    Route::get('/shopProduct/{id}', [PurchasingController::class, 'getShopProduct']); 

});