<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Enquiry;
use App\Models\FreightAmount;
use App\Models\GarmentPreparationTime;
use App\Models\Inventory;
use App\Models\InventoryHistory;
use App\Models\Item;
use App\Models\Measurment;
use App\Models\MeasurmentTime;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Role;
use App\Models\Tailor;
use App\Models\User;
use App\Models\Vendor;
use App\Services\AuthInfo;
use App\Services\LogServices;
use App\Services\UploadImage;
use App\Trait\StatusTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\Contracts\DataTable;
use Yajra\DataTables\Facades\DataTables;

use function PHPUnit\Framework\isEmpty;

class AdminController extends Controller
{
    use StatusTrait;

    # Bind User Model
    protected $user;

    # Bind User Model
    protected $role;

    # Bind User AuthInfo service
    protected $authinfo;

    # Bind LogServices
    protected $logServices;
 
    # Bind Controller Name
    protected $controller = "AdminController";

    public function __construct(User $user,Role $role,AuthInfo $authInfo,LogServices $logServices)
    {
        $this->user             = $user;
        $this->role             = $role;
        $this->authinfo         = $authInfo;
        $this->logServices      = $logServices;
    }

    public function login()
    {
        return view('layouts.login');
    }
    public function dashboard()
    {
        try{
            $user = Auth::user();
            return view('Admin.dashboard')->with([
                'user' => $user
            ]);
     }catch(\Throwable $e)
     {
        $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
        $notification = [
         'message'    => 'An error occurred. Please try again later.',
         'alert-type' => 'error'
        ];
         return redirect()->back()->with($notification);
     }
    }
    public function AdminProfile()
    {
        try{
            $user = Auth::user();
            return view('Admin.admin-profile')->with([
                'user' => $user
            ]);
     }catch(\Throwable $e)
     {
        $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
        $notification = [
         'message'    => 'An error occurred. Please try again later.',
         'alert-type' => 'error'
        ];
         return redirect()->back()->withErrors($notification);
     }
    }
 
    public function orders(Request $request)
    {
        if($request->ajax())
        {

            dd($request->all());
        }

        // dd("here we are");
        return view('Admin.Orders.orders');
    }
    public function RunningOrdersView()
    {
        return view('Admin.Orders.running-orders-view');
    }
    public function RunningOrdersEdit()
    {
        return view('Admin.Orders.running-orders-edit');
    }
    public function CompleteOrdersView()
    {
        return view('Admin.Orders.complete-order-view');
    }
    public function CompleteOrdersEdit()
    {
        return view('Admin.Orders.complete-order-edit');
    }
  
    public function SalesmanReport()
    {
        return view('Admin.Reports.salesman-report');
    }
    public function SalesmanReportList()
    {
        return view('Admin.Reports.salesman-report-list');
    }
    public function SalesmanIncentiveReport()
    {
        return view('Admin.Reports.salesman-incentive-report');
    }
    public function SalesmanIncentiveReportList()
    {
        return view('Admin.Reports.salesman-incentive-report-list');
    }
    public function ReportGarment()
    {
        return view('Admin.Reports.report-garment');
    }
    public function PatternCutter()
    {
        return view('Admin.Reports.pattern-cutter');
    }
    public function PatternCutterPandingList()
    {
        return view('Admin.Reports.pattern-cutter-panding-list');
    }
    public function PatternCutterCompleteList()
    {
        return view('Admin.Reports.pattern-cutter-complete-list');
    }
    public function FactoryHead()
    {
        return view('Admin.Reports.factory-head');
    }
    public function FactoryHeadTailor()
    {
        return view('Admin.Reports.factory-head-tailor-report');
    }
    public function FactoryHeadAlteration()
    {
        return view('Admin.Reports.factory-head-alteration-report');
    }
    public function Inhouse()
    {
        return view('Admin.Reports.inhouse');
    }
    public function InhouseNonExpiryView()
    {
        return view('Admin.Reports.inhouse-non-expiry-view');
    }
    public function InhouseExpiryView()
    {
        return view('Admin.Reports.inhouse-expiry-view');
    }
    public function DelayedOrder()
    {
        return view('Admin.Reports.delayed-order');
    }
    public function DelayedOrderView()
    {
        return view('Admin.Reports.delayed-order-view');
    }
    public function ItemTrackReport()
    {
        return view('Admin.Reports.item-track-report');
    }
    public function ItemTrackReportOrderDetails()
    {
        return view('Admin.Reports.item-track-report-order-details');
    }
    public function ItemTrackReportHistory()
    {
        return view('Admin.Reports.item-track-report-history');
    }
    public function AlterationDelayed()
    {
        return view('Admin.Reports.alteration-delayed');
    }
    public function BillingReport()
    {
        return view('Admin.Reports.billing-report');
    }
    public function BillingReportCashListing()
    {
        return view('Admin.Reports.billing-report-cash-listing');
    }
    public function CreditOutstanding()
    {
        return view('Admin.Reports.credit-outstanding');
    }
    public function CreditOutstandingDetails()
    {
        return view('Admin.Reports.credit-outstanding-details');
    }
    public function FabricSelling()
    {
        return view('Admin.fabric-selling');
    }
    public function FabricSellingView()
    {
        return view('Admin.fabric-selling-view');
    }
    public function FabricSellingBillHistory()
    {
        return view('Admin.fabric-selling-bill-history');
    }
   
    public function CouponCode()
    {
        return view('Admin.Coupon.coupon-code');
    }
    public function CouponAdd()
    {
        return view('Admin.Coupon.coupon-add');
    }
    public function CouponEdit()
    {
        return view('Admin.Coupon.coupon-edit');
    }
    public function CouponUsedList()
    {
        return view('Admin.Coupon.coupon-used-list');
    }
    public function CreditCoupon()
    {
        return view('Admin.Coupon.credit-coupon');
    }
    public function CreditCouponAdd()
    {
        return view('Admin.Coupon.credit-coupon-add');
    }
    public function CreditCouponEdit()
    {
        return view('Admin.Coupon.credit-coupon-edit');
    }
   
}
