<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\PagesController::class, 'home'])
    ->name('pages.home');

Route::get('/contact', [\App\Http\Controllers\PagesController::class, 'contact'])
    ->name('pages.contact');

Route::get('/about', [\App\Http\Controllers\PagesController::class, 'about'])
    ->name('pages.about');

Route::get('/posts', [\App\Http\Controllers\PostsController::class, 'index'])
    ->name('posts.index');

Route::get('/products', [\App\Http\Controllers\ProductsController::class, 'index'])
    ->name('products.index');

Route::fallback([\App\Http\Controllers\PagesController::class, 'notFound']
)->name('pages.not_found');




