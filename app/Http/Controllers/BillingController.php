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
    public function AdvanceCustomerDetails ()
    {
        return view('Billing.advance-customer-details');
    }
    public function DeliveryCustomer ()
    {
        return view('Billing.delivery-customer');
    }
    public function DeliveryCustomerDetails ()
    {
        return view('Billing.delivery-customer-details');
    }
    public function AllCustomer ()
    {
        return view('Billing.all-customer');
    }
    public function CustomerOrderList ()
    {
        return view('Billing.customer-order-list');
    }
}
