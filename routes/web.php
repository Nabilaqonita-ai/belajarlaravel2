<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

Route::get('/product', [ProductController::class, 'index']);

Route::get('/product/addProduct', [ProductController::class, 'addProduct']);

Route::post('/product', [ProductController::class, 'store']);