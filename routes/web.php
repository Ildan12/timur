<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

Route::get('/', [ProductController::class, 'index']);

Route::get('/cart', [CartController::class, 'index']);

Route::get('/cart/add/{product}', [CartController::class, 'add']);

Route::get('/cart/remove/{product}', [CartController::class, 'remove']);


Route::get('/cart/clear', [CartController::class, 'clear']);