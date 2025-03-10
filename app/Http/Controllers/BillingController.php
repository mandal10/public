<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    
    public function CashListing ()
    {
        return view('Billing.cash-listing');
    }
    public function CustomerOrderDetails ()
    {
        return view('Billing.customer-order-details');
    }
   
    
    


    
 
}
