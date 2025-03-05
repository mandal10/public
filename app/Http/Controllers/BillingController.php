<?php

namespace App\Http\Controllers;

use App\Models\Customer;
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
    public function CustomerOrderDetails ()
    {
        return view('Billing.customer-order-details');
    }
    public function CreditBillHistoryList($customerSlug)
    {
       $customer =  Customer::firstWhere('slug',$customerSlug);
        return view('Billing.credit-bill-history-list')->with(['customer' => $customer]);
    }
    public function FabricSelling ()
    {
        return view('Billing.fabric-selling');
    }
    public function FabricSellingDetails ()
    {
        return view('Billing.fabric-selling-details');
    }
 
}
