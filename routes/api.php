<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\VendorController;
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

    /*-----------------------------------Vendor Routes---------------------------*/
    Route::get('get-vendor',[VendorController::class,'index']);
    Route::post('create-vendor',[VendorController::class,'store']);
    Route::get('edit-vendor',[VendorController::class,'index']);
    Route::get('update-vendor',[VendorController::class,'index']);

    Route::get('get-user',[LoginController::class,'getUser']);
    Route::post('logout',[LoginController::class,'logout']);
});