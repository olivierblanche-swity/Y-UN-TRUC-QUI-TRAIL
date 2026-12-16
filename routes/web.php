<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\PagesController::class, 'home'])
    ->name('pages.home');

Route::get('/contact', [\App\Http\Controllers\PagesController::class, 'contact'])
    ->name('pages.contact');

Route::get('/about', [\App\Http\Controllers\PagesController::class, 'about'])
    ->name('pages.about');

Route::fallback([\App\Http\Controllers\PagesController::class, 'notFound']
)->name('pages.not_found');




