<?php

namespace App\Http\Controllers\Web\Billing;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Services\LogServices;
use App\Trait\StatusTrait;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AdvanceCustomerController extends Controller
{
    use StatusTrait;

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
            $orders = $this->order->with('orderDetail','salesman','customer')->select('slug','delivery_date','customer_id','added_by')->where('advance_payment_status', 0);       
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
                ->editColumn('customer_id',function($row){
                    return isset($row->customer) ?  '<a class="user_link" href="'. route('advance-customer-details',['id' => $row->slug]) .'"> '.$row->customer->customer_id.'</a>': $row->customer_id;
                })
                ->addColumn('customer_name',function($row){
                    return  '<div class="Trial_Image">
                                <img class="Design_Image_td"
                                    src="'. (isset($row->customer->avtar) ?  $this->imageBaseurl.$row->customer->avtar : url('/assets/images/profile2.jpg')) .'"
                                    alt="Customer Image">
                                '.$row->customer->name.'
                            </div>';
                })
                ->addColumn('salesman_name',function($row){
                    return isset($row->salesman) ? $row->salesman->name : 'NA';
                })
                ->addColumn('customer_contact',function($row){
                    return isset($row->customer) ? $row->customer->contact : 'NA';
                })
                ->addColumn ('action',function($row){
                    return '<div class="table_view_icon">
                                <a href="' . route('coupon-edit', ['id' => $row->slug]) . '">
                                    <img src="' . url('/assets/images/view-icon.svg') . '" alt="edit-icon">
                                </a>
                            </div>
                        ';
                })
                ->rawColumns(['action','customer_name','customer_contact','customer_id'])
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
     /**
     * @method helps to get Customer order detail(GET)
     * @param slug of order
     * @return 
     */
    public function AdvanceCustomerDetails($orderSlug,Request $request)
    {
        try{
            $order = $this->order->with('orderDetail','salesman','customer')->firstWhere('slug', $orderSlug);   
            // dd($order->orderDetail);
            if(!$order)
            {
                $notification = [
                    'message'    => 'Order detail not found',
                    'alert-type' => 'error'
                    ];
                return redirect()->back()->with($notification,404);   
            }    
            return view('Billing.advanceCustomer.advance-customer-details')->with(['order' => $order]);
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
    public function BillingHistory()
    {
        return view('Billing.advanceCustomer.billing-history');
    }
}
