<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;



Route::get('/', [AdminController::class, 'login']);
Route::get('/dashboard', [AdminController::class, 'dashboard']);
Route::get('/profile', [AdminController::class, 'profile']);
Route::get('/inventory', [AdminController::class, 'inventory']);
Route::get('/inventory-view', [AdminController::class, 'inventoryView']);
Route::get('/inventory-edit', [AdminController::class, 'inventoryEdit']);
Route::get('/garment', [AdminController::class, 'garment']);
Route::get('/orders', [AdminController::class, 'orders']);
