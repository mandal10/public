<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    
    
    public function CustomerOrderDetails ()
    {
        return view('Billing.customer-order-details');
    }
   
    
    


    
 
}
