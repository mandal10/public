<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\VendorController;
use App\Http\Controllers\Api\InventoryController;
use App\Http\Controllers\Api\MeasurementController;
use App\Http\Controllers\Api\BillingController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\GoodReturnController;
use App\Http\Controllers\Api\ExtraFabricController;
use App\Http\Controllers\Api\EnquiryController;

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
    
    /*-----------------------------------Dashboard Routes-----------------------------------*/
    Route::get('dashboard',[LoginController::class,'dashboard']);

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
    Route::post('restock-inventory',[InventoryController::class,'restock']);
    Route::get('get-restock-article/{qrcode}',[InventoryController::class,'getRestockArticle']);
    Route::get('edit-inventory/{inventoryId}',[InventoryController::class,'edit']);
    Route::post('update-inventory',[InventoryController::class,'update']);
    Route::post('update-inventory-status',[InventoryController::class,'updateStatus']);
    Route::get('get-inventory-history/{inventoryId}',[InventoryController::class,'history']);
    Route::get('low-stock-inventory',[InventoryController::class,'lowStock']);
    Route::get('get-inout-inventory-transaction',[InventoryController::class,'inOutTransaction']);

    /*-----------------------------------Items Routes-----------------------------------*/
    Route::get('get-items',[ItemController::class,'index']);

    /*-----------------------------------Billing Routes-----------------------------------*/
    Route::get('get-bills',[BillingController::class,'index']);
    Route::post('create-bills',[BillingController::class,'store']);
    Route::get('get-bill-details/{billId}',[BillingController::class,'getBillDetail']);
    Route::post('update-bills-article',[BillingController::class,'updateBillArticle']);
    Route::post('update-bills',[BillingController::class,'update']);

    /*-----------------------------------Order Routes-----------------------------------*/
    Route::get('get-salesman-list',[OrderController::class,'index']);
    Route::get('get-salesman-customer-order/{salesmanId}',[OrderController::class,'getSalesmanCustomerOrder']);
    Route::get('get-customer-order/{orderId}',[OrderController::class,'getCustomerOrder']);
    Route::get('generate-order-item_qr/{orderItemId}',[OrderController::class,'generateOrderItmeQr']);
    
    /*-----------------------------------Good Return Routes-----------------------------------*/
    Route::get('good-return-list',[GoodReturnController::class,'index']);
    Route::post('create-good-return',[GoodReturnController::class,'Store']);
    Route::get('edit-good-return/{goodReturnId}',[GoodReturnController::class,'edit']);
    Route::post('update-good-return',[GoodReturnController::class,'update']);
    
    /*-----------------------------------Extra Fabric Routes-----------------------------------*/
    Route::get('get-extra-fabric-list',[ExtraFabricController::class,'index']);
    Route::post('create-extra-fabric',[ExtraFabricController::class,'Store']);
    Route::get('get-extra-fabric-detail/{extraFabric}',[ExtraFabricController::class,'edit']);
    Route::post('update-extra-fabric-detail',[ExtraFabricController::class,'update']);
    
    /*-----------------------------------Notification Routes-----------------------------------*/
    Route::get('get-notification',[LoginController::class,'notification']);
    Route::get('update-notification',[LoginController::class,'updateNotification']);
    
    /*--------------------------------------Enquiry Routes-----------------------------------*/
    Route::get('enquiry',[EnquiryController::class,'index']);
    Route::post('create-enquiry',[EnquiryController::class,'store']);

    /*--------------------------------------Upload Image--------------------------------- */
    Route::post('upload-image',[InventoryController::class,'uploadImage']);

    /*--------------------------------------Upload audio--------------------------------- */
    Route::post('upload-audio',[EnquiryController::class,'uploadAudio']);

    /*-----------------------------------Profile Routes-----------------------------------*/
    Route::get('get-profile',[LoginController::class,'getUserProfile']);
    Route::post('update-profile',[LoginController::class,'updateProfile']);
    
    Route::post('logout',[LoginController::class,'logout']);

/* ------------------------------------------------mesurements routes---------------------------------*/ 
Route::get('mesurement-list',[MeasurementController::class,'mesurementCustomerList']);
Route::post('customer-picture',[MeasurementController::class,'customerPicture']);
Route::post('add-length',[MeasurementController::class,'lengthMesurement']);
Route::post('add-uperbody',[MeasurementController::class,'uperbodyMesurement']);
Route::post('add-lowerbody',[MeasurementController::class,'lowerBodyMesurement']);
Route::post('add-body-solder-type',[MeasurementController::class,'addBodyTypeSolderType']);
Route::post('add-img',[MeasurementController::class,'addImage']);
Route::post('add-audio',[MeasurementController::class,'saveAudioNotes']);
Route::post('all-measurement-data',[MeasurementController::class,'getAllMeasurementData']);
Route::post('delete-img',[MeasurementController::class,'deleteMeasurementImg']);
Route::post('delete-audio',[MeasurementController::class,'deleteAudio']);
});