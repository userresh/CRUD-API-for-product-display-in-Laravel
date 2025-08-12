<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/product', [ProductController::class, 'index'])->name('product.index'); // just to view webpage

Route::get('/product/create',[ProductController::class, 'create'])->name('product.create');// Get the form for product details
Route::post('/product',[ProductController::class,'store'])->name('product.store');// Save the data in the product details form

Route::get('/product/{product}/edit', [ProductController::class,'edit'])-> name('product.edit');// Get the Edit Link to update product details
Route::put('/product/{product}/update', [ProductController::class,'update'])->name('product.update');//Update & Save the Edit data into database

Route::delete('/product/{product}/delete', [ProductController::class,'delete'])->name('product.delete');
