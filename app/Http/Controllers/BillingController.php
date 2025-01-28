<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function Dashboard ()
    {
        return view('Billing.dashboard');
    }
    public function CashListing ()
    {
        return view('Billing.cash-listing');
    }
    public function AdvanceCustomer ()
    {
        return view('Billing.advance-customer');
    }
}
