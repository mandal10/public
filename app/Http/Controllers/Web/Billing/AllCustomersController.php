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
    /*
     * @method helps to fetch all customers
     * @param request
     * @return data 
     */
    public function AllCustomer(Request $request)
    {
        try{
            $customers = $this->customer->whereHas('orders', function($query) {
                                                                $query->where('advance_payment_status', 1);
                                                            })->with([
                                                                    'orders' => function($query) {
                                                                        $query->select('slug', 'delivery_date', 'customer_id', 'added_by'); 
                                                                    },
                                                                    'orders.orderDetail', 
                                                                    'orders.salesman',
                                                                    'orders.customer'
                                                                ])->orderBy('created_at', 'DESC') ;
             if(!$customers)
             {
                $notification = [
                    'message'    => 'Data not found',
                    'alert-type' => 'error'
                    ];
                return redirect()->back()->with($notification);
             }
            if($request->ajax())
            {
                $customersData = DataTables::of($customers)
                ->editColumn('customer_id',function($row){
                    return '<a title="View Customer Order List" class="user_link" href="'. route('customer-order-list',['id' => $row->slug]) .'"> '.$row->customer_id.'</a>';
                })
                ->addColumn('customer_name',function($row){
                    // return  '<div class="Trial_Image">
                    //             <img class="Design_Image_td"
                    //                 src="'. (isset($row->avtar) ?  $this->imageBaseurl.$row->avtar : url('/assets/images/profile2.jpg')) .'"
                    //                 alt="Customer Image">
                    //             '.$row->name.'
                    //         </div>';
                    $imageUrl = isset($row->avtar) ? $this->imageBaseurl.$row->avtar : url('/assets/images/profile2.jpg');
                    return '
                    <div class="Trial_Image">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#imageModal" onclick="imageEnlarge(\''.$imageUrl.'\')">
                            <img class="Design_Image_td" src="'.$imageUrl.'" alt="Customer Image">
                        </a>
                        '.$row->name.'
                    </div>';
                })
                ->addColumn('salesman_name',function($row){
                    return isset($row->order->salesman) ? $row->orders->salesman->name : 'NA';
                })
                ->rawColumns(['customer_name','customer_id','salesman_name'])
                ->filterColumn('customer_name', function($query, $keyword) {
                    $sql = "name like ?";
                    $query->whereRaw($sql, ["%{$keyword}%"]);
                })
                ->make(true);
                return $customersData;
            }
            return view('Billing.allCustomer.all-customer');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' AllCustomer() function','MFD_Web');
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
            $customer         = $this->customer->withSum(['orders as all_orders_total_amount' => function($query){
                                                                                 $query->where('advance_payment_status',1);
                                                                              }],'total_payment')
                                                                ->withSum('getPayments as t_paid_amount' ,'paid_amount')
                                                                ->whereSlug($customerSlug)->first();
            if(!$customer)
            {
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                ];
                return redirect()->back()->with($notification);
            }
            $orderSummary = $this->order->with('salesman')
                                        ->withSum(['getPayments as t_delivery_paid_amount' => function($query){
                                            $query->where('payment_category_status',2);
                                        }],'paid_amount')
                                        ->withSum(['getPayments as t_credit_paid_amount' => function($query){
                                            $query->where('payment_category_status',3);
                                        }],'paid_amount')
                                        ->withSum(['getPayments as t_advance_paid_amount' => function($query){
                                            $query->where('payment_category_status',1);
                                        }],'paid_amount')
                                        ->where(['customer_id' => $customer->id,'advance_payment_status' => 1]);
            if ($request->ajax()) {
            $orderData = DataTables::of($orderSummary)
                            ->editColumn('order_no',function($row){
                                        return '<a title="View Order History Details" class="user_link" href="'.route('order-history-details',['id' => $row->slug]).'">'.$row->order_no.'</a>';
                            })
                            ->editColumn('created_at',function($row){
                                return date('d-m-Y',strtotime($row->created_at));
                            })
                            ->editColumn('advance_payment',function($row){
                                    return $row->t_advance_paid_amount ?? 0;
                            })
                            ->editColumn('delivery_payment',function($row){
                                return $row->t_delivery_paid_amount ?? 0;
                            })
                            ->editColumn('delivery_date',function($row)
                            {
                                return date('d-m-Y',strtotime($row->delivery_date));
                            })
                            ->editColumn('credit_payment',function($row){
                                return $row->t_credit_paid_amount ?? 0;
                            })
                            ->editColumn('added_by',function($row){
                                return isset($row->salesman) ? $row->salesman->name : 'NA';
                            })
                            ->editColumn('pending_amount',function($row){
                                return (($row->total_payment - ($row->t_advance_paid_amount + $row->t_delivery_paid_amount + $row->t_credit_paid_amount)) ?? 0);
                            })
                            ->editColumn('status', function($row){
                                if($row->status == 1)
                                {
                                    return '<p class="paid_status">Delivered</p>';
                                }else{
                                    return '<p class="panding_status">Pending</p>';
                                }
                            })
                    ->rawColumns(['order_no','created_at','added_by','pending_amount','status','advance_payment','delivery_date'])
                    ->make(true);
               return $orderData;
            }
             $outStandingBalance =  $this->getOutStandingBalance($customerSlug);
            return view('Billing.allCustomer.customer-order-list')->with(['totalOutstandingBalance' => $outStandingBalance ?? 0,'customer' => $customer]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' CustomerOrderList() function','MFD_Web');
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
            $backUrlReferer   = $request->header('referer');
            $order            = $this->order->with(['orderDetail','orderDetail.getInventory','salesman','customer','orderDetail.getGarments'])->firstWhere('slug', $orderSlug); 
            if(!$order)
            {
                $notification = [
                    'message'    => 'Order detail not found',
                    'alert-type' => 'error'
                    ];
                return redirect()->back()->with($notification,404);   
            } 
           $orderRelatedPayment = $this->payment->where('order_id',$order->id)->get();
           $totalItemCount      = $this->orderDetail->where('order_id',$order->id)->count();
           $paidAmount          = isset($orderRelatedPayment) ? $orderRelatedPayment->sum('paid_amount') : 0;
           $advanceAmount       = $order->advance_payment ?? 0;
           $outStandingBalance =  $this->getOutStandingBalance($order->customer->slug);
            return view('Billing.allCustomer.order-history-details')->with(['order' => $order,'paidAmount' => $paidAmount,'backUrlReferer' => $backUrlReferer,'totalItemCount' => $totalItemCount,'advanceAmount' => $advanceAmount,'outStandingBalance' => $outStandingBalance ?? 0]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' OrderHistoryDetails() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
      /**
     * @method helps to submit advance payment(GET)
     * @param request 
     * @return 
     */
    public function advanceRecieved(Request $request)
    {
        DB::beginTransaction();
        try{
            $paymentType        = [];
            $paidAmountArray    = [];

            $upiAmount          = $request->upiAmount;
            $cardAmount         = $request->cardAmount;
            $cashAmount         = $request->cashAmount;
            $customerId         = $request->customer_id;
            $orderSlug          = $request->order_slug;

            $order1 = $this->order->with('orderDetail')->firstWhere(['slug' => $orderSlug, 'customer_id' => $request->customer_id]);
            
            if (!$order1) {
                return response()->json(['status' => false, 'error' => "Order not found"], 404);
            }
            $orderAdvancepaymentStatus = $order1->advance_payment_status;
            if (!$orderAdvancepaymentStatus) {
                return response()->json(['status' => false, 'error' => "First make its advance payment ,go to advance customers list"], 400);
            }

            $orderTotalAmount          = $order1->total_payment;
            $earlierAdvanceAmount      = $order1->advance_payment;

            if(!isset($upiAmount) && !isset($cashAmount) && !isset($cardAmount))
            {
                return response()->json(['status' => false, 'error' => "Please choose one of the payment option and fill some amount"], 400);
            }

            $totalPaidAmount = (isset($upiAmount) ? (int)$upiAmount : 0) + (isset($cardAmount) ? (int)$cardAmount : 0) + (isset($cashAmount) ? (int)$cashAmount : 0);
            $totalPayingAmountWithEarlierAndComing = ($earlierAdvanceAmount ?? 0) + ($totalPaidAmount ?? 0) ;

            if($totalPayingAmountWithEarlierAndComing > $orderTotalAmount)
            {
                return response()->json(['status' => false, 'error' => "Advance amount including earlier payment is bigger than order total payment"], 400);
            }
            if(isset($cashAmount))
            {
                $paidAmountArray = Arr::add($paidAmountArray, 'cash', $cashAmount);
                $paymentType[] = 1;
            }
            if(isset($cardAmount))
            {
                $paidAmountArray = Arr::add($paidAmountArray, 'card', $cardAmount);
                 $paymentType[] = 2;
            }
            if(isset($upiAmount)){
                $paidAmountArray = Arr::add($paidAmountArray, 'upi', $upiAmount);
                $paymentType[] = 3;
            }
            $advanceAmount      = $totalPaidAmount + ($earlierAdvanceAmount ?? 0);
            #now we will make status change or will add some data in related tables
            #1. in orders table
            $data = [
                        'advance_payment_status' => 1,
                        'advance_payment'        => isset($advanceAmount) ? (int)($advanceAmount) : 0 ,
                        'updated_by'             => $this->authInfo->getUserId() ?? Auth::user()->id
            ];
            $this->order->where('slug',$request->order_slug)->update($data);
            #4 . in payment table add payment data
            $amountWithoutGst = $this->calculateActualAmount($orderTotalAmount);
            $gstAmountIs      = $orderTotalAmount - (int)$amountWithoutGst;
    
            $paymentData = [
                'slug'                      => str()->random(10),
                'order_id'                  => $order1->id,
                'customer_id'               => $request->customer_id,
                'amount_with_payment_type'  => json_encode($paidAmountArray),
                'paid_amount'               => isset($totalPaidAmount) ? (int)($totalPaidAmount) : 0 ,
                'payment_type'              => json_encode($paymentType),
                'payment_status'            =>  2,
                'bill_no'                   => 'BILL'.rand(2,50),
                'gst_amount'                =>  isset($gstAmountIs) ? $gstAmountIs : 0,
                'added_by'                  =>  $this->authInfo->getUserId() ?? Auth::user()->id,
                'payment_category_status'   =>  1 //for advance payment
            ];
            $this->payment->create($paymentData);
            $initialPayment = $this->payment->where('order_id',$order1->id)->get();
  
            if($initialPayment)
            {
                $paidAmount  = $initialPayment->sum('paid_amount');
            }
             DB::commit();
            return response()->json(['status' => true,'data_saved' => true, 'success' => "Advance payment recieved successfully",'totalAmountPaid' => isset($paidAmount) ? (int)($paidAmount) : 0 ,'advanceAmount' => $advanceAmount],200);
        }catch(\Throwable $e)
        {
            DB::rollBack();
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' advanceRecieved() function','MFD_Web');
            $notification = [
            'message'    => 'An error occurred. Please try again later.',
            'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
     /**
     * @method helps to get actual amount from amountwithGst
     * @param totalAmountWithGst
     * @return actual amount without gst
     */
    public function calculateActualAmount($amountWithGst)
    {
        $x = ($amountWithGst * 100)/105;
        return $x;
    }

    /**
     * @method helps to get total outstanding of that customer
     */
    public function getOutStandingBalance($customerSlug)
    {
        try{
            $customerWithAllOrderAndRelatedPayments = $this->customer->withSum('orders as total_order_pay_amount','total_payment')
                                                                        ->withSum('getPayments as t_paid_amount' ,'paid_amount')
                                                                        ->withSum('fabricOrders as t_fabric_amount','total_amount')
                                                                        ->firstWhere('slug',$customerSlug);
            if($customerWithAllOrderAndRelatedPayments)
            {
                $outstandingPayment = (((int)$customerWithAllOrderAndRelatedPayments->total_order_pay_amount + $customerWithAllOrderAndRelatedPayments->t_fabric_amount)  - $customerWithAllOrderAndRelatedPayments->t_paid_amount) ?? 0;
                return $outstandingPayment;
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' OrderHistoryDetails() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
}
