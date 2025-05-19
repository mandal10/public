<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\Web\Billing\AdvanceCustomerController;
use App\Http\Controllers\Web\Billing\AllCustomersController;
use App\Http\Controllers\Web\Billing\BillingDashboardController;
use App\Http\Controllers\Web\Billing\CreditListController;
use App\Http\Controllers\Web\Billing\DeliveryCustomerController;
use App\Http\Controllers\Web\Billing\FabricSellingController as BillingFabricSellingController;
use App\Http\Controllers\Web\Billing\OrderHistoryController;
use App\Http\Controllers\Web\CouponController;
use App\Http\Controllers\Web\CreditCouponController;
use App\Http\Controllers\Web\CustomerController;
use App\Http\Controllers\Web\EnquiryController;
use App\Http\Controllers\Web\FabricSellingController;
use App\Http\Controllers\Web\FreightHsnController;
use App\Http\Controllers\Web\GarmentController;
use App\Http\Controllers\Web\GarmentPrepController;
use App\Http\Controllers\Web\InventoryController as WebInventoryController;
use App\Http\Controllers\Web\ItemController;
use App\Http\Controllers\Web\LoginController;
use App\Http\Controllers\Web\MeasurementTimeController;
use App\Http\Controllers\Web\OrderController;
use App\Http\Controllers\Web\ReportsControllers\AlterationDelayedController;
use App\Http\Controllers\Web\ReportsControllers\BillingReportController;
use App\Http\Controllers\Web\ReportsControllers\DelayedOrdersController;
use App\Http\Controllers\Web\ReportsControllers\FactoryHeadReportController;
use App\Http\Controllers\Web\ReportsControllers\GarmentReportController;
use App\Http\Controllers\Web\ReportsControllers\InhouseReportController;
use App\Http\Controllers\Web\ReportsControllers\InventoryReportController;
use App\Http\Controllers\Web\ReportsControllers\ItemTrackReportController;
use App\Http\Controllers\Web\ReportsControllers\PatterCutterReportController;
use App\Http\Controllers\Web\ReportsControllers\SalesmanReportController;
use App\Http\Controllers\Web\TailorController;
use App\Http\Controllers\Web\TransportController;
use App\Http\Controllers\Web\UserProfileController;
use App\Http\Controllers\Web\VendorController;
use App\Models\Inventory;
use App\Services\UploadImage;
use Barryvdh\DomPDF\Facade\Pdf;

Route::get('/', [AdminController::class, 'login'])->name('login');
Route::post('/',[LoginController::class,'authenticate'])->name('authenticate');
Route::get('/logout',[LoginController::class,'logout'])->name('logout');
Route::get('/order-reminder', [AdminController::class, 'orderReminder']);

Route::prefix('admin')->middleware(['auth:web', 'role:Admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [AdminController::class, 'AdminProfile'])->name('admin-profile');
    Route::post('/update-user-profile',[UserProfileController::class,'updateUserProfile'])->name('update-admin-profile');

    #Vendor
    Route::get('/vendor', [VendorController::class, 'vendor'])->name('vendor');
    Route::get('/change-vendor-status',[VendorController::class,'changeVendorStatus'])->name('change-vendor-status');

    #Inventory
    Route::get('/inventory', [WebInventoryController::class, 'inventory'])->name('inventory');
    Route::get('/inventory-view/{id}', [WebInventoryController::class, 'inventoryView'])->name('inventory-view');
    Route::get('/inventory-edit/{id}', [WebInventoryController::class, 'inventoryEdit'])->name('inventory-edit');
    Route::get('delete-inventory-image',[WebInventoryController::class,'deleteInventoryImage'])->name('delete-inventory-image');
    Route::post('/inventory-update/{id}', [WebInventoryController::class, 'inventoryUpdate'])->name('inventory-update');
    Route::get('inventory-bill-data',[WebInventoryController::class,'inventoryBillData'])->name('inventory-bill-data');
    Route::get('change-inventory-status',[WebInventoryController::class,'changeStatus'])->name('change-inventory-status');
    Route::get('delete-inventory',[WebInventoryController::class,'deleteInventory'])->name('delete-inventory');
    
    #Customer
    Route::get('/customer', [CustomerController::class, 'customer'])->name('customer');
    Route::get('/customer-all-order/{id}', [CustomerController::class, 'customerAllOrder'])->name('customer-all-order');
    Route::get('/customer-profile/{id}', [CustomerController::class, 'customerProfileEdit'])->name('customer-profile');
    Route::post('/update-customer-profile/{id}',[CustomerController::class,'updateCustomerProfile'])->name('updateCustomer');
    Route::get('/customer-view-order-detail/{id}', [CustomerController::class, 'customerViewOrderDetail'])->name('customer-view-order-detail');
    Route::get('/customer-edit-order-detail/{id}', [CustomerController::class, 'customerEditOrderDetail'])->name('customer-edit-order-detail');
    Route::post('update-customer-order-items/{id}',[CustomerController::class,'updateCustomerOrderItems'])->name('update-customer-order-items');

    #Users
    Route::get('/user', [UserProfileController::class, 'users'])->name('user');
    Route::get('/user-add', [UserProfileController::class, 'userAdd'])->name('user-add');
    Route::post('user-create',[UserProfileController::class,'storeUser'])->name('user-create');
    Route::get('/user-edit/{id}', [UserProfileController::class, 'userEdit'])->name('user-edit');
    Route::post('update-user/{id}',[UserProfileController::class,'updateUser'])->name('update-user');
    Route::get('change-user-status',[UserProfileController::class,'changeUserStatus'])->name('change-user-status');

    #Enquiry
    Route::get('/enquiry', [EnquiryController::class, 'Enquiry'])->name('enquiry');
    Route::get('change-enquiry-status',[EnquiryController::class,'changeStatus'])->name('change-enquiry-status');

    #Settings->transport 
    Route::get('transport',[TransportController::class,'index'])->name('transport');
    Route::get('add-transport',[TransportController::class,'addTransport'])->name('add-transport');
    Route::post('store-transport',[TransportController::class,'storeTransport'])->name('store-transport');
    Route::get('edit-transport/{id}',[TransportController::class,'editTransport'])->name('edit-transport');
    Route::post('update-transport/{id}',[TransportController::class,'updateTransport'])->name('update-transport');
    Route::get('change-transport-status',[TransportController::class,'changeStatus'])->name('change-transport-status');

    #Settings->MeasurementTime 
    Route::get('/measurement', [MeasurementTimeController::class, 'Measurement'])->name('measurement');
    Route::get('/add-measurement', [MeasurementTimeController::class, 'AddMeasurement'])->name('add-measurement');
    Route::post('store-measurement-time',[MeasurementTimeController::class,'storeMeasurementTime'])->name('store-measurement-time');
    Route::get('/edit-measurement/{id}', [MeasurementTimeController::class, 'EditMeasurement'])->name('edit-measurement');
    Route::post('update-measurement-time/{id}',[MeasurementTimeController::class,'updateMeasurementTime'])->name('update-measurement-time');

    #Settings->GarmentPrep
    Route::get('/garment-prep-details', [GarmentPrepController::class, 'GarmentPrepDetails'])->name('garment-prep-details');
    Route::get('/add-garment-prep', [GarmentPrepController::class, 'AddGarmentPrep'])->name('add-garment-prep');
    Route::post('store-garment-prep',[GarmentPrepController::class,'storeGarmentPrep'])->name('store-garment-prep');
    Route::get('/edit-garment-prep/{id}', [GarmentPrepController::class, 'EditGarmentPrep'])->name('edit-garment-prep');
    Route::post('update-garment-prep/{id}',[GarmentPrepController::class,'updateGarmentPrepTime'])->name('update-garment-prep');
    Route::get('change-garment-prep-status',[GarmentPrepController::class,'changeGarmentPrepStatus'])->name('change-garment-prep-status');
     
    #Settings->Garment
    Route::get('/garment', [GarmentController::class, 'Garment'])->name('garment');
    Route::get('/garment-add', [GarmentController::class, 'GarmentAdd'])->name('garment-add');
    Route::post('/store-item',[GarmentController::class,'storeGarment'])->name('store-item');
    Route::get('change-garment-status',[GarmentController::class,'changeGarmentStatus'])->name('change-garment-status');
    Route::get('/garment-edit/{id}', [GarmentController::class, 'GarmentEdit'])->name('garment-edit');
    Route::post('update-item/{id}',[GarmentController::class,'updateGarment'])->name('update-item');

    #Settings->Item 
    Route::get('/item', [ItemController::class, 'item'])->name('item');
    Route::get('/item-add', [ItemController::class, 'itemAdd'])->name('item-add');
    Route::post('/save-item',[ItemController::class,'storeItem'])->name('save-item');
    Route::get('change-item-status',[ItemController::class,'changeItemStatus'])->name('change-item-status');
    Route::get('/item-edit/{id}', [ItemController::class, 'itemEdit'])->name('item-edit');
    Route::post('reform-item/{id}',[ItemController::class,'reformItem'])->name('reform-item');
     
    #Settings->Tailor
    Route::get('/tailor-list', [TailorController::class, 'TailorList'])->name('tailor-list');
    Route::get('change-tailor-status',[TailorController::class,'changeTailorStatus'])->name('change-tailor-status');
    Route::get('/edit-extra-amount',[TailorController::class,'editExtraAmount'])->name('edit-extra-amount');
    Route::post('edit-tailor-data',[TailorController::class,'updateTailorData'])->name('edit-tailor-data');
    Route::get('get-tailor-info',[TailorController::class,'getTailorInfo'])->name('get-tailor-info');
 
    #Settings->FreighHsn
    Route::get('freight-hsn',[FreightHsnController::class,'indexHsn'])->name('freight-hsn');
    Route::get('add-freight-hsn',[FreightHsnController::class,'addHsn'])->name('add-freight-hsn');
    Route::post('store-freight-hsn',[FreightHsnController::class,'storeHsn'])->name('store-freight-hsn');
    Route::get('edit-freight-hsn/{id}',[FreightHsnController::class,'editHsn'])->name('edit-freight-hsn');
    Route::post('update-freight-hsn/{id}',[FreightHsnController::class,'updateHsn'])->name('update-freight-hsn');
    Route::get('change-freight-hsn-status',[FreightHsnController::class,'changeStatus'])->name('change-freight-hsn-status');

    #Settings->hsn 
    Route::get('hsn',[FreightHsnController::class,'hsnIndex'])->name('hsn');
    Route::match(['GET','POST'], 'hsn-modify/{id?}',[FreightHsnController::class,'addOrUpdate'])->name('add-update');


    #Reports Inventory
    Route::get('/inventory-report', [InventoryReportController::class, 'ReportInventory'])->name('inventory-report');
    Route::get('/inventory-report-list/{id}', [InventoryReportController::class, 'ReportInventoryList'])->name('inventory-report-list');
    Route::post('/inventory-report-list/{id}', [InventoryReportController::class, 'ReportInventoryList'])->name('inventory-report-list');
    Route::get('/inventory-report-fabric-list/{id}', [InventoryReportController::class, 'ReportInventoryFabricList'])->name('inventory-report-fabric-list');
  
    #Orders
    Route::get('/order', [OrderController::class, 'orders'])->name('order');
    Route::get('delete-order',[OrderController::class,'deleteOrder'])->name('delete-order');
    Route::get('/running-order-view/{id}', [OrderController::class, 'RunningOrdersView'])->name('running-order-view');
    Route::get('/running-order-edit/{id}', [OrderController::class, 'RunningOrdersEdit'])->name('running-order-edit');
    Route::get('/complete-order-view/{id}', [OrderController::class, 'CompleteOrdersView'])->name('complete-order-view');
    Route::get('/complete-order-edit/{id}', [OrderController::class, 'CompleteOrdersEdit'])->name('complete-order-edit');
    
    #Coupons
    Route::get('/coupon-code', [CouponController::class, 'CouponCode'])->name('coupon-code');
    Route::get('/coupon-add', [CouponController::class, 'CouponAdd'])->name('coupon-add');
    Route::post('/coupon-store', [CouponController::class, 'storeCoupon'])->name('coupon-store');
    Route::get('/coupon-edit/{id}', [CouponController::class, 'CouponEdit'])->name('coupon-edit');
    Route::post('/coupon-update/{id}',[CouponController::class,'updateCoupon'])->name('coupon-update');
    Route::get('/coupon-used-list/{id}', [CouponController::class, 'CouponUsedList'])->name('coupon-used-list');
    Route::get('change-coupon-code-status',[CouponController::class,'changeStatus'])->name('change-coupon-code-status');
    
    #Credit Coupon
    Route::get('/credit-coupon', [CreditCouponController::class, 'CreditCoupon'])->name('credit-coupon');
    Route::get('/credit-coupon-add', [CreditCouponController::class, 'CreditCouponAdd'])->name('credit-coupon-add');
    Route::post('/store-credit-coupon',[CreditCouponController::class,'storeCreditCoupon'])->name('store-credit-coupon');
    Route::get('/credit-coupon-edit/{id}', [CreditCouponController::class, 'CreditCouponEdit'])->name('credit-coupon-edit');
    Route::post('update-credit-coupon/{id}',[CreditCouponController::class,'updateCreditCoupon'])->name('update-credit-coupon');
    Route::get('change-credit-coupon-status',[CreditCouponController::class,'changeStatus'])->name('change-credit-coupon-status');

    #Fabric Selling
    Route::get('/fabric-selling-index', [FabricSellingController::class, 'FabricSelling'])->name('fabric-selling-index');
    Route::get('/fabric-selling-view/{id}', [FabricSellingController::class, 'FabricSellingView'])->name('fabric-selling-view');
    Route::get('/fabric-selling-billing-history/{id}', [FabricSellingController::class, 'FabricSellingBillHistory'])->name('fabric-selling-billing-history');
    
    #Report -- Salesman
    Route::get('/salesman-report', [SalesmanReportController::class, 'SalesmanReport'])->name('salesman-report');
    Route::get('/salesman-report-list/{id}', [SalesmanReportController::class, 'SalesmanReportList'])->name('salesman-report-list');
    Route::get('/salesman-incentive', [SalesmanReportController::class, 'SalesmanIncentiveReport'])->name('salesman-incentive');
    Route::get('/salesman-incentive-list/{id}', [SalesmanReportController::class, 'SalesmanIncentiveReportList'])->name('salesman-incentive-list');

    #Report -- Garment
    Route::get('/report-garment', [GarmentReportController::class, 'ReportGarment'])->name('report-garment');

    #Report -- garments-in-process
    Route::get('garments-in-process',[GarmentReportController::class,'garmentInProcess'])->name('garments-in-process');

    #Report -- Pattern Cutter Report
    Route::get('/pattern-cutter', [PatterCutterReportController::class, 'PatternCutter'])->name('pattern-cutter');
    Route::get('/pattern-cutter-complete-list/{id}', [PatterCutterReportController::class, 'PatternCutterCompleteList'])->name('pattern-cutter-complete-list');
    Route::get('/pattern-cutter-pending-list/{id}', [PatterCutterReportController::class, 'PatternCutterPandingList'])->name('pattern-cutter-panding-list');
    Route::get('render-partial-view',[PatterCutterReportController::class,'renderPartialView'])->name('render-partial-view');
    Route::get('render-complete-partial-view',[PatterCutterReportController::class,'partialCompleteView'])->name('render-complete-partial-view');
    Route::get('pattern-cutter-pending-list-data',[PatterCutterReportController::class,'pendingViewTable'])->name('pattern-cutter-pending-list-data');
    Route::get('pattern-cutter-complete-list-data',[PatterCutterReportController::class,'completeViewTable'])->name('pattern-cutter-complete-list-data');

    #Report -- Inhouse Report
    Route::get('/inhouse', [InhouseReportController::class, 'Inhouse'])->name('inhouse');
    Route::get('/inhouse-non-expiry-view/{id}', [InhouseReportController::class, 'InhouseNonExpiryView'])->name('inhouse-non-expiry-view');
    Route::get('/inhouse-expiry-view/{id}', [InhouseReportController::class, 'InhouseExpiryView'])->name('inhouse-expiry-view');
    Route::get('render-inhouse-partial-view',[InhouseReportController::class,'renderPartialView'])->name('render-inhouse-partial-view');
    Route::get('inhouse-partial-non-expiry',[InhouseReportController::class,'renderNonExpiry'])->name('inhouse-partial-non-expiry');
    Route::get('inhouse-partial-expiry',[InhouseReportController::class,'renderExpiry'])->name('inhouse-partial-expiry');

    #Report -- Delayed Orders
    Route::get('/delayed-order', [DelayedOrdersController::class, 'DelayedOrder'])->name('delayed-order');
    Route::get('/delayed-order-view/{id}', [DelayedOrdersController::class, 'DelayedOrderView'])->name('delayed-order-view');

    #Report -- FactoryHead
    Route::get('/factory-head', [FactoryHeadReportController::class, 'FactoryHead'])->name('factory-head');
    Route::get('/factory-head-tailor-report/{id}', [FactoryHeadReportController::class, 'FactoryHeadTailor'])->name('factory-head-tailor-report');
    Route::get('/factory-head-alteration-report/{id}', [FactoryHeadReportController::class, 'FactoryHeadAlteration'])->name('factory-head-alteration-report');
    Route::get('render-factory-head-partial-view',[FactoryHeadReportController::class,'renderPartialView'])->name('render-factory-head-partial-view');
    Route::get('factory-head-tailor-partial-view',[FactoryHeadReportController::class,'tailorReportData'])->name('factory-head-tailor-partial-view');
    Route::get('factory-head-alteration-partial-view',[FactoryHeadReportController::class,'alterationReportData'])->name('factory-head-alteration-partial-view');

    #Report -- ItemTrack Report
    Route::get('/item-track-report', [ItemTrackReportController::class, 'ItemTrackReport'])->name('item-track-report');
    Route::get('/item-track-report-order-details/{id}', [ItemTrackReportController::class, 'ItemTrackReportOrderDetails'])->name('item-track-report-order-details');
    Route::get('/item-track-report-history/{id}', [ItemTrackReportController::class, 'ItemTrackReportHistory'])->name('item-track-report-history');

   #Report -- Alteration Delayed
    Route::get('/alteration-delayed', [AlterationDelayedController::class, 'AlterationDelayed'])->name('alteration-delayed');

    #Report -- Billing Report
    Route::get('/billing-report', [BillingReportController::class, 'BillingReport'])->name('billing-report');
    Route::get('/credit-outstanding', [BillingReportController::class, 'CreditOutstanding'])->name('credit-outstanding');
    Route::get('render-credit-outstanding-partail-views',[BillingReportController::class,'rederPartialCreditOutstandingViews'])->name('render-credit-outstanding-partail-views');
    Route::get('/credit-outstanding-details/{id}', [BillingReportController::class, 'CreditOutstandingDetails'])->name('credit-outstanding-details');
    Route::get('/credit-outstanding-fabric-order-details/{id}',[BillingReportController::class,'creditOutstandingFabricOrderInfo'])->name('credit-outstanding-fabric-order-details');

    #Cash Listing
    Route::get('/billing-report-cash-listing', [BillingReportController::class, 'BillingReportCashListing'])->name('billing-report-cash-listing');
    Route::get('admin-render-cash-listing-partial-views',[BillingReportController::class,'renderCashPartialViews'])->name('admin-render-cash-listing-partial-views');
    Route::get('admin-cash-listing-advance-partial',[BillingReportController::class,'partialAdvanceCashListing'])->name('admin-cash-listing-advance-partial');
    Route::get('admin-cash-listing-delivery-partial',[BillingReportController::class,'partialDeliveryCashListing'])->name('admin-cash-listing-delivery-partial');
    Route::get('admin-cash-listing-credit-partial',[BillingReportController::class,'partialCreditCashListing'])->name('admin-cash-listing-credit-partial');

    #Card Listing
    Route::get('/billing-report-card-listing', [BillingReportController::class, 'BillingReportCardListing'])->name('billing-report-card-listing');
    Route::get('admin-render-card-listing-partial-views',[BillingReportController::class,'renderCardPartialViews'])->name('admin-render-card-listing-partial-views');
    Route::get('/admin-card-listing-advance-partial',[BillingReportController::class,'partialAdvanceCardListing'])->name('admin-card-listing-advance-partial');
    Route::get('admin-card-listing-delivery-partial',[BillingReportController::class,'partialDeliveryCardListing'])->name('admin-card-listing-delivery-partial');
    Route::get('admin-card-listing-credit-partial',[BillingReportController::class,'partialCreditCardListing'])->name('admin-card-listing-credit-partial');
    
    #Upi Listing
    Route::get('billing-report-upi-listing',[BillingReportController::class,'BillingReportUpiListing'])->name('billing-report-upi-listing');
    Route::get('admin-render-upi-listing-partial-views',[BillingReportController::class,'renderUpiPartialViews'])->name('admin-render-upi-listing-partial-views');
    Route::get('/admin-upi-listing-advance-partial',[BillingReportController::class,'partialAdvanceUpiListing'])->name('admin-upi-listing-advance-partial');
    Route::get('admin-upi-listing-delivery-partial',[BillingReportController::class,'partialDeliveryUpiListing'])->name('admin-upi-listing-delivery-partial');
    Route::get('admin-upi-listing-credit-partial',[BillingReportController::class,'partialCreditUpiListing'])->name('admin-upi-listing-credit-partial');

    //pdf
    Route::get('generate-bill-dashboard-pdf',[BillingReportController::class,'generateDashboardPdf'])->name('generate-bill-dashboard-pdf');
    Route::get('generate-cash-listing-pdf',[BillingReportController::class,'generateCashListingPdf'])->name('generate-cash-listing-pdf');
    Route::get('generate-card-listing-pdf',[BillingReportController::class,'generateCardListingPdf'])->name('generate-card-listing-pdf');
    Route::get('generate-upi-listing-pdf',[BillingReportController::class,'generateUpiListingPdf'])->name('generate-upi-listing-pdf');
});

Route::prefix('billing')->middleware(['auth:web', 'role:Billing'])->group(function () {

    Route::get('/profile', [AdminController::class, 'AdminProfile'])->name('profile');
    Route::post('/update-user-profile',[UserProfileController::class,'updateUserProfile'])->name('update-user-profile');

    #Outstanding 
    Route::get('get-outstanding',[OrderHistoryController::class,'getOustandingBreakup'])->name('get-outstanding');
    #Advance Customer
    Route::get('/advance-customer', [AdvanceCustomerController::class, 'AdvanceCustomer'])->name('advance-customer');
    Route::get('advance-customer-order-list/{id}',[AdvanceCustomerController::class,'advanceCustomerOrderList'])->name('advance-customer-order-list');
    Route::get('/advance-customer-details/{id}', [AdvanceCustomerController::class, 'AdvanceCustomerDetails'])->name('advance-customer-details');
    Route::get('/billing-history/{id}', [AdvanceCustomerController::class, 'BillingHistory'])->name('billing-history');
    Route::get('/credit-bill/{id}', [AdvanceCustomerController::class, 'CreditBill'])->name('credit-bill');
    Route::get('/credit-bill-history-list/{id}', [AdvanceCustomerController::class, 'CreditBillHistoryList'])->name('credit-bill-history-list');
    Route::get('check-credit-coupon',[AdvanceCustomerController::class,'checkCreditCoupon'])->name('check-credit-coupon');
    Route::get('submit-advance-payment',[AdvanceCustomerController::class,'advanceRecieved'])->name('submit-advance-payment');

    #credit list
    Route::get('/credit-list', [CreditListController::class, 'CreditList'])->name('credit-list');
    Route::get('credit-list-fabric-order',[CreditListController::class,'fabricOrderCreditList'])->name('credit-list-fabric-order');
    Route::get('render-credit-list-partial-view',[CreditListController::class,'renderCreditLists'])->name('render-credit-list-partial-view');

    # order history
    Route::get('/order-history/{id}',[OrderHistoryController::class,'OrderHistory'])->name('order-history');

    # all customers
    Route::get('/all-customer', [AllCustomersController::class, 'AllCustomer'])->name('all-customer');
    Route::get('/customer-order-list/{id}', [AllCustomersController::class,'CustomerOrderList'])->name('customer-order-list');
    Route::get('/order-history-details/{id}', [AllCustomersController::class,'OrderHistoryDetails'])->name('order-history-details');
    Route::get('submit-advance-payment-again',[AllCustomersController::class,'advanceRecieved'])->name('submit-advance-payment-again');

    #Delivery Customers
    Route::get('/delivery-customer', [DeliveryCustomerController::class, 'DeliveryCustomer'])->name('delivery-customer');
    Route::get('/delivery-customer-order-list/{id}', [DeliveryCustomerController::class, 'DeliveryCustomerOrderList'])->name('delivery-customer-order-list');
    Route::get('/delivery-customer-details/{id}', [DeliveryCustomerController::class, 'DeliveryCustomerDetails'])->name('delivery-customer-details');
    Route::get('submit-delivery-payment',[DeliveryCustomerController::class,'DeliveryAmountRecieved'])->name('submit-delivery-payment');
    Route::get('make-process-complete',[DeliveryCustomerController::class,'makeProcessComplete'])->name('make-process-complete');

    #Billing daashboard
    Route::get('/dashboard', [BillingDashboardController::class, 'Dashboard'])->name('dashboard');
    Route::get('get-petty-cash-list',[BillingDashboardController::class,'showPettyCashList'])->name('get-petty-cash-list');
    Route::post('add-petty-cash',[BillingDashboardController::class,'addPettyCash'])->name('add-petty-cash');
    Route::get('get-petty-cash',[BillingDashboardController::class,'getPettyCashData'])->name('get-petty-cash');
    Route::post('update-petty-cash/{id}',[BillingDashboardController::class,'updatePettyCash'])->name('update-petty-cash');
    #Cash Listing
    Route::get('/cash-listing', [BillingDashboardController::class, 'CashListing'])->name('cash-listing');
    Route::get('/cash-listing-advance-partial',[BillingDashboardController::class,'partialAdvanceCashListing'])->name('cash-listing-advance-partial');
    Route::get('cash-listing-delivery-partial',[BillingDashboardController::class,'partialDeliveryCashListing'])->name('cash-listing-delivery-partial');
    Route::get('cash-listing-credit-partial',[BillingDashboardController::class,'partialCreditCashListing'])->name('cash-listing-credit-partial');
    Route::get('render-cash-listing-partial-views',[BillingDashboardController::class,'renderCashPartialViews'])->name('render-cash-listing-partial-views');
    
    #Card Listing 
    Route::get('card-listing',[BillingDashboardController::class,'cardListing'])->name('card-listing');
    Route::get('render-card-listing-partial-views',[BillingDashboardController::class,'renderCardPartialViews'])->name('render-card-listing-partial-views');
    Route::get('/card-listing-advance-partial',[BillingDashboardController::class,'partialAdvanceCardListing'])->name('card-listing-advance-partial');
    Route::get('card-listing-delivery-partial',[BillingDashboardController::class,'partialDeliveryCardListing'])->name('card-listing-delivery-partial');
    Route::get('card-listing-credit-partial',[BillingDashboardController::class,'partialCreditCardListing'])->name('card-listing-credit-partial');

    #Upi Listing
    Route::get('upi-listing',[BillingDashboardController::class,'upiListing'])->name('upi-listing');
    Route::get('render-upi-listing-partial-views',[BillingDashboardController::class,'renderUpiPartialViews'])->name('render-upi-listing-partial-views');
    Route::get('/upi-listing-advance-partial',[BillingDashboardController::class,'partialAdvanceUpiListing'])->name('upi-listing-advance-partial');
    Route::get('upi-listing-delivery-partial',[BillingDashboardController::class,'partialDeliveryUpiListing'])->name('upi-listing-delivery-partial');
    Route::get('upi-listing-credit-partial',[BillingDashboardController::class,'partialCreditUpiListing'])->name('upi-listing-credit-partial');


    #Fabric selling
    Route::get('/fabric-selling', [BillingFabricSellingController::class, 'FabricSelling'])->name('fabric-selling');
    Route::get('/fabric-selling-details/{id}', [BillingFabricSellingController::class, 'FabricSellingDetails'])->name('fabric-selling-details');
    Route::get('fabric-selling-payment',[BillingFabricSellingController::class,'fabricSellingPaymentRecieved'])->name('fabric-selling-payment');
    Route::get('fabric-selling-bill-history/{id}',[BillingFabricSellingController::class,'getBillHistory'])->name('fabric-selling-bill-history');
    Route::get('render-fabric-bill-pdf-view',[BillingFabricSellingController::class,'getFabricSellingBill'])->name('render-fabric-bill-pdf-view');
    
    Route::get('/customer-order-details', [BillingController::class, 'CustomerOrderDetails'])->name('customer-order-details');

    Route::get('submit-credit-bill-payment',[AdvanceCustomerController::class,'payCreditBill'])->name('submit-credit-bill-payment');

    Route::get('render-bill-partial-view',[AdvanceCustomerController::class,'renderBillPartialView'])->name('render-bill-partial-view');
    Route::get('render-credit-bill-partial-view',[AdvanceCustomerController::class,'renderCreditBillPartialView'])->name('render-credit-bill-partial-view');
    Route::get('fabric/credit-bill/{id}',[AdvanceCustomerController::class,'fabricCreditBill'])->name('billing/fabric/credit-bill');
    Route::get('fabric-selling-credit-bill-history-list/{id}',[AdvanceCustomerController::class,'fsCreditBillHistoryList'])->name('fabric-selling-credit-bill-history-list');
    Route::get('submit-fabric-credit-bill-payment',[AdvanceCustomerController::class,'submitFabricCreditBill'])->name('submit-fabric-credit-bill-payment');
    Route::get('render-bill-pdf-view',[AdvanceCustomerController::class,'billPdfView'])->name('render-bill-pdf-view');

});

Route::fallback(function() {
    return view('errors.404');
});


