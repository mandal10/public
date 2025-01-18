<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\Contracts\DataTable;
use Yajra\DataTables\Facades\DataTables;

class AdminController extends Controller
{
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
        $vendor = Vendor::select('id','slug', 'company_name','gstin','address','created_at', 'status');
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
            return redirect()->back()->withErrors($notification);
        }
    }
    public function inventory()
    {
        return view('Admin.inventory');
    }
    public function inventoryView()
    {
        return view('Admin.inventory-view');
    }
    public function inventoryEdit()
    {
        return view('Admin.inventory-edit');
    }
   
    public function garment()
    {
        return view('Admin.garment');
    }
    public function customer()
    {
        return view('Admin.Customers.customer');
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
}
