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
    public function CustomerOrderDetails ()
    {
        return view('Billing.customer-order-details');
    }
    public function BillingHistory ()
    {
        return view('Billing.billing-history');
    }
    public function OrderHistory ()
    {
        return view('Billing.order-history');
    }
    public function OrderHistoryDetails ()
    {
        return view('Billing.order-history-details');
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
    public function CreditList ()
    {
        return view('Billing.credit-list');
    }
}
