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
            $orders =  $this->order->whereHas('orderDetail', function($query){ $query->where('status', 11);})
                                    ->with(['orderDetail' => function($query){ $query->where('status',11);},'salesman','customer']);

            $orderDetail = $this->orderDetail->where('status',11)->with(['getOrder','getOrder.salesman','getOrder.customer'])->get();
            // dd($orders->get(),$orderDetail);

            // dd($orders->get());
                if(!$orders->get())
                {
                    $notification = [
                        'message'    => 'Order not found.',
                        'alert-type' => 'error'
                        ];
                    return redirect()->back()->with($notification);
                }
                    if ($request->ajax()) {
                        $customerData = DataTables::of($orders) 
                            ->editColumn('customer_id',function($row){
                                return '<a class="user_link" href="'. route('delivery-customer-details',['id' => $row->slug]) .'"> '.$row->customer->customer_id.'</a>';
                            })
                            ->addColumn('customer_name',function($row){
                                return  '<div class="Trial_Image">
                                            <img class="Design_Image_td"
                                                src="'. (isset($row->customer->avtar) ?  $this->imageBaseurl.$row->customer->avtar : url('/assets/images/profile2.jpg')) .'"
                                                alt="Customer Image">
                                            '.$row->customer->name.'
                                        </div>';
                            })
                            ->editColumn('contact',function($row){
                                return isset($row->customer->contact) ? $row->customer->contact : 'NA';
                            })
                            ->addColumn('salesman_name',function($row){
                                return isset($row->salesman) ? $row->salesman->name : 'NA';
                            })
                            ->rawColumns(['customer_name','customer_id','salesman_name'])
                            ->make(true);
                            return $customerData;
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
     * @method helps to get the page of those customer whose orders are marked for Delivery(GET)
     * @param Request
     * @return dataTable
     */
    public function DeliveryCustomerDetails(Request $request,$orderSlug)
    {
        try{
            $specificOrder      = $this->order->firstWhere('slug',$orderSlug);
            $orderData          = $specificOrder->whereHas('orderDetail', function($query){ $query->where('status', 11);})
                                                 ->with(['orderDetail' => function($query){ $query->where('status',11);},'salesman','customer'])->first();
                        
            if(!$orderData)
            {
                $notification = [
                    'message'    => 'Order not found.',
                    'alert-type' => 'error'
                    ];
                return redirect()->back()->with($notification);
            }
            $customer  = $orderData->customer;
            if(!$customer)
            {
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                    ];
              return redirect()->back()->with($notification);
            }
            return view('Billing.deliveryCustomer.delivery-customer-details')->with(['customer' => $customer]);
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
