<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;

Route::controller(PageController::class)->group(function () {

    Route::get('/', 'home')->name('home');

    Route::get('/about', 'about')->name('about');

    Route::get('/contact', 'contact')->name('contact');
});

Route::view('/offers', 'pages.offers')->name('offers');

Route::resource('products', ProductController::class)->only(['index', 'show']);

Route::get('/products/category/{name}', [ProductController::class, 'category'])
    ->whereIn('name', ['phones', 'laptops', 'accessories'])
    ->name('products.category');

Route::fallback(function () {

    return response()->view('errors.404', [], 404);
});
