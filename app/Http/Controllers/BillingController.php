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
   
    public function DeliveryCustomer ()
    {
        return view('Billing.delivery-customer');
    }
    public function DeliveryCustomerDetails ()
    {
        return view('Billing.delivery-customer-details');
    }
    
    
    public function CustomerOrderDetails ()
    {
        return view('Billing.customer-order-details');
    }
    
   
    public function CreditBill ()
    {
        return view('Billing.credit-bill');
    }
    public function CreditBillHistoryList ()
    {
        return view('Billing.credit-bill-history-list');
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
