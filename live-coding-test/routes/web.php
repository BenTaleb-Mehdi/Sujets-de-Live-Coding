<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;




route::get('/',[ProductController::class,'index'])->name('products.index');
route::post('/products',[ProductController::class,'store'])->name('products.store');
route::delete('/products/{product}',[ProductController::class,'destroy'])->name('products.destroy');