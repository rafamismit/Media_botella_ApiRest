<?php

use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;


Route::middleware('auth:sanctum')->prefix('/supplier')->group(function() {

    Route::get('/index', [SupplierController::class, 'index']);
    Route::post('/register', [SupplierController::class, 'store']);
    Route::get('/edit/{id}', [SupplierController::class, 'edit']);
    Route::put('/update/{id}', [SupplierController::class, 'update']);
    Route::delete('/delete/{id}', [SupplierController::class, 'destroy']);

});