<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('products/store', [ProductController::class, 'store'])->name('products.store');
Route::get('products', [ProductController::class, 'index'])->name('products.index');
Route::get('products/edit/{id}', [ProductController::class, 'edit'])->name('products.edit');
Route::post('products/update/{id}', [ProductController::class, 'update'])->name('products.update');
Route::get('products/destroy/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
Route::post('products/status/{id}', [ProductController::class, 'statusChange'])->name('products.status');
Route::get('products/status-change/{id}', [ProductController::class, 'statusChange'])->name('products.statusChange');