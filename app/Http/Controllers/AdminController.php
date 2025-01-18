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
        return redirect()->back()->withErrors(['error' => 'Something went wrong']);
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
        return redirect()->back()->withErrors(['error' => 'Something went wrong']);
     }
    }
    public function vendor(Request $request)
    {
        return view('Admin.vendor');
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
    public function orders()
    {
        return view('Admin.orders');
    }
    public function garment()
    {
        return view('Admin.garment');
    }
    public function customer()
    {
        return view('Admin.customer');
    }
    public function customerAllOrder()
    {
        return view('Admin.customer-all-order');
    }
    public function customerProfileEdit()
    {
        return view('Admin.customer-profile-edit');
    }
    public function customerViewOrderDetail()
    {
        return view('Admin.customer-view-order-detail');
    }
    public function customerEditOrderDetail()
    {
        return view('Admin.customer-edit-order-detail');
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
}
