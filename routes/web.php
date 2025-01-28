<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Api\InventoryController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\Web\CustomerController;
use App\Http\Controllers\Web\GarmentController;
use App\Http\Controllers\Web\InventoryController as WebInventoryController;
use App\Http\Controllers\Web\LoginController;
use App\Http\Controllers\Web\UserProfileController;
use App\Http\Controllers\Web\VendorController;

Route::get('/', [AdminController::class, 'login'])->name('login');
Route::post('/',[LoginController::class,'authenticate'])->name('authenticate');
Route::get('/logout',[LoginController::class,'logout'])->name('logout');

Route::prefix('admin')->middleware(['auth:web', 'role:Admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [AdminController::class, 'AdminProfile'])->name('profile');
    Route::post('/update-user-profile',[UserProfileController::class,'updateUserProfile'])->name('update-user-profile');
    Route::get('/vendor', [AdminController::class, 'vendor'])->name('vendor');
    Route::get('/change-vendor-status',[VendorController::class,'changeVendorStatus'])->name('change-vendor-status');
    Route::get('/inventory', [AdminController::class, 'inventory'])->name('inventory');
    Route::get('/inventory-view/{id}', [AdminController::class, 'inventoryView'])->name('inventory-view');
    Route::get('/inventory-edit/{id}', [AdminController::class, 'inventoryEdit'])->name('inventory-edit');
    Route::get('delete-inventory-image',[WebInventoryController::class,'deleteInventoryImage'])->name('delete-inventory-image');
    Route::post('/inventory-update/{id}', [WebInventoryController::class, 'inventoryUpdate'])->name('inventory-update');
    Route::get('/order', [AdminController::class, 'orders'])->name('order');
    Route::get('/report-garment', [AdminController::class, 'ReportGarment'])->name('report-garment');
    Route::get('/customer', [AdminController::class, 'customer'])->name('customer');
    Route::get('/customer-all-order/{id}', [AdminController::class, 'customerAllOrder'])->name('customer-all-order');
    Route::get('/customer-profile/{id}', [AdminController::class, 'customerProfileEdit'])->name('customer-profile');
    Route::post('/update-customer-profile/{id}',[CustomerController::class,'updateCustomerController'])->name('updateCustomer');
    Route::get('/customer-view-order-detail/{id}', [AdminController::class, 'customerViewOrderDetail'])->name('customer-view-order-detail');
    Route::get('/customer-edit-order-detail/{id}', [AdminController::class, 'customerEditOrderDetail'])->name('customer-edit-order-detail');
    
    Route::get('/user', [AdminController::class, 'users'])->name('user');
    Route::get('/user-add', [AdminController::class, 'userAdd'])->name('user-add');
    Route::post('user-create',[UserProfileController::class,'storeUser'])->name('user-create');
    Route::get('/change-user-status',[UserProfileController::class,'changeUserStatus'])->name('change-user-status');
    Route::get('/user-edit/{id}', [AdminController::class, 'userEdit'])->name('user-edit');
    Route::post('update-user/{id}',[UserProfileController::class,'updateUser'])->name('update-user');
    Route::get('change-user-status',[UserProfileController::class,'changeUserStatus'])->name('change-user-status');
    Route::get('/order', [AdminController::class, 'orders'])->name('order');
    Route::get('/running-order-view', [AdminController::class, 'RunningOrdersView'])->name('running-order-view');
    Route::get('/running-order-edit', [AdminController::class, 'RunningOrdersEdit'])->name('running-order-edit');
    Route::get('/complete-order-view', [AdminController::class, 'CompleteOrdersView'])->name('complete-order-view');
    Route::get('/complete-order-edit', [AdminController::class, 'CompleteOrdersEdit'])->name('complete-order-edit');
    Route::get('/inventory-report', [AdminController::class, 'ReportInventory'])->name('inventory-report');
    Route::get('/inventory-report-list/{id}', [AdminController::class, 'ReportInventoryList'])->name('inventory-report-list');
    Route::post('/inventory-report-list/{id}', [AdminController::class, 'ReportInventoryList'])->name('inventory-report-list');
    Route::get('/inventory-report-fabric-list', [AdminController::class, 'ReportInventoryFabricList'])->name('inventory-report-fabric-list');
    Route::get('/salesman-report', [AdminController::class, 'SalesmanReport'])->name('salesman-report');
    Route::get('/salesman-report-list', [AdminController::class, 'SalesmanReportList'])->name('salesman-report-list');
    Route::get('/salesman-incentive', [AdminController::class, 'SalesmanIncentiveReport'])->name('salesman-incentive');
    Route::get('/salesman-incentive-list', [AdminController::class, 'SalesmanIncentiveReportList'])->name('salesman-incentive-list');
    Route::get('/pattern-cutter', [AdminController::class, 'PatternCutter'])->name('pattern-cutter');
    Route::get('/pattern-cutter-complete-list', [AdminController::class, 'PatternCutterCompleteList'])->name('pattern-cutter-complete-list');
    Route::get('/pattern-cutter-panding-list', [AdminController::class, 'PatternCutterPandingList'])->name('pattern-cutter-panding-list');
    Route::get('/factory-head', [AdminController::class, 'FactoryHead'])->name('factory-head');
    Route::get('/factory-head-tailor-report', [AdminController::class, 'FactoryHeadTailor'])->name('factory-head-tailor-report');
    Route::get('/factory-head-alteration-report', [AdminController::class, 'FactoryHeadAlteration'])->name('factory-head-alteration-report');
    Route::get('/inhouse', [AdminController::class, 'Inhouse'])->name('inhouse');
    Route::get('/inhouse-non-expiry-view', [AdminController::class, 'InhouseNonExpiryView'])->name('inhouse-non-expiry-view');
    Route::get('/inhouse-expiry-view', [AdminController::class, 'InhouseExpiryView'])->name('inhouse-expiry-view');
    Route::get('/delayed-order', [AdminController::class, 'DelayedOrder'])->name('delayed-order');
    Route::get('/delayed-order-view', [AdminController::class, 'DelayedOrderView'])->name('delayed-order-view');
    Route::get('/item-track-report', [AdminController::class, 'ItemTrackReport'])->name('item-track-report');
    Route::get('/item-track-report-order-details', [AdminController::class, 'ItemTrackReportOrderDetails'])->name('item-track-report-order-details');
    Route::get('/item-track-report-history', [AdminController::class, 'ItemTrackReportHistory'])->name('item-track-report-history');
    Route::get('/alteration-delayed', [AdminController::class, 'AlterationDelayed'])->name('alteration-delayed');
    Route::get('/billing-report', [AdminController::class, 'BillingReport'])->name('billing-report');
    Route::get('/billing-report-cash-listing', [AdminController::class, 'BillingReportCashListing'])->name('billing-report-cash-listing');
    Route::get('/credit-outstanding', [AdminController::class, 'CreditOutstanding'])->name('credit-outstanding');
    Route::get('/credit-outstanding-details', [AdminController::class, 'CreditOutstandingDetails'])->name('credit-outstanding-details');
    Route::get('/fabric-selling', [AdminController::class, 'FabricSelling'])->name('fabric-selling');
    Route::get('/fabric-selling-view', [AdminController::class, 'FabricSellingView'])->name('fabric-selling-view');
    Route::get('/fabric-selling-bill-history', [AdminController::class, 'FabricSellingBillHistory'])->name('fabric-selling-bill-history');
    Route::get('/enquiry', [AdminController::class, 'Enquiry'])->name('enquiry');
    Route::get('/coupon-code', [AdminController::class, 'CouponCode'])->name('coupon-code');
    Route::get('/coupon-add', [AdminController::class, 'CouponAdd'])->name('coupon-add');
    Route::get('/coupon-edit', [AdminController::class, 'CouponEdit'])->name('coupon-edit');
    Route::get('/coupon-used-list', [AdminController::class, 'CouponUsedList'])->name('coupon-used-list');
    Route::get('/credit-coupon', [AdminController::class, 'CreditCoupon'])->name('credit-coupon');
    Route::get('/credit-coupon-add', [AdminController::class, 'CreditCouponAdd'])->name('credit-coupon-add');
    Route::get('/credit-coupon-edit', [AdminController::class, 'CreditCouponEdit'])->name('credit-coupon-edit');
    Route::get('/garment', [AdminController::class, 'Garment'])->name('garment');
    Route::get('change-garment-status',[GarmentController::class,'changeGarmentStatus'])->name('change-garment-status');
    Route::get('/garment-add', [AdminController::class, 'GarmentAdd'])->name('garment-add');
    Route::post('/store-item',[GarmentController::class,'storeItem'])->name('store-item');
    Route::get('/garment-edit/{id}', [AdminController::class, 'GarmentEdit'])->name('garment-edit');
    Route::post('update-item/{id}',[GarmentController::class,'updateGarment'])->name('update-item');
    Route::get('/garment-prep-details', [AdminController::class, 'GarmentPrepDetails'])->name('garment-prep-details');
    Route::get('/add-garment-prep', [AdminController::class, 'AddGarmentPrep'])->name('add-garment-prep');
    Route::get('/edit-garment-prep', [AdminController::class, 'EditGarmentPrep'])->name('edit-garment-prep');
    Route::get('/measurement', [AdminController::class, 'Measurement'])->name('measurement');
    Route::get('/add-measurement', [AdminController::class, 'AddMeasurement'])->name('add-measurement');
    Route::get('/edit-measurement', [AdminController::class, 'EditMeasurement'])->name('edit-measurement');
    Route::get('/tailor-list', [AdminController::class, 'TailorList'])->name('tailor-list');
});

Route::prefix('billing')->middleware(['auth:web', 'role:Billing'])->group(function () {
    Route::get('/dashboard', [BillingController::class, 'Dashboard'])->name('dashboard');
    Route::get('/cash-listing', [BillingController::class, 'CashListing'])->name('cash-listing');
    Route::get('/advance-customer', [BillingController::class, 'AdvanceCustomer'])->name('advance-customer');
});


