<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::get('/products/search', [ProductController::class, 'search']);
Route::apiResource('products', ProductController::class);

Route::get('/categories/search', [CategoryController::class, 'search']);
Route::apiResource('categories', CategoryController::class);