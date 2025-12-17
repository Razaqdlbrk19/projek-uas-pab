<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiProductController;
use App\Http\Controllers\Api\TestController;

// Test API
Route::get('/test', [TestController::class, 'index']);

// Products API (tanpa auth:api middleware)
Route::get('/products', [ApiProductController::class, 'index']);
Route::post('/products', [ApiProductController::class, 'store']);
Route::get('/products/{id}', [ApiProductController::class, 'show']);
Route::put('/products/{id}', [ApiProductController::class, 'update']);
Route::delete('/products/{id}', [ApiProductController::class, 'destroy']);
