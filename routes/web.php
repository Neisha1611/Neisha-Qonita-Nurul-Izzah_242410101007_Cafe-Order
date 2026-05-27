<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CafeController;

Route::get('/', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

Route::get('/cafe', [CafeController::class, 'index']);
Route::post('/add-cart', [CafeController::class, 'addCart']);
Route::post('/checkout', [CafeController::class, 'checkout']);

Route::get('/admin', [CafeController::class, 'admin']);
Route::post('/add-menu', [CafeController::class, 'addMenu']);