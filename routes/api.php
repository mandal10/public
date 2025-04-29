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
use App\Http\Controllers\Api\GarmentController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\Fabriccollectorcontroller;
use App\Http\Controllers\Api\DiscountController;
use App\Http\Controllers\Api\FabricSellingController;
use App\Http\Controllers\Api\IncentiveController;
use App\Http\Controllers\Api\PatternCutterController;
use App\Http\Controllers\Api\FactoryHeadController;
use App\Http\Controllers\Api\trimsController;   
use App\Http\Controllers\Api\TailorController;
use App\Http\Controllers\Api\QualityController;
use App\Http\Controllers\Api\AlterationController;
use App\Http\Controllers\Api\trailerController;
use App\Http\Controllers\Api\InhouseController;
use App\Http\Controllers\Api\TrailController;
use App\Http\Controllers\Api\DeliveryController;
use App\Http\Controllers\Api\TransportController;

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

Route::group(['middleware' => ['authenticateApi', 'throttle:200,1']],function(){
    
    /*-----------------------------------Dashboard Routes(Inventory App Api)-----------------------------------*/
    Route::get('dashboard',[LoginController::class,'dashboard']);
    
    /*-----------------------------------Get Inventory by Item(suting, shrirting)  Routes(Inventory App Api)-----------------------------------*/
    Route::get('get-item-by-inventory',[InventoryController::class,'getItemByInventory']);

    /*-----------------------------------Vendor Routes(Inventory App Api)-----------------------------------*/
    Route::get('get-vendors',[VendorController::class,'index']);
    Route::post('create-vendor',[VendorController::class,'store']);
    Route::get('edit-vendor/{id}',[VendorController::class,'edit']);
    Route::post('update-vendor',[VendorController::class,'update']);
    Route::post('update-status',[VendorController::class,'updateStatus']);
    Route::get('get-vendors-list',[VendorController::class,'getVendorList']);

    /*-----------------------------------Inventory Routes(Inventory App Api)-----------------------------------*/
    Route::get('get-inventory-stock',[InventoryController::class,'index']);
    Route::get('get-inventory-article/{inventoryId}',[InventoryController::class,'getArticle']);
    Route::post('create-inventory',[InventoryController::class,'store']);
    Route::post('restock-inventory',[InventoryController::class,'restock']);
    Route::get('scan-inventory-article/{qrcode}',[InventoryController::class,'scanInventoryArticle']);
    Route::get('edit-inventory/{inventoryId}',[InventoryController::class,'edit']);
    Route::post('update-inventory',[InventoryController::class,'update']);
    Route::post('update-inventory-status',[InventoryController::class,'updateStatus']);
    Route::get('get-inventory-history',[InventoryController::class,'history']);
    Route::get('low-stock-inventory',[InventoryController::class,'lowStock']);
    Route::get('get-inout-inventory-transaction',[InventoryController::class,'inOutTransaction']);
    Route::get('get-inventory-list-qr',[InventoryController::class,'getInventoryWithQr']);

    /*-----------------------------------Items Routes(Inventory App Api)-----------------------------------*/
    Route::get('get-items',[ItemController::class,'index']);
    
    /*--------------------------------------Get Garment List---------------------------------*/
    Route::get('get-garment',[GarmentController::class,'index']);

    Route::get('get-garment-with-preparation-time',[GarmentController::class,'getGarmentWithPreparationTime']);

    
    /*--------------------------------------Get Transport List---------------------------------*/
    Route::get('get-transport-list',[TransportController::class,'index']);

    /*--------------------------------------Get Customer List--------------------------------- */
    Route::get('customers',[CustomerController::class,'index']);
    Route::post('create-customers',[CustomerController::class,'store']);
    Route::get('get-customer-detail/{customerId}',[CustomerController::class,'view']);
    Route::post('update-customers',[CustomerController::class,'update']);
    Route::get('get-customers',[CustomerController::class,'getCustomers']); #Get customer witout pagination
    
    /*-----------------------------------Billing Routes(Inventory App Api)---------------------------------*/
    Route::get('get-bills',[BillingController::class,'index']);
    Route::post('create-bills',[BillingController::class,'store']);
    Route::get('get-bill-details/{billId}',[BillingController::class,'getBillDetail']);
    Route::post('update-bills-article',[BillingController::class,'updateBillArticle']);
    Route::post('update-bills',[BillingController::class,'update']);
    Route::get('get-vendor-bill-list/{vendorId}',[BillingController::class,'getBillDetailOfVendors']);
    Route::get('get-bill-article-list/{billId}',[BillingController::class,'getBillArticleList']);
    Route::post('update-bills-with-article',[BillingController::class,'updateBillWithArticle']);

    /*-----------------------------------Get Order Routes(Inventory App Api)-----------------------------------*/
    Route::get('get-salesman-list',[OrderController::class,'index']);
    Route::get('get-salesman-customer-order/{salesmanId}',[OrderController::class,'getSalesmanCustomerOrder']);
    Route::get('get-customer-order/{orderId}',[OrderController::class,'getCustomerOrder']);
    Route::get('generate-order-item_qr/{orderItemId}',[OrderController::class,'generateOrderItmeQr']);
    Route::get('update-order-item-receive-status/{orderItemId}/{inventoryQrCode}',[OrderController::class,'updateOrderReceiveStatus']);
    
    /*-----------------------------------Get Fabric selling Order Routes(Inventory App Api)-----------------------------------*/
    Route::get('get-salesman-list-fb-selling',[OrderController::class,'salesmanListForFbSelling']);
    Route::get('get-salesman-fb-selling-order/{salesmanId}',[OrderController::class,'getSalesmanFbSellingOrder']);
    Route::get('get-customer-fb-selling-order-detail/{orderId}',[OrderController::class,'getFbricSellingOrdersDetails']);
    Route::get('generate-fb-order-item-qr/{fbOrderItemId}',[OrderController::class,'generateFbOrderItmeQr']);
    Route::get('update-fb-order-item-receive-status/{orderItemId}/{inventoryQrCode}',[OrderController::class,'updateFbOrderReceiveStatus']);
    Route::get('send-fb-order-for-delivery/{fborderId}',[OrderController::class,'sendFabricSellingOrderForDelivery']);
    
    /*-----------------------------------Get History of Fabric selling Order Routes(Inventory App Api)-----------------------------------*/
    Route::get('get-salesman-list-fb-selling-history',[OrderController::class,'salesmanListForFbSellingHistory']);
    Route::get('get-salesman-fb-selling-order-history/{salesmanId}',[OrderController::class,'getSalesmanFbSellingOrderHistory']);
    Route::get('get-customer-fb-selling-order-history-detail/{orderId}',[OrderController::class,'getFbricSellingOrdersHistoryDetails']);

    /*-----------------------------------Get Order Routes(Salesman App)-----------------------------------*/
    Route::get('get-orders',[OrderController::class,'getOrders']);
    Route::get('get-orders-list/{customerId}',[OrderController::class,'getOrdersList']);
    Route::get('get-orders-details/{orderId}',[OrderController::class,'getOrdersDetails']); 
    
    Route::post('create-order',[OrderController::class,'createOrder']);

    Route::get('get-order-without-customer',[OrderController::class,'getOrderWithoutCustomer']);
    Route::get('assign-customer-to-order/{orderId}/{customerId}',[OrderController::class,'assignCustomerToOrder']);
    
    /*--------------------Get Salesman Delivered Orders Routes(Inventory App Api)-------------------------*/
    Route::get('salesman-order-delivered-list',[OrderController::class,'getSalesmanDeleveredOrderList']);
    Route::get('salesman-customers-order-list/{salesmanId}',[OrderController::class,'getSalesmanCustomerDeliveredOrder']);
    Route::get('customers-delivered-order-list/{orderId}',[OrderController::class,'getCustomerDeliveredOrder']);

    /*--------------------Get available Tailor taking measurment Routes(Salesman App Api)-------------------------*/
    Route::get('get-tailor-taking-measurment',[OrderController::class,'getAllTailorTakingMeasurment']);

    /*--------------------Assign order to  Tailor for taking measurment Routes(Salesman App Api)-------------------------*/
    Route::post('assign-tailor-for-measurment',[OrderController::class,'assignTailorForMeasurment']);
    
    /*--------------------Get Order Item History List(History Api)-------------------------*/
    Route::get('get-order-item-history/{itemQrCode}',[OrderController::class,'gerOrderHistory']);

    
    #Route::get('update-Order-Status/{orderId}',[OrderController::class,'updateOrderStatus']);
    
    /*--------------------Get Incentive Routes(Salesman App Api)-------------------------*/
    Route::get('get-incentive',[IncentiveController::class,'index']);

    /*--------------------------------------Get Garment delivery date Routes(Salesman App Api)-----------------------------------*/
    Route::get('get-garment-delivery-date/{garmentId}',[OrderController::class,'getGarmentDeliveryDate']);

    /*--------------------------------------Get Salesman Current Order and Order History Api-----------------------------------*/
    Route::get('get-current-order/{customerId}',[OrderController::class,'getCurrentOrder']);
    Route::get('get-history-order/{customerId}',[OrderController::class,'getHistoryOrder']);

    /*--------------------------------------Good Return Routes(Inventory App Api)-----------------------------------*/
    Route::get('good-return-list',[GoodReturnController::class,'index']);
    #Route::post('create-good-return',[GoodReturnController::class,'Store']);
    #Route::get('edit-good-return/{goodReturnId}',[GoodReturnController::class,'edit']);
    #Route::post('update-good-return',[GoodReturnController::class,'update']);
    
    /*--------------------------------------Good Return New Changes Routes --------------------------------------*/
    Route::get('get-vendor-article-list/{vendorId}',[GoodReturnController::class,'getVendorArticles']);
    Route::post('get-article-bill-details',[GoodReturnController::class,'getBillDetailsOfArticle']);
    Route::post('create-good-return',[GoodReturnController::class,'Store']);
    Route::get('edit-good-return/{goodReturnId}',[GoodReturnController::class,'edit']);
    Route::post('update-good-return',[GoodReturnController::class,'update']);
    Route::get('delete-good-return/{goodReturnId}',[GoodReturnController::class,'deleteGoodReturn']);
    
    Route::get('generate-good-return-bill/{goodReturnId}',[GoodReturnController::class,'getGenerateGRBill']);

    /*-----------------------------------Extra Fabric Routes(Inventory App Api)-----------------------------------*/
    Route::get('get-extra-fabric-list',[ExtraFabricController::class,'index']);
    Route::post('create-extra-fabric',[ExtraFabricController::class,'Store']);
    Route::get('get-extra-fabric-detail/{extraFabric}',[ExtraFabricController::class,'edit']);
    Route::post('update-extra-fabric-detail',[ExtraFabricController::class,'update']);
    
    /*-----------------------------------Notification Routes(Inventory App Api)-----------------------------------*/
    Route::get('get-notification',[LoginController::class,'notification']);
    Route::get('update-notification',[LoginController::class,'updateNotification']);
    
    /*--------------------------------------Enquiry Routes(Inventory App Api)-----------------------------------*/
    Route::get('enquiry',[EnquiryController::class,'index']);
    Route::post('create-enquiry',[EnquiryController::class,'store']);
    
    /*--------------------------------------Upload Image(Inventory App Api)---------------------------------*/
    Route::post('upload-image',[InventoryController::class,'uploadImage']);

    /*--------------------------------------Upload audio(Inventory App Api)--------------------------------- */
    Route::post('upload-audio',[EnquiryController::class,'uploadAudio']);
    
    /*--------------------------------------Upload Video(Salesman App Api)--------------------------------- */
    Route::post('upload-video',[EnquiryController::class,'uploadVideo']);

    /*--------------------------------------Get Freight List(Inventory App Api)--------------------------------- */
    Route::get('freight-list',[BillingController::class,'getFreightList']);
    
    /*--------------------------------------Get State List--------------------------------- */
    Route::get('state-list',[LoginController::class,'getStates']);    

    /*--------------------------------------Get City List---------------------------------*/
    Route::get('city-list/{stateId}',[LoginController::class,'getCity']);

    /*--------------------------------------Fabric Selling Routes(Salesman App Api)----------------------------------------*/
    Route::get('fabric-order-list',[FabricSellingController::class,'index']);
    Route::get('fabric-selling-details/{fabricSellingId}',[FabricSellingController::class,'getFabricSellingDetail']);
    Route::get('fabric-order-item-list/{fabricOrderId}',[FabricSellingController::class,'getFabricSellingItem']);
    Route::post('create-fabric-order',[FabricSellingController::class,'storeFabricSelling']);
    
    /*--------------------------------------Apply Coupon Routes(Salesman App Api)-----------------------------------*/
    Route::post('apply-voucher',[DiscountController::class,'applyVoucher']);
    
    /*--------------------------------------Pattern Cutter Routes(Pattern Cutter App Api)----------------------------------------*/
    Route::get('get-pattern-cutter-order-item-list',[PatternCutterController::class,'index']);
    Route::get('upate-pattern-cutter-received-status/{orderItemStatusQrCode}',[PatternCutterController::class,'updateReceivedStatus']);
    Route::get('assign-to-trims-from-pattern-cutter/{orderItemStatusId}',[PatternCutterController::class,'assignItemToTrimsFromPatternCutter']);
    Route::get('get-item-details-pattern-cutter/{orderItemStatusQrCode}',[PatternCutterController::class,'getOrderItemStatusDetails']);
    
    /*--------------------------------------Factory Head Routes(Factory Head App Api)----------------------------------------*/
    Route::get('get-factory-head-all-orders',[FactoryHeadController::class,'index']);
    Route::get('get-factory-head-item-list-from-trim',[FactoryHeadController::class,'getOrderFromTrim']);
    Route::get('upate-factory-head-received-status/{orderItemStatusQrCode}',[FactoryHeadController::class,'updateReceivedStatus']);
    Route::get('get-order-item-detail-factory-head/{orderItemId}',[FactoryHeadController::class,'getItemDetails']);
    Route::post('assign-tailor-to-item-factory-head',[FactoryHeadController::class,'assignTailorToItem']);
    Route::get('get-tailor-list-factory-head',[FactoryHeadController::class,'getTailorListFactoryHead']);
    Route::get('get-item-assign-to-tailor-factory-head',[FactoryHeadController::class,'getTailorOrder']);
    Route::get('received-item-from-tailor-factory-head/{orderItemStatusQrCode}/{type}',[FactoryHeadController::class,'receivedItemFromTailor']);
    Route::post('reassign-tailor-factory-head',[FactoryHeadController::class,'reassignToTailor']);
    
    Route::get('get-alteration-detail-in-factory-head/{itemDetailId}',[FactoryHeadController::class,'getAlterationDetails']);
    Route::get('view-alteration-detail-in-factory-head/{itemDetailId}',[FactoryHeadController::class,'viewAlterationDetails']);
    Route::post('set-alteration-price-in-factory-head',[FactoryHeadController::class,'setAlterationPrice']);
    
    Route::get('get-item-by-garment',[FactoryHeadController::class,'getGramentListByOrder']);
    
    /**-------------------------------------New Factory Head Api Routes---------------------- */
    Route::get('get-all-order-item-by-garment',[FactoryHeadController::class,'getFactoryHeadAllGramentListByOrder']);
    Route::get('get-order-item-list-factory-head/{garmentId}',[FactoryHeadController::class,'getOrderItemByGramentType']);

    /*--------------------------------Quality in Check api in Factory Head App Routes-----------------------*/
    Route::get('assign-item-to-quality-check/{type}',[FactoryHeadController::class,'assignItemToQualityCheck']);
    Route::get('get-assign-item-to-quality-check',[FactoryHeadController::class,'getAssignItemToQualityCheck']);
    Route::get('get-item-return-from-quality-check',[FactoryHeadController::class,'getItemReturnFromQualityCheck']);
    Route::get('get-reassign-tailor-item-return-from-quality-check',[FactoryHeadController::class,'getItemReassignToTailorReturnFromQualityCheck']);
    Route::get('receive-reassign-item-from-qc/{orderItemStatusQrCode}',[FactoryHeadController::class,'receivedReassignItemFromQc']);


    #----------------------------------------Tailor Routes--------------------------------------------
    Route::get('tailors-list',[TailorController::class,'index']);
    Route::get('tailor-profile/{id}',[TailorController::class,'view']);
    Route::post('create-tailor',[TailorController::class,'store']);
    Route::post('add-advance-payment',[TailorController::class,'addAdvancePayment']);
    Route::get('all-tailors-transactions',[TailorController::class,'tailorTransactionAmount']);
    Route::get('tailors-transactions',[TailorController::class,'transaction']);
    Route::get('view-transactions-details/{transactionId}',[TailorController::class,'viewTransactionDetails']);
    
    #-----------------Alterman transactions in Factory Head Routes-----------------------------
    Route::get('alterman-list',[FactoryHeadController::class,'getAltermanList']);
    Route::get('alterman-transactions-list',[FactoryHeadController::class,'getAltermanTransactionList']);
    Route::post('add-advance-payment-for-alterman',[FactoryHeadController::class,'addAdvancePaymentForAlterman']);

    /*--------------------------------------------Trail Routes------------------------------------------*/
    Route::get('get-customer-list-trail',[TrailController::class,'index']);
    Route::get('get-customer-orders-trail/{customerId}',[TrailController::class,'customerOrderList']);
    Route::get('get-customer-orders-detail-trail/{orderId}',[TrailController::class,'customerOrderDetailsList']);
    Route::get('trail-request-list',[TrailController::class,'itemTrialRequest']);
    #Send request for trail in trail app
    Route::get('request-for-trail/{orderItemId}',[TrailController::class,'SendRequestForTrail']);

    #Get customer List whose order item are confirm for trail from inhouse
    Route::get('get-trail-confirm-item-from-inhouse',[TrailController::class,'getConfirmItemFromInhouse']);
    #Get Item send from inhouse for trail
    Route::get('item-received-for-trail-from-inhouse/{customerId}',[TrailController::class,'getItemReceivedForTrailFromInhouse']);  
    #Scan item to received at trail from inhouse
    Route::get('received-item-from-inhouse-in-trail/{itemQrCode}',[TrailController::class,'receivedItemSentFromInhouseForTrail']);
    #Get item detail for delivery on scan qr from trail
    Route::get('scan-itemQr-to-get-detail-for-delivery/{itemQrCode}',[TrailController::class,'scanItemQrToGetDetailForDeliveryFromTrail']);
    #Send item for delivery from trail
    Route::get('send-item-for-delivery-from-trail/{itemStatusId}',[TrailController::class,'sendItemForDeliveryFromTrail']);
    #Get item send for delivery from trail
    Route::get('get-item-send-for-delivery-from-trail',[TrailController::class,'getItemListSendForDelivery']);
    #Pull back item send for delivery from trail if not received 
    Route::get('pull-item-from-delivery-in-trail/{itemStatusId}',[TrailController::class,'pullBackFromDelivery']);
    
    #Get Alteration List in Trail-------------------------------
    Route::get('get-alteration-list-in-trail',[TrailController::class,'getAlterationList']);
    #Get item detail for alteration in Trail-------------------------------
    Route::get('get-item-detail-for-alteration-in-trail/{itemQrCode}',[TrailController::class,'getAltrationDetail']);
    #Assign item for alteration in Trail-------------------------------
    Route::post('assign-item-for-alteration-in-trail',[TrailController::class,'assignForAltration']);
    #Get Alter man list in Trail-------------------------------
    Route::get('get-alterman-list-in-trail',[TrailController::class,'getAlterManList']);
    
    #Pull back in alteration(either send to delivery or reassign) item in Trail-------------------------------
    Route::post('pullback-for-alteration-in-trail',[TrailController::class,'pullBackFromAlteration']);


    /*-----------------------------------Delete Image From S3 Routes(All App Api)------------------------------------------*/
    Route::post('delete-assets',[LoginController::class,'deleteAssets']);

    /*-----------------------------------Profile Routes(Inventory App Api)------------------------------------------*/
    Route::get('get-profile',[LoginController::class,'getUserProfile']);
    Route::post('update-profile',[LoginController::class,'updateProfile']);
    
    Route::post('logout',[LoginController::class,'logout']);

/* ------------------------------------------------mesurements routes----------------------------------------*/ 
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
Route::post('check-measurement',[MeasurementController::class,'checkMeasurement']);
Route::get('reassing-master',[MeasurementController::class,'reassingMaster']);
Route::post('reassing-master',[MeasurementController::class,'postReassingMaster']);
Route::post('measurement-compleate',[MeasurementController::class,'measurementCompleate']);
Route::get('mesurement-list-from-measurement-order',[MeasurementController::class,'mesurementCustomerListMeasurementOrder']);


/* ---------------------------------------fabric collector- routes--------------------------------*/
Route::get('order-item',[Fabriccollectorcontroller::class,'punchOrderList']);
Route::get('order-item-histoory',[Fabriccollectorcontroller::class,'getHistoryOrder']);
// Route::get('order-item-reciving-update',[Fabriccollectorcontroller::class,'recivedOrderList']);
Route::get('order-item-reciving-update-list/{qr}',[Fabriccollectorcontroller::class,'recivedOrderList']);
Route::post('patterncutter-assing',[Fabriccollectorcontroller::class,'patternCutterAssign']);
Route::get('patterncutter-list/{itemid}',[Fabriccollectorcontroller::class,'patternCutterList']);

/*-------------------------------------------------------trims route------------------------------------*/
Route::get('order-item-trims',[trimsController::class,'punchOrderListTrims']);
Route::get('order-item-histoory-trims',[trimsController::class,'getHistoryOrderTrims']);
// Route::get('order-item-reciving-update',[Fabriccollectorcontroller::class,'recivedOrderList']);
 Route::get('order-item-reciving-update-list-trims/{qr}',[trimsController::class,'recivedOrderListTrims']);
Route::post('factoryhead-assing',[trimsController::class,'fcAssign']);



//**----------------------------------------Quality routes------------------------------*//
Route::get('order-item-quality',[QualityController::class,'punchOrderListQuality']);
Route::get('order-item-reciving-update-list-quality/{qr}',[QualityController::class,'recivedOrderListQuality']);
Route::post('inhouse-assing',[QualityController::class,'inhouseAssign']);
Route::post('factoryhead-assing-fromquality',[QualityController::class,'fcReassign']);
Route::get('reassing-qc-order-item',[QualityController::class,'reassingFromQcToFactoryHead']);
Route::get('reassing-order-item-reciving-update-list-quality/{qr}',[QualityController::class,'reassingfromQcToFactoryHeadReciving']);
Route::post('qc-audio-upload',[QualityController::class,'fcAudioUpload']);
Route::post('qc-audio-image-delete',[QualityController::class,'fileDelete']);
Route::post('qc-image-upload',[QualityController::class,'uploadFcImage']);


//*---------------------------------------------------------triler routes */
Route::get('get-data-for-trailer/{qr}',[trailerController::class,'trailerData']);
Route::get('get-data-for-general/{qr}',[trailerController::class,'allInformationForPapaji']);
//**------------------------------------------------------- trims route */
Route::get('get-data-for-alteration/{qr}',[AlterationController::class,'alterationData']);
//***--------------------------------inhouse  routes-------------------------------- */
Route::get('order-item-inhouse',[InhouseController::class,'punchOrderListInhouse']);
Route::get('order-item-inhouse-reciving/{qr}',[InhouseController::class,'punchOrderInhouseReciving']);
Route::post('block-assing',[InhouseController::class,'blockAssing']);
Route::get('order-from-trail',[InhouseController::class,'trailOrderList']);
Route::post('order-list-trail-details',[InhouseController::class,'trailOrderIdList']);
Route::post('order-trail-details',[InhouseController::class,'trailOrderdetails']);
Route::post('order-conform-from-trail/{qr}',[InhouseController::class,'trailOrderConform']);
Route::get('order-from-delivery',[InhouseController::class,'deliveryOrderList']);
Route::post('order-list-delivery-details',[InhouseController::class,'deliveryOrderIdList']);
Route::post('order-delivery-details',[InhouseController::class,'deliveryOrderdetails']);
Route::post('order-conform-from-delivery/{qr}',[InhouseController::class,'deliveryOrderConform']);
Route::post('inhouse-customer-order-list',[InhouseController::class,'inhouseCustomerOrderList']);
Route::post('inhouse-customer-order-details',[InhouseController::class,'inhouseCustomerOrderDetails']);

/****** added by mukesh two routes */
// Route::post('qc-add-audio',[trimsController::class,'qcAddAudio'])->name('qc-add-audio');
// Route::post('qc-add-image',[trimsController::class,'qcAddImage'])->name('qc-add-image');


Route::get('delayed-order-list',[InhouseController::class,'delayedOrderList']);
Route::post('order-list-delayed-order-details',[InhouseController::class,'dslayedOrderIdList']);
Route::post('order-delayed-order-details',[InhouseController::class,'delayedOrderdetails']);
Route::post('order-sent-to-trail',[InhouseController::class,'orderSentToTrail']);
Route::post('order-sent-to-delivery',[InhouseController::class,'orderSentToDelivery']);

//********************************** delivery routes ********************************************** */
Route::get('all-customer-list',[DeliveryController::class,'customerListDelivery']);
Route::post('delivery-order-details',[DeliveryController::class,'deliveryOrderDetails']);
Route::post('delivery-order-item-details',[DeliveryController::class,'deliveryOrderItemDetails']);
Route::post('item-request-for-delivery',[DeliveryController::class,'itemRequestForDelivery']);
Route::get('all-request-for-delivery',[DeliveryController::class,'deliveryRequestOredr']);
Route::post('request-for-delivery-order-details',[DeliveryController::class,'requestFordeliveryOrderDetails']);
Route::post('request-for-delivery-order-items-details',[DeliveryController::class,'deliveryRequestOredrDetails']);
Route::post('delivery-request-order-reciving/{qr}',[DeliveryController::class,'deliveryRequestOrderReciving']);
Route::post('item-send-for-billing',[DeliveryController::class,'itemSendForBilling']);
Route::get('all-billig-list',[DeliveryController::class,'allBillingList']);
Route::post('all-billig-order-list',[DeliveryController::class,'allBillingOrderList']);
Route::post('all-billig-order-item-details',[DeliveryController::class,'allBillingOrderItemDetails']);
Route::get('pull-back-billing-item/{id}',[DeliveryController::class,'pullBackBillingItem']);
Route::post('customer-history-item-details',[DeliveryController::class,'historyArticalDetails']);
Route::get('all-fabric-selling-list',[DeliveryController::class,'fabricSellingCustomer']);
Route::post('fabric-selling-order-list',[DeliveryController::class,'fabricSellingDetails']);
Route::post('fabric-selling-order-details',[DeliveryController::class,'fcOrderItemDetails']);
Route::post('recive-fc-item',[DeliveryController::class,'reciveFcItem']);
Route::get('mark-delivery-compleat/{orderid}',[DeliveryController::class,'deliveryCompleat']);
Route::get('get-hsn',[InventoryController::class,'getHsnForArtical']);
Route::post('mark-complete-delivery',[DeliveryController::class,'markCompleteDelivery']);
 });