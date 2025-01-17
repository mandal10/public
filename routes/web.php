<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Web\LoginController;
use App\Http\Controllers\Web\UserProfileController;

Route::get('/', [AdminController::class, 'login'])->name('login');
Route::post('/',[LoginController::class,'authenticate'])->name('authenticate');
Route::get('/logout',[LoginController::class,'logout'])->name('logout');

Route::prefix('admin')->middleware(['auth:web', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [AdminController::class, 'AdminProfile'])->name('profile');
    Route::post('/update-user-profile',[UserProfileController::class,'updateUserProfile'])->name('update-user-profile');
    Route::get('/vendor', [AdminController::class, 'vendor'])->name('vendor');
    Route::get('/inventory', [AdminController::class, 'inventory'])->name('inventory');
    Route::get('/inventory-view', [AdminController::class, 'inventoryView']);
    Route::get('/inventory-edit', [AdminController::class, 'inventoryEdit']);
    Route::get('/order', [AdminController::class, 'orders'])->name('order');
    Route::get('/garment', [AdminController::class, 'garment'])->name('garment');
    Route::get('/customer', [AdminController::class, 'customer'])->name('customer');
    Route::get('/customer-all-order', [AdminController::class, 'customerAllOrder']);
    Route::get('/customer-profile', [AdminController::class, 'customerProfileEdit']);
    Route::get('/customer-view-order-detail', [AdminController::class, 'customerViewOrderDetail']);
});

Route::prefix('billing')->middleware(['auth:web', 'role:billing'])->group(function () {
    Route::get('/dashboard',function(){
        return "hii";
    });
});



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
