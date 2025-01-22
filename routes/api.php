<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\VendorController;
use App\Http\Controllers\Api\InventoryController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


Route::post('login',[LoginController::class, 'login']);

Route::group(['middleware'=>'authenticateApi'],function(){

    /*-----------------------------------Vendor Routes-----------------------------------*/
    Route::get('get-vendors',[VendorController::class,'index']);
    Route::post('create-vendor',[VendorController::class,'store']);
    Route::get('edit-vendor/{id}',[VendorController::class,'edit']);
    Route::post('update-vendor',[VendorController::class,'update']);
    Route::post('update-status',[VendorController::class,'updateStatus']);
    
    /*-----------------------------------Inventory Routes-----------------------------------*/
    Route::get('get-inventory-stock',[InventoryController::class,'index']);
    Route::get('get-inventory-article/{inventoryId}',[InventoryController::class,'getArticle']);
    Route::post('create-inventory',[InventoryController::class,'store']);
    Route::post('upload-inventory-image',[InventoryController::class,'uploadInventoryImage']);
    Route::post('restock-inventory',[InventoryController::class,'restock']);
    Route::get('get-restock-article/{qrcode}',[InventoryController::class,'getRestockArticle']);
    Route::get('edit-inventory/{inventoryId}',[InventoryController::class,'edit']);
    Route::post('update-inventory',[InventoryController::class,'update']);

    Route::get('get-profile',[LoginController::class,'getUserProfile']);
    Route::post('update-profile',[LoginController::class,'updateProfile']);
    
    Route::post('logout',[LoginController::class,'logout']);
});