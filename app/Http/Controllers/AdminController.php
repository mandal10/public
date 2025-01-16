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
    public function profile()
    {
        return view('Admin.profile');
    }
    public function inventory()
    {
        return view('Admin.inventory');
    }
    public function inventoryView()
    {
        return view('Admin.inventoryView');
    }
    public function inventoryEdit()
    {
        return view('Admin.inventoryEdit');
    }
    public function orders()
    {
        return view('Admin.orders');
    }
    public function garment()
    {
        return view('Admin.garment');
    }
}
