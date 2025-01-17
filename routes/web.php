<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;



Route::get('/', [AdminController::class, 'login']);
Route::get('/dashboard', [AdminController::class, 'dashboard']);
Route::get('/profile', [AdminController::class, 'AdminProfile']);
Route::get('/vendor', [AdminController::class, 'vendor']);
Route::get('/inventory', [AdminController::class, 'inventory']);
Route::get('/inventory-view', [AdminController::class, 'inventoryView']);
Route::get('/inventory-edit', [AdminController::class, 'inventoryEdit']);
Route::get('/order', [AdminController::class, 'orders']);
Route::get('/garment', [AdminController::class, 'garment']);
Route::get('/customer', [AdminController::class, 'customer']);
Route::get('/customer-all-order', [AdminController::class, 'customerAllOrder']);
Route::get('/customer-profile', [AdminController::class, 'customerProfileEdit']);
Route::get('/customer-view-order-detail', [AdminController::class, 'customerViewOrderDetail']);
Route::get('/customer-edit-order-detail', [AdminController::class, 'customerEditOrderDetail']);
Route::get('/user', [AdminController::class, 'users']);
Route::get('/user-add', [AdminController::class, 'userAdd']);
Route::get('/user-edit', [AdminController::class, 'userEdit']);
