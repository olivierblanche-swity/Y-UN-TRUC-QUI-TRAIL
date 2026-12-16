<?php

use Illuminate\Support\Facades\Route;


// home page
Route::get('/', [\App\Http\Controllers\PagesController::class, 'home'])
    ->name('pages.home');


// contact page
Route::get('/contact', [\App\Http\Controllers\PagesController::class, 'contact'])
    ->name('pages.contact');


// about page
Route::get('/qui-je-suis', [\App\Http\Controllers\PagesController::class, 'about'])
    ->name('pages.about');


// route des posts

// posts.index

Route::get('/posts', [\App\Http\Controllers\PostsController::class, 'index'])
    ->name('posts.index');

// posts.show

// {post} identifie l'article ; {slug} contient son titre adapté ? l'URL.
Route::get('/posts/{post}/{slug}', [\App\Http\Controllers\PostsController::class, 'show'])
    ->name('posts.show');


// route des products

// products.index

Route::get('/products', [\App\Http\Controllers\ProductsController::class, 'index'])
    ->name('products.index');

// products.show

// {product} identifie le produit ; {slug} contient son nom adapté ? l'URL.
Route::get('/products/{product}/{slug}', [\App\Http\Controllers\ProductsController::class, 'show'])
    ->name('products.show');


// fallback
Route::fallback([\App\Http\Controllers\PagesController::class, 'notFound']
)->name('pages.not_found');




