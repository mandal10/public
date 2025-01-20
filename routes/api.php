<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\VendorController;
use App\Http\Controllers\Api\InventoryController;
use App\Http\Controllers\Api\MeasurementController;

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
    Route::get('get-inventory',[InventoryController::class,'index']);
    //Route::post('create-vendor',[InventoryController::class,'store']);

    Route::get('get-profile',[LoginController::class,'getUserProfile']);
    Route::post('logout',[LoginController::class,'logout']);

/* ------------------------------------------------mesurements routes---------------------------------*/ 
Route::get('mesurement-list',[MeasurementController::class,'mesurementCustomerList']);
});