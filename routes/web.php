<?php

use App\Http\Controllers\categoryController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\CustomerControllers;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/h', function () {
    return view('welcome');
});
Route::get('/', [ProductController::class, 'create']);
Route::get('/product', [ProductController::class, 'create']);
Route::post('/product', [ProductController::class, 'store'])->name('product.store');
Route::get('/product/list', [ProductController::class, 'index'])->name('product.list');
Route::get('/product/{productid}/edit', [ProductController::class, 'edit'])->name('product.edit');
Route::get('/product/{productid}/delete', [ProductController::class, 'delete'])->name('product.delete');

Route::put('/product/{productid}', [ProductController::class, 'update'])->name('product.update');

Route::delete('/product/{productid}', [ProductController::class, 'destroy'])->name('product.destroy');
