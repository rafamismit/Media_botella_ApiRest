<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Routing\RouteUrlGenerator;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Rutas de Auth
Route::prefix('/auth')->group(function () {

    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth:sanctum')->post('/auth/logout', [AuthController::class, 'logout']);


include base_path('routes/partials/user.php');
include base_path('routes/partials/category.php');
include base_path('routes/partials/purchasing.php');
include base_path('routes/partials/product.php');
include base_path('routes/partials/supplier.php');
include base_path('routes/partials/cart.php');
include base_path('routes/partials/order.php');
