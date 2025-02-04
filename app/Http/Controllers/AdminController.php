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

    # Bind Inventory Model
    protected $inventory;

    # Bind Vendor Model
    protected $vendor;

    # Bind Customer Model
    protected $customer;

    # Bind User Model
    protected $user;

    # Bind User Model
    protected $role;

    # Bind User AuthInfo service
    protected $authinfo;

    # Bind LogServices
    protected $logServices;

    # Bind Item Model
     protected $item;

    # Bind UploadImage service
    protected $upload;

    # Bind Order model
    protected $order;
 
    # Bind Order Detail model
    protected $tailor;
    
    # Bind Order Detail model
    protected $orderDetail;

    # Bind Order Detail model
    protected $garmentPrepTime;

    # Bind Order Detail model
    protected $measurementTime;

    # Bind Order measurement model
    protected $measure;

    # Bind Enquiry model
    protected $enquiry;

    # Bind Inventory History model
    protected $inventoryHistory;

    #Bind Freight Amount Model
    protected $freightAmount;

    # Bind Controller Name
    protected $controller = "AdminController";

    public function __construct(Inventory $inventory,Vendor $vendor,Customer $customer,User $user,
                                        Role $role,AuthInfo $authInfo,LogServices $logServices,Item $item,
                                        UploadImage $upload,Order $order,OrderDetail $orderDetail,Tailor $tailor,
                                        GarmentPreparationTime $garmentPrepTime,Measurment $measure,
                                        MeasurmentTime $measurementTime,InventoryHistory $inventoryHistory,
                                        Enquiry $enquiry,FreightAmount $freightAmount,
                                        )
    {
        $this->inventory        = $inventory;
        $this->vendor           = $vendor;
        $this->customer         = $customer;
        $this->user             = $user;
        $this->role             = $role;
        $this->authinfo         = $authInfo;
        $this->logServices      = $logServices;
        $this->item             = $item;
        $this->upload           = $upload;
        $this->order            = $order;
        $this->orderDetail      = $orderDetail;
        $this->tailor           = $tailor;
        $this->garmentPrepTime  = $garmentPrepTime;
        $this->measurementTime  = $measurementTime;
        $this->measure          = $measure;
        $this->enquiry          = $enquiry;
        $this->inventoryHistory = $inventoryHistory;
        $this->freightAmount    = $freightAmount;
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
    public function vendor(Request $request)
    {
        try{
        $vendor = $this->vendor->select('id','slug', 'company_name','gstin','address','created_at', 'status')->orderBy('id','DESC');
        if ($request->ajax()) {
            $vendors = DataTables::of($vendor)
                ->addColumn('status', function($row) {
                 return '<label class="switch_togal">
                                    <input class="switch_togal_input" type="checkbox" '.($row->status ? 'checked' : '').' data-id="'.$row->slug.'"  data-on="Active" data-off="Not Active" data-onstyle="success" data-offstyle="danger" onclick="changeStatus(\''.$row->slug.'\')">
                                    <span class="slider_togal round"></span>
                                </label>';
                })
                ->rawColumns(['status'])
                ->make(true);
            return $vendors;
        }
        return view('Admin.vendor')->with(['vendor' => $vendor->get()]);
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
    public function inventory(Request $request)
    {
        try{
            $inventory = $this->inventory->with('vendor')->select('id','slug','mfid','article_no','created_at','vendor_id','qty')->orderBy('id','DESC');
            if ($request->ajax()) {
                $inventories = DataTables::of($inventory)
                ->addColumn ('action',function($row){
                    return '<div class="table_view_icon">
                                <a class="view_icon_table" href="' . route('inventory-view', ['id' => $row->slug]) . '">
                                    <img src="' . url('/assets/images/view-icon.svg') . '" alt="view-icon">
                                </a>
                                <a href="' . route('inventory-edit', ['id' => $row->slug]) . '">
                                    <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                </a>
                            </div>
                        ';
                })
                ->rawColumns(['action'])
                    ->make(true);
                return $inventories;
            }
            return view('Admin.inventory')->with(['inventory' => $inventory->get()]);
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
    public function inventoryView(Request $request,$slug)
    {
        try{
           $inventorRecord =  $this->inventory->with('vendor','inventoryStocks','getItem')->where('slug',$slug)->first();
           if (!$inventorRecord) {
                return redirect()->back()->with([
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error',
                ]);
            }
        return view('Admin.inventory-view')->with(['inventory' => $inventorRecord]);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
            $notification = [
            'message'    => 'An error occurred. Please try again later.',
            'alert-type' => 'error'
            ];
            return redirect()->back()->withErrors($notification);
        }
    }
    public function inventoryEdit(Request $request,$slug)
    {
        try{
            $inventorRecord =  $this->inventory->with('vendor','getItem')->where('slug',$slug)->first();
            $getItems       =  $this->item->get();
            if($inventorRecord)
            {
                return view('Admin.inventory-edit')->with(['inventory' => $inventorRecord,'items' => $getItems]);
            }else{
             $notification = [
                 'message'    => 'An error occurred. Please try again later.',
                 'alert-type' => 'error'
                 ];
                 return redirect()->back()->with($notification);
            } 
         }catch(\Throwable $e){
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
             $notification = [
             'message'    => 'An error occurred. Please try again later.',
             'alert-type' => 'error'
             ];
             return redirect()->back()->with($notification);
         }
    }
   
    public function customer(Request $request)
    {
        try{
            $customer = $this->customer->select('id','slug','avtar','name','customer_id','contact','created_at')->orderBy('id','DESC');
            if ($request->ajax()) {
                $customers = DataTables::of($customer)
                ->editColumn('avtar', function($row) {
                    if(!empty($row->avtar))
                    {
                        $avatarUrl = $this->imageBaseurl.$row->avtar;
                        return $avatarUrl;
                    }else{
                        return false;
                    }
                })
                ->addColumn ('action',function($row){
                    return '<div class="table_view_icon">
                                <a class="view_icon_table" href="' . route('customer-all-order', ['id' => $row->slug]) . '">
                                    <img src="' . url('/assets/images/view-icon.svg') . '" alt="view-icon">
                                </a>
                                <a href="' . route('customer-profile', ['id' => $row->slug]) . '">
                                    <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                </a>
                            </div>
                        ';
                })
                ->rawColumns(['action'])
                    ->make(true);
                return $customers;
            }
            return view('Admin.Customers.customer')->with(['customers' => $customer->get()]);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
   
    }
    public function customerAllOrder($slug,Request $request)
    {
        try{
            $customer              = $this->customer->whereSlug($slug)->first(); 
            $customerWithAllOrders = $this->order->with('salesman')->where(['customer_id' => $customer->id]);
            if ($request->ajax()) {
                $customerWithAllOrders = DataTables::of($customerWithAllOrders)
                    ->addColumn ('due_amount',function($row){
                        return $row->total_payment - $row->advance_payment;
                    })
                    ->addColumn ('action',function($row){
                        return '<div class="table_view_icon">
                                    <a class="view_icon_table" href="' . route('customer-view-order-detail', ['id' => $row->slug]) . '">
                                        <img src="' . url('/assets/images/view-icon.svg') . '" alt="view-icon">
                                    </a>
                                    <a href="' . route('customer-edit-order-detail', ['id' => $row->slug]) . '">
                                        <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                    </a>
                                </div>
                            ';
                    })
                    ->with([
                        'customerName'  => $customer->name,
                    ])
                    ->rawColumns(['action','due_amount'])
                        ->make(true);
                    return $customerWithAllOrders;
            }        
            return view('Admin.Customers.customer-all-order')->with(['customerAllOrders' => $customerWithAllOrders->get()]);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    public function customerProfileEdit(Request $request,$slug)
    {
       try{
            $customer = $this->customer->firstWhere(['slug'=> $slug]);
            if(!$customer)
            {
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                    ];
                    return redirect()->back()->with($notification);
            }
            return view('Admin.Customers.customer-profile-edit')->with(['customer' => $customer]);
         }catch(\Throwable $e){
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
             $notification = [
             'message'    => 'An error occurred. Please try again later.',
             'alert-type' => 'error'
             ];
             return redirect()->back()->with($notification);
         }
    }
    public function customerViewOrderDetail($slug)
    {
        try{
            $data = $this->getCustomerOrderData($slug);
            return view('Admin.Customers.customer-view-order-detail')->with($data);
         }catch(\Throwable $e){
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
             $notification = [
             'message'    => 'An error occurred. Please try again later.',
             'alert-type' => 'error'
             ];
             return redirect()->back()->with($notification);
         }
    }
    public function customerEditOrderDetail(Request $request,$slug)
    {
        try{
             $data = $this->getCustomerOrderData($slug);
            return view('Admin.Customers.customer-edit-order-detail')
                          ->with($data);
         }catch(\Throwable $e){
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
             $notification = [
             'message'    => 'An error occurred. Please try again later.',
             'alert-type' => 'error'
             ];
             return redirect()->back()->with($notification);
         }
    }
    public function users(Request $request)
    {
        try{
            $user = $this->user->with('role')->where('role_id','!=',$this->authinfo->getUserRoleId())->select('id','slug', 'username','contact','role_id','status')->orderBy('id','DESC');
            if ($request->ajax()) {
                $users = DataTables::of($user)
                    ->addColumn('status', function($row) {
                     return '<label class="switch_togal">
                                        <input class="switch_togal_input" type="checkbox" '.($row->status ? 'checked' : '').' data-id="'.$row->slug.'"  data-on="Active" data-off="Not Active" data-onstyle="success" data-offstyle="danger" onclick="changeStatus(\''.$row->slug.'\')">
                                        <span class="slider_togal round"></span>
                                    </label>';
                    })
                    ->addColumn ('action',function($row){
                        return '<div class="table_view_icon">
                                    <a href="' . route('user-edit', ['id' => $row->slug]) . '">
                                        <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                    </a>
                                </div>
                            ';
                    })
                    ->rawColumns(['status','action'])
                    ->make(true);
                return $users;
            }
            return view('Admin.users')->with(['users' => $user->get()]);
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
    public function userAdd()
    {
        try{
            $roleData = $this->role->where('id','!=',$this->authinfo->getUserRoleId())->select('id','name')->get();
            if($roleData)
            {
                return view('Admin.user-add')->with(['roles' => $roleData]);
            }else{
                $notification = [
                    'message'    => 'An error occurred. Role not found.',
                    'alert-type' => 'error'
                    ];
                    return redirect()->back()->with($notification);
            }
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
    public function userEdit($slug)
    {
        try{
            $roleData = $this->role->where('id','!=',$this->authinfo->getUserRoleId())->select('id','name')->get();
            $user     = $this->user->with('role')->where('slug',$slug)->first();
            if($roleData && $user)
            {
                return view('Admin.user-edit')->with(['roles' => $roleData,'user' => $user]);
            }else{
                $notification = [
                    'message'    => 'An error occurred. user not found.',
                    'alert-type' => 'error'
                    ];
                    return redirect()->back()->with($notification);
            }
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
    public function orders()
    {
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
    public function ReportInventory(Request $request)
    {
        try{
            $items = $this->item->withSum('inventories as total_qty', 'qty')
                                ->withSum('inventories as stock_amount_value','total_price')
                                ->withCount('inventories as total_count');
                if ($request->ajax()) {
                $inventoryReport = DataTables::of($items)
                ->addColumn ('action',function($row){
                return '<div class="table_view_icon">
                            <a class="view_icon_table" href="' . route('inventory-report-list', ['id' => $row->slug]) . '">
                                <img src="' . url('/assets/images/view-icon.svg') . '" alt="view-icon">
                            </a>
                        </div>
                    ';
                })
                ->rawColumns(['action'])
                    ->make(true);
                    return $inventoryReport;
                }
            return view('Admin.Reports.inventory-report')->with(['items' => $items->get()]);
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
    public function ReportInventoryList(Request $request,$slug)
    {
        try{
            $getItem               = $this->item->whereSlug($slug)->select('id','name')->first();
            $getAllInventoryRecord = $this->inventory->with('vendor')->withSum('inventoryStocks as total_qty', 'qty')->where('item_id', $getItem->id);
                if(isset($request->fromDate) && isset($request->toDate))
                {   
                    $getAllInventoryRecord = $getAllInventoryRecord->whereBetween('created_at', [$request->fromDate, $request->toDate]);
                }
                if ($request->ajax()) {
                $inventoryReport = DataTables::of($getAllInventoryRecord)
                ->addColumn ('action',function($row){
                return '<div class="table_view_icon">
                            <a class="view_icon_table" href="' . route('inventory-report-fabric-list', ['id' => $row->slug]) . '">
                                <img src="' . url('/assets/images/view-icon.svg') . '" alt="view-icon">
                            </a>
                        </div>';
                })
                ->with(['item_name' => isset($getItem) ? $getItem->name : 'Item'])
                ->rawColumns(['action'])
                    ->make(true);
                    return $inventoryReport;
                }
                return view('Admin.Reports.inventory-report-list')->with(['inventoryRecord' => $getAllInventoryRecord->get()]);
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
    public function ReportInventoryFabricList($slug,Request $request)
    {
        try{
            $inventory          = $this->inventory->with('item')->firstWhere(['slug' => $slug]);
            $inventoryHistories = $this->inventoryHistory->where(['inventory_id' => $inventory->id])->get();
                if ($request->ajax()) {
                $inventoryReport = DataTables::of($inventoryHistories)
                ->editColumn('in_date',function($row){
                    if(isset($row->in_date) && $row->in_date != '')
                    {
                        return $row->in_date;
                    }else{
                        return "-----";
                    }
                })->editColumn('out_date',function($row){
                    if(isset($row->out_date) && $row->out_date != '')
                    {
                        return $row->out_date;
                    }else{
                        return "-----";
                    }
                })
                ->with(['back_slug' => $inventory->item->slug,'fabric_id' => $inventory->article_no,'item_name' => $inventory->item->name])
                ->rawColumns(['action','out_date','in_date'])
                    ->make(true);
                    return $inventoryReport;
                }
                return view('Admin.Reports.inventory-report-fabric-list');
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
    public function Enquiry(Request $request)
    {
        try{
               $enquiries             = $this->enquiry->with('getUser');
                if ($request->ajax()) {
                    $enquiryData = DataTables::of($enquiries)
                    ->addColumn ('user_name',function($row){
                    return $row->getUser->name;
                })
                ->addColumn ('user_role',function($row){
                   $roleData = $this->role->where(['id'=> $row->getUser->role_id])->first();
                   return $roleData->name;
                  })
                  ->editColumn('status', function($row) {
                    if ($row->status == 0) {
                        return '<p class="panding_status">Pending</p>';
                    } else {
                        return '<p class="paid_status">Paid</p>';
                    }
                })
                ->editColumn('enq_photo', function($row) {
                    if (isset($row->enq_photo) && !empty($row->enq_photo)) {
                        $images = json_decode($row->enq_photo, true);
                        $imageHtml = '<div class="Trial_Image">';
                        if(sizeof($images) > 0)
                        {
                            foreach ($images as $item) {
                                $imageHtml .= '<img class="Design_Image_td" src="' . $this->imageBaseurl . $item . '" alt="Design Image">';
                            }
                            $imageHtml .= '</div>';
                            return $imageHtml;
                        }else{
                            return "No Images";
                        }
                    } else {
                        return "No Images";
                    }                    
                })
                ->editColumn('enq_audio',function($row){
                    if (isset($row->enq_audio) && !empty($row->enq_audio)) {
                        $audios = json_decode($row->enq_audio, true);
                        $audioHtml = '<div>';
                        if(sizeof($audios) > 0)
                        {
                            foreach ($audios as $item) {
                                $audioHtml .= '<audio id="track"><source src="' . $this->imageBaseurl . $item . '" type="audio/mpeg" /></audio>';
                                $audioHtml .=  '<div id="player-container">
                                                                     <div id="play-pause" class="play">Play</div>
                                                                 </div>';
                            }
                            $audioHtml .= '</div>';
                            return $audioHtml;
                        }else{
                            return "No Voice Notes";                        }
                    } else {
                        return "No Voice Notes";
                    }   
                })
                ->rawColumns(['user_name','user_role','status','enq_photo','enq_audio'])
                    ->make(true);
                    return $enquiryData;
                }
             return view('Admin.enquiry');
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
    public function Garment(Request $request)
    {
        try{
            $garments = $this->item->orderBy('id','DESC');
            if ($request->ajax()) {
                $garments = DataTables::of($garments)
                    ->addColumn('status', function($row) {
                     return '<label class="switch_togal">
                                        <input class="switch_togal_input" type="checkbox" '.($row->status ? 'checked' : '').' data-id="'.$row->slug.'"  data-on="Active" data-off="Not Active" data-onstyle="success" data-offstyle="danger" onclick="changeStatus(\''.$row->slug.'\')">
                                        <span class="slider_togal round"></span>
                                    </label>';
                    })
                    ->addColumn ('action',function($row){
                        return '<div class="table_view_icon">
                                    <a href="' . route('garment-edit', ['id' => $row->slug]) . '">
                                        <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                    </a>
                                </div>';
                    })
                    ->rawColumns(['status','action'])
                    ->make(true);
                return $garments;
            }
            return view('Admin.Settings.garment')->with(['garments' => $garments]);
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
    public function GarmentAdd()
    {
        return view('Admin.Settings.garment-add');
    }
    public function GarmentEdit($slug)
    {
        try{
            $item = $this->item->firstWhere(['slug'=> $slug]);
            if(!$item)
            {
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                    ];
                    return redirect()->back()->with($notification);
            }
           return view('Admin.Settings.garment-edit')->with(['item' => $item]);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
            $notification = [
            'message'    => 'An error occurred. Please try again later.',
            'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    public function GarmentPrepDetails(Request $request)
    {
        try{
            $garmentPrepTimeData = $this->garmentPrepTime->with('getItem')->orderBy('id','DESC');
            if ($request->ajax()) {
                $garmentPrepTimeData = DataTables::of($garmentPrepTimeData) 
                    ->addColumn ('action',function($row){
                        return '<div class="table_view_icon">
                                    <a href="' . route('edit-garment-prep', ['id' => $row->slug]) . '">
                                        <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                    </a>
                                </div>';
                    })
                    ->rawColumns(['action'])
                    ->make(true);
                return $garmentPrepTimeData;
            }
            return view('Admin.Settings.garment-prep-details')->with(['garmentPrepTimeData' => $garmentPrepTimeData]);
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
    public function AddGarmentPrep()
    {
        try{
            $item = $this->item->get();
            if(!$item)
            {
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                    ];
                    return redirect()->back()->with($notification);
            }
            return view('Admin.Settings.add-garment-prep')->with(['items' => $item]);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
            $notification = [
            'message'    => 'An error occurred. Please try again later.',
            'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    public function EditGarmentPrep($slug)
    {
        try{
            $garmentPrep = $this->garmentPrepTime->firstWhere(['slug'=> $slug]);
            $items       = $this->item->get();
            if(!$garmentPrep)
            {
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                    ];
                    return redirect()->back()->with($notification);
            }
            return view('Admin.Settings.edit-garment-prep')->with(['garmentPrep' => $garmentPrep,'items' => $items]);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
            $notification = [
            'message'    => 'An error occurred. Please try again later.',
            'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    public function Measurement(Request $request)
    {
        try{
            $measurementTime = $this->measurementTime->orderBy('id','DESC');
            if ($request->ajax()) {
                $measurementTime = DataTables::of($measurementTime) 
                    ->editColumn('body_type',function($row){
                        return ($row->body_type == "UB") ? "Upper Body" : (($row->body_type == "LB") ? "Lower Body" : "Length");
                    })
                    ->addColumn ('action',function($row){
                        return '<div class="table_view_icon">
                                    <a href="' . route('edit-measurement', ['id' => $row->slug]) . '">
                                        <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                    </a>
                                </div>';
                    })
                    ->rawColumns(['status','action'])
                    ->make(true);
                return $measurementTime;
            }
            return view('Admin.Settings.measurement');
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
    public function AddMeasurement()
    {
        return view('Admin.Settings.add-measurement');
    }
    public function EditMeasurement($slug)
    {
        try{
             $measurementTimeData =  $this->measurementTime->firstWhere(['slug' => $slug]);
             if(!$measurementTimeData)
             {
                 $notification = [
                     'message'    => 'An error occurred. Please try again later.',
                     'alert-type' => 'error'
                     ];
                     return redirect()->back()->with($notification);
             }
            return view('Admin.Settings.edit-measurement')->with(['measurementTimeData' => $measurementTimeData]);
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
    public function TailorList(Request $request)
    {
        try{
            $tailorData = $this->tailor->orderBy('id','DESC');
            if(isset($request->fromDate) && isset($request->toDate))
            {   
                $tailorData = $tailorData->whereBetween('created_at', [$request->fromDate, $request->toDate]);
            }
            if ($request->ajax()) {
                $garments = DataTables::of($tailorData) 
                    ->addColumn('status', function($row) {
                     return '<label class="switch_togal">
                                        <input class="switch_togal_input" type="checkbox" '.($row->status ? 'checked' : '').' data-id="'.$row->slug.'"  data-on="Active" data-off="Not Active" data-onstyle="success" data-offstyle="danger" onclick="changeStatus(\''.$row->slug.'\')">
                                        <span class="slider_togal round"></span>
                                    </label>';
                    })
                    ->addColumn ('action',function($row){
                        return '<div class="table_view_icon">
                                    <a class="view_icon_table" onclick="addExtraAmount(\''.$row->slug.'\',\''.$row->extra_amount.'\')">
                                        <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                    </a>
                                </div>';
                    })
                    ->rawColumns(['status','action'])
                    ->make(true);
                return $garments;
            }
            return view('Admin.Settings.tailor-list');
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

    public function getCustomerOrderData($slug)
    {
        try{
                $order                   = $this->order->withSum('orderDetail as t_stiching_price','stitching_amount')
                                                                                    ->withSum('orderDetail as t_extra_amount','extra_amount')
                                                                                    ->firstWhere(['slug'=> $slug]);     
                $salesman                = $this->user->where(['id'=> $order->added_by])->first();
                $orderDetails            = $this->orderDetail->with('lengthMeasurement')->where(['order_id' => $order->id])->get();
                $measurements            = $this->measure->with('measurementDetail')
                                                                                    ->where('order_id', $order->id)
                                                                                    ->whereIn('measurment_type', [1, 2, 3])
                                                                                    ->get()
                                                                                    ->groupBy('measurment_type'); 
                $allUpperBodyMeasurements = $measurements->get(2); 
                $allLowerBodyMeasurements = $measurements->get(3); 
         

                $allUpperBodyMeasurements = isset($allUpperBodyMeasurements) ? $allUpperBodyMeasurements->first() : null; 

                $upperBodyArray           = isset($allUpperBodyMeasurements) && is_object($allUpperBodyMeasurements) && isset($allUpperBodyMeasurements->measurementDetail) && !empty($allUpperBodyMeasurements->measurementDetail) 
                                                                                        ? $allUpperBodyMeasurements->measurementDetail 
                                                                                        : null;

                $upperBodymeasurement     = isset($upperBodyArray) && !empty($upperBodyArray) 
                                                        ? collect($upperBodyArray)->pluck('value', 'key')->toArray() 
                                                        : [];


                $allLowerBodyMeasurements = isset($allLowerBodyMeasurements) ? $allLowerBodyMeasurements->first() : null;
                $lowerBodyArray           = isset($allLowerBodyMeasurements) && is_object($allLowerBodyMeasurements) && isset($allLowerBodyMeasurements->measurementDetail) && !empty($allLowerBodyMeasurements->measurementDetail) 
                                                                                ? $allLowerBodyMeasurements->measurementDetail 
                                                                                : null;
                $lowerBodymeasurement     = isset($lowerBodyArray) && !empty($lowerBodyArray) 
                                                                            ? collect($lowerBodyArray)->pluck('value', 'key')->toArray() 
                                                                            : [];

                collect($orderDetails)->map(function ($q) {
                                $qrCode       =  $this->upload->qrShow($q->item_qr);
                                $q['qr_code'] =  $qrCode;
                                return $q;
                });
                $customer     = $this->customer->where(['id' => $order->customer_id])->first();
                // dd($orderDetails);
                // $qrCode       =  $this->upload->qrShow($order->slug);
                if(!$order && !$salesman)
                {
                $notification = [
                                'message'    => 'An error occurred. Please try again later.',
                                'alert-type' => 'error'
                                ];
                                return redirect()->back()->with($notification);
                }
                $data = [
                            'upperBodymeasurement'     => isset($upperBodymeasurement) ? $upperBodymeasurement : [],
                            'measurementWithDetails'   => isset($measurements) ? $measurements : '',
                            'lowerBodymeasurement'     => isset($lowerBodymeasurement) ? $lowerBodymeasurement : [],
                            'orderItems'               => isset($orderDetails) ? $orderDetails : [],
                            'salesman'                 => $salesman ,
                            'customer'                 => $customer,
                            'order'                    => $order,
                ];
                return $data;
            }catch(\Throwable $e){
                $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
                $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
                ];
                return redirect()->back()->with($notification);
            }
    }

    /**
     * @method
     * @param
     * @return 
     */
    public function indexHsn(Request $request)
    {
        try{
            $freightAmount = $this->freightAmount->orderBy('id','DESC');
            if ($request->ajax()) {
                $freightHsn = DataTables::of($freightAmount)
                    ->addColumn('status', function($row) {
                    return '<label class="switch_togal">
                                        <input class="switch_togal_input" type="checkbox" '.($row->status ? 'checked' : '').' data-id="'.$row->slug.'"  data-on="Active" data-off="Not Active" data-onstyle="success" data-offstyle="danger" onclick="changeStatus(\''.$row->slug.'\')">
                                        <span class="slider_togal round"></span>
                                    </label>';
                    })
                    ->addColumn ('action',function($row){
                        return '<div class="table_view_icon">
                                    <a href="' . route('edit-freight-hsn', ['id' => $row->slug]) . '">
                                        <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                    </a>
                                </div>';
                    })
                    ->rawColumns(['status','action'])
                    ->make(true);
                return $freightHsn;
            }
           return view('admin.settings.freightHsnIndex');
        }catch(\Throwable $e){
                $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                    ];
                return redirect()->back()->with($notification);
        }
    }
        /**
         * @method helps to get add page of freight hsn
         * @param
         * @return 
         */
        public function addHsn()
        {
            return view('admin.settings.freightHsnAdd');
        }
      /**
     * @method
     * @param
     * @return 
     */
    public function editHsn($slug)
    {
        try{
            $freightHsn = $this->freightAmount->firstWhere('slug',$slug);
            if(!$freightHsn)
            {
                return redirect()->back()->with([
                    'message' => 'freightHsn not found',
                    'alert-type' => 'error'
                ], 404);
            }
            return view('admin.settings.freightHsnEdit')->with(['freightHsn' => $freightHsn]);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
                ];
            return redirect()->back()->with($notification);
    }
    }
}
