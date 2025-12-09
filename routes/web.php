<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return redirect('/products');
});

Route::get('/technova', function () {
    return redirect('/products');
});

Route::get('/checkout/{id}', [ProductController::class, 'checkout'])->name('products.checkout');
Route::post('/checkout', [ProductController::class, 'processCheckout'])->name('products.processCheckout');

Route::resource('products', ProductController::class);
