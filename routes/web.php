<?php
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;


Route::resource('products', ProductController::class);
Route::get ('/create ',[productController::class,'create'])->name('products.create');
