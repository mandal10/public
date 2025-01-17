<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function login()
    {
        return view('layouts.login');
    }
    public function dashboard()
    {
        return view('Admin.dashboard');
    }
    public function AdminProfile()
    {
        return view('Admin.admin-profile');
    }
    public function vendor()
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
