<?php

namespace App\Http\Controllers\Web\Billing;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CreditCoupon;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItemStatus;
use App\Models\Payment;
use App\Services\AuthInfo;
use App\Services\LogServices;
use App\Trait\StatusTrait;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class AllCustomersController extends Controller
{
    use StatusTrait;

    #Bind Customer Model
    protected $customer;

    #Bind LogServices
    protected $logServices;

    #Name of Controller
    protected $controller = "AllCustomersController";

    #Bind Order Model
    protected $order;

    #Bind Credit Coupon Model
    protected $creditCoupon;

    #Bind Order item status
    protected $orderItemStatus;

    #Bind AuthInfo Service;
    protected $authInfo;

    #Bind Payment Model
    protected $payment;

    public function __construct(LogServices $logServices,Customer $customer,Order $order,CreditCoupon $creditCoupon,OrderItemStatus $orderItemStatus,AuthInfo $authInfo,Payment $payment)
    {
        $this->customer        = $customer;
        $this->logServices     = $logServices;
        $this->order           = $order;
        $this->creditCoupon    = $creditCoupon;
        $this->orderItemStatus = $orderItemStatus;
        $this->authInfo        = $authInfo;
        $this->payment         = $payment;
    }
    /**
     * @method helps to fetch all customers
     * @param request
     * @return data 
     */
    public function AllCustomer(Request $request)
    {
        try{
            $orders = $this->order->with('orderDetail','salesman','customer')->select('slug','delivery_date','customer_id','added_by')->where('advance_payment_status', 1);      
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
                    return isset($row->customer) ?  '<a class="user_link" href="'. route('customer-order-list',['id' => $row->customer->slug]) .'"> '.$row->customer->customer_id.'</a>': $row->customer_id;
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
            return view('Billing.allCustomer.all-customer');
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
     * @method helps to get customer all order
     * @param taking slug
     * @return data
     */
    public function CustomerOrderList(Request $request,$customerSlug)
    {
        try{
            $customer   = $this->customer->withSum('orders as all_orders_total_amount','total_payment')
                                                                ->withSum('getPayments as t_paid_amount' ,'paid_amount')
                                                                ->whereSlug($customerSlug)->first();
            $orderTotalPaymentRelatedToCustomer = $customer->all_orders_total_amount;
            $actualPaymentDoneWithoutCoupon     = $customer->t_paid_amount;
            $totalOutstandingBalance            = $orderTotalPaymentRelatedToCustomer - $actualPaymentDoneWithoutCoupon;
            if(!$customer)
            {
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                ];
                return redirect()->back()->with($notification);
            }
            $orderSummary = $this->order->with('salesman')->where('customer_id',$customer->id);
            if ($request->ajax()) {
            $orderData = DataTables::of($orderSummary)
                            ->editColumn('order_no',function($row){
                                        return '<a class="user_link" href="'.route('order-history-details',['id' => $row->slug]).'">'.$row->order_no.'</a>';
                            })
                            ->editColumn('created_at',function($row){
                                return date('d-m-Y',strtotime($row->created_at));
                            })
                            ->editColumn('added_by',function($row){
                                return isset($row->salesman) ? $row->salesman->name : 'NA';
                            })
                            ->editColumn('pending_amount',function($row){
                                return $row->total_payment - $row->advance_payment;
                            })
                            ->editColumn('status', function($row){
                                return $row->status == 1 ? "Delivered" : "Pending";
                            })
                    ->rawColumns(['order_no','created_at','added_by','pending_amount','status'])
                    ->make(true);
               return $orderData;
            }
            return view('Billing.allCustomer.customer-order-list')->with(['totalOutstandingBalance' => $totalOutstandingBalance,'customer' => $customer]);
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
     * @method helps to get specific order detail
     * @param taking order slug
     * @return data
     */
    public function OrderHistoryDetails(Request $request,$orderSlug)
    {
        try{
            $order = $this->order->with('orderDetail','orderDetail.getInventory','salesman','customer','orderDetail.getGarments')->firstWhere('slug', $orderSlug);   
            if(!$order)
            {
                $notification = [
                    'message'    => 'Order detail not found',
                    'alert-type' => 'error'
                    ];
                return redirect()->back()->with($notification,404);   
            } 
            return view('Billing.allCustomer.order-history-details')->with(['order' => $order]);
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
}
