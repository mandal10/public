<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Inventory;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\Contracts\DataTable;
use Yajra\DataTables\Facades\DataTables;

class AdminController extends Controller
{
    //Bind Inventory Model
    protected $inventory;

    // Bind Vendor Model
    protected $vendor;

    // Bind Customer Model
    protected $customer;

    public function __construct(Inventory $inventory,Vendor $vendor,Customer $customer)
    {
        $this->inventory = $inventory;
        $this->vendor    = $vendor;
        $this->customer  = $customer;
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
     }catch(\Exception $e)
     {
        Log::channel('errorLog')->error('Error: ' . $e->getMessage().'At line:'.$e->getLine());
        $notification = [
         'message'    => 'An error occurred. Please try again later.',
         'alert-type' => 'error'
        ];
         return redirect()->back()->withErrors($notification);
     }
    }
    public function AdminProfile()
    {
        try{
            $user = Auth::user();
            return view('Admin.admin-profile')->with([
                'user' => $user
            ]);
     }catch(\Exception $e)
     {
        Log::channel('errorLog')->error('Error: ' . $e->getMessage().'At line:'.$e->getLine());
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
        $vendor = $this->vendor->select('id','slug', 'company_name','gstin','address','created_at', 'status');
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
    }catch(\Exception $e)
        {
            Log::channel('errorLog')->error('Error: ' . $e->getMessage().'At line:'.$e->getLine());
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
            $inventory = $this->inventory->with('vendor')->select('id','slug','mfid','article_no','created_at','vendor_id','qty');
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
        }catch(\Exception $e)
            {
                Log::channel('errorLog')->error('Error: ' . $e->getMessage().'At line:'.$e->getLine());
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
           $inventorRecord =  $this->inventory->with('vendor','inventoryStocks')->where('slug',$slug)->first();
           if($inventorRecord)
           {
             return view('Admin.inventory-view')->with(['inventory' => $inventorRecord]);
           }else{
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
                ];
                return redirect()->back()->with($notification);
           } 
        }catch(\Exception $e){
            Log::channel('errorLog')->error('Error: ' . $e->getMessage().'At line:'.$e->getLine());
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
            $inventorRecord =  $this->inventory->with('vendor')->where('slug',$slug)->first();
            if($inventorRecord)
            {
                return view('Admin.inventory-edit')->with(['inventory' => $inventorRecord]);
            }else{
             $notification = [
                 'message'    => 'An error occurred. Please try again later.',
                 'alert-type' => 'error'
                 ];
                 return redirect()->back()->with($notification);
            } 
         }catch(\Exception $e){
             Log::channel('errorLog')->error('Error: ' . $e->getMessage().'At line:'.$e->getLine());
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
            $customer = $this->customer->select('id','slug','avtar','name','customer_id','contact','created_at');
            if ($request->ajax()) {
                dd("here we are");
                $customers = DataTables::of($customer)
                ->addColumn ('action',function($row){
                    return '<div class="table_view_icon">
                                <a class="view_icon_table" href="' . route('customer-all-order') . '">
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
        }catch(\Exception $e){
            Log::channel('errorLog')->error('Error: ' . $e->getMessage().'At line:'.$e->getLine());
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
   
    }
    public function customerAllOrder()
    {
        return view('Admin.Customers.customer-all-order');
    }
    public function customerProfileEdit()
    {
        return view('Admin.Customers.customer-profile-edit');
    }
    public function customerViewOrderDetail()
    {
        return view('Admin.Customers.customer-view-order-detail');
    }
    public function customerEditOrderDetail()
    {
        return view('Admin.Customers.customer-edit-order-detail');
    }
    public function users()
    {
        return view('Admin.users');
    }
    public function userAdd()
    {
        return view('Admin.user-add');
    }
    public function userEdit()
    {
        return view('Admin.user-edit');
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
    public function ReportInventory()
    {
        return view('Admin.Reports.inventory-report');
    }
    public function ReportInventoryList()
    {
        return view('Admin.Reports.inventory-report-list');
    }
    public function ReportInventoryFabricList()
    {
        return view('Admin.Reports.inventory-report-fabric-list');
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
    public function Garment()
    {
        return view('Admin.Reports.garment');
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
}
