<?php

namespace App\Http\Controllers\Web\Billing;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Services\LogServices;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AdvanceCustomerController extends Controller
{
    #Bind Customer Model
    protected $customer;

    #Bind LogServices
    protected $logServices;

    #Name of Controller
    protected $controller = "AdvanceCustomerController";

    #Bind Order Model
    protected $order;

    public function __construct(LogServices $logServices,Customer $customer,Order $order)
    {
        $this->customer    = $customer;
        $this->logServices = $logServices;
        $this->order       = $order;
    }
    /**
     * @method helps to get All Customers(GET)
     * @param 
     * @return 
     */
    public function AdvanceCustomer(Request $request)
    {
        try{
            $orders = $this->order->with('orderDetail','salesman','customer')->where('advance_payment_status', 0);       
            if(!$orders)
            {
                $notification = [
                    'message'    => 'Data not found',
                    'alert-type' => 'error'
                    ];
                return redirect()->back()->with($notification);
            }
            if($request->ajax())
            {
                $customersData = DataTables::of($orders)
                ->addColumn ('action',function($row){
                    return '<div class="table_view_icon">
                                <a href="' . route('coupon-edit', ['id' => $row->slug]) . '">
                                    <img src="' . url('/assets/images/view-icon.svg') . '" alt="edit-icon">
                                </a>
                            </div>
                        ';
                })
                ->rawColumns(['action'])
                    ->make(true);
                return $customersData;
            }
            return view('Billing.advanceCustomer.advance-customer');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
                $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
                ];
            return redirect()->back()->with($notification);
        }
    }
    public function AdvanceCustomerDetails()
    {
        return view('Billing.advanceCustomer.advance-customer-details');
    }
    public function BillingHistory()
    {
        return view('Billing.advanceCustomer.billing-history');
    }
}
