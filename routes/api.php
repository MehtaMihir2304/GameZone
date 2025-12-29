<?php

use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\ColorApiController;
use App\Http\Controllers\Api\CustomerApiAuthController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\SizeApiController;
use Illuminate\Http\Request;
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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/customer/register', [CustomerApiAuthController::class, 'register']);
Route::post('/customer/login', [CustomerApiAuthController::class, 'login']);
// Route::get('/customer/{id}', [CustomerApiAuthController::class, 'profile']);
Route::post('/customer', [CustomerApiAuthController::class, 'fetch']);



Route::prefix('products')->group(function () {
    Route::get('/', [ProductApiController::class, 'index']);         // GET all products
    Route::post('/', [ProductApiController::class, 'index']); // To Search Recodes
    Route::post('/action', [ProductApiController::class, 'handleAction']); //POST To Create/Update/Delete To Data
});


Route::prefix('categories')->group(function () {
    Route::get('/', [CategoryApiController::class, 'index']);         // List all
    Route::post('/', [CategoryApiController::class, 'index']);// To Search Recodes
    Route::post('/view', [CategoryApiController::class, 'show']);     // View one
    Route::post('/action', [CategoryApiController::class, 'handleAction']); // Unified action endpoint

});

Route::prefix('colors')->group(function () {
    Route::get('/', [ColorApiController::class, 'index']);         // List all
    Route::post('/', [ColorApiController::class, 'index']);// To Search Recodes
    Route::post('/view', [ColorApiController::class, 'show']);     // View one
    Route::post('/action', [ColorApiController::class, 'handleAction']); // Unified action endpoint

});


Route::prefix('sizes')->group(function () {
    Route::get('/', [SizeApiController::class, 'index']);         // List all
    Route::post('/', [SizeApiController::class, 'index']);// To Search Recodes
    Route::post('/view', [SizeApiController::class, 'show']);     // View one
    Route::post('/action', [SizeApiController::class, 'handleAction']); // Unified action endpoint

});




