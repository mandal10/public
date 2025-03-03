<?php

namespace App\Http\Controllers\Web\Billing;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CreditCoupon;
use App\Models\Customer;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderItemStatus;
use App\Models\Payment;
use App\Services\AuthInfo;
use App\Services\LogServices;
use App\Trait\StatusTrait;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class DeliveryCustomerController extends Controller
{
    use StatusTrait;

    #Bind Customer Model
    protected $customer;

    #Bind LogServices
    protected $logServices;

    #Name of Controller
    protected $controller = "DeliveryCustomerController";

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

    #Bind Inventory Model
    protected $inventory;

    #Bind order Detail Model
    protected $orderDetail;

    public function __construct(LogServices $logServices,Customer $customer,Order $order,
                                        CreditCoupon $creditCoupon,OrderItemStatus $orderItemStatus,AuthInfo $authInfo,
                                        Payment $payment,OrderDetail $orderDetail
                                    )
    {
        $this->customer        = $customer;
        $this->logServices     = $logServices;
        $this->order           = $order;
        $this->creditCoupon    = $creditCoupon;
        $this->orderItemStatus = $orderItemStatus;
        $this->authInfo        = $authInfo;
        $this->payment         = $payment;
        $this->orderDetail     = $orderDetail;
    }
    /**
     * @method helps to get the list of those customer whose orders are marked for Delivery(GET)
     * @param Request
     * @return dataTable
     */
    public function DeliveryCustomer(Request $request)
    {
        try{
            $customers = $this->customer->whereHas('orders', function($query) {
                $query->where('advance_payment_status', 1);
            })->whereHas('orders.orderDetail', function($query){
                 $query->where('status', 11);
                })->with([
                    'orders' => function($query){
                        $query->whereHas('orderDetail',function($query2){
                            $query2->where('status', 11);
                        });
                    },
                    'orders.salesman',
                    'orders.customer'
                ])->orderBy('created_at', 'DESC');
    
                if(!$customers->get())
                {
                    $notification = [
                        'message'    => 'Order Detail not found.',
                        'alert-type' => 'error'
                        ];
                    return redirect()->back()->with($notification);
                }
                if($request->ajax())
                {
                    $customersData = DataTables::of($customers)
                    ->editColumn('customer_id',function($row){
                        return '<a class="user_link" href="'. route('delivery-customer-order-list',['id' => $row->slug]) .'"> '.$row->customer_id.'</a>';
                    })
                    ->addColumn('customer_name',function($row){
                        return  '<div class="Trial_Image">
                                    <img class="Design_Image_td"
                                        src="'. (isset($row->avtar) ?  $this->imageBaseurl.$row->avtar : url('/assets/images/profile2.jpg')) .'"
                                        alt="Customer Image">
                                    '.$row->name.'
                                </div>';
                    })
                    ->addColumn('salesman_name',function($row){
                        return isset($row->order->salesman) ? $row->orders->salesman->name : 'NA';
                    })
                    ->rawColumns(['customer_name','customer_id','salesman_name'])
                    ->make(true);
                    return $customersData;
                }
            return view('Billing.deliveryCustomer.delivery-customer');
        }
        catch(\Throwable $e)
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
     * @method helps to get the order list for those items which is to be delivered 
     * @param 
     * @return 
     */
    public function DeliveryCustomerOrderList(Request $request,$customerSlug)
    {
        try{
                $customer         = $this->customer->whereSlug($customerSlug)->first();
                if(!$customer)
                {
                    $notification = [
                        'message'    => 'An error occurred. Please try again later.',
                        'alert-type' => 'error'
                    ];
                    return redirect()->back()->with($notification);
                }
             $orderSummary = $this->order->whereHas('orderDetail',function($query){
                                                    $query->where('status', 11);
                                                })->with('salesman')
                                                  ->withSum('getPayments as t_paid_amount' ,'paid_amount')
                                                  ->where([
                                                        'customer_id'            => $customer->id,
                                                        'advance_payment_status' => 1
                                                    ]);
            $totalItemCount  = $this->orderDetail->where('order_id' , $orderSummary->id)->count();
            if ($request->ajax()) {
               $orderData = DataTables::of($orderSummary)
                ->editColumn('order_no',function($row){
                        return '<a class="user_link" href="'.route('delivery-customer-details',['id' => $row->slug]).'">'.$row->order_no.'</a>';
                })
                ->editColumn('created_at',function($row){
                        return date('d-m-Y',strtotime($row->created_at));
                })
                ->editColumn('added_by',function($row){
                        return isset($row->salesman) ? $row->salesman->name : 'NA';
                })
                ->editColumn('advance_payment',function($row){
                    return $row->t_paid_amount ?? 0;
                })
                ->editColumn('pending_amount',function($row){
                        return (($row->total_payment - $row->t_paid_amount) ?? 0);
                })
                ->editColumn('status', function($row){
                        return $row->status == 1 ? "Delivered" : "Pending";
                })
                ->rawColumns(['order_no','created_at','added_by','pending_amount','status'])
                ->make(true);
                    return $orderData;
                    }
            return view('billing.deliveryCustomer.customer-delivery-order-list')->with(['customer' => $customer,'totalItemCount' => $totalItemCount]);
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
     * @method helps to get the page of those customer whose orders are marked for Delivery(GET)
     * @param Request
     * @return dataTable
     */
    public function DeliveryCustomerDetails(Request $request,$orderSlug)
    {
        try{
            $orderSummary = $this->order->whereHas('orderDetail',function($query){
                                                    $query->where('status', 11);
                                                })->with(['salesman','customer','orderDetail' => function($query2){
                                                    $query2->where('status',11);
                                                }])
                                                ->withSum('getPayments as t_paid_amount' ,'paid_amount')
                                                ->firstWhere([
                                                        'slug'                   => $orderSlug,
                                                        'advance_payment_status' => 1
                                                    ]);
            if(!$orderSummary)
            {
                 $notification = [
                    'message'    => 'OrderSummary not found.',
                    'alert-type' => 'error'
                    ];
                return redirect()->back()->with($notification);
            }
            return view('Billing.deliveryCustomer.delivery-customer-details')->with(['orderSummary' => $orderSummary,'customer' => $orderSummary->customer]);
        }
        catch(\Throwable $e)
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
