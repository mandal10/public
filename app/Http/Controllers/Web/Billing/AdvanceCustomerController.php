<?php
namespace App\Http\Controllers\Web\Billing;
use App\Http\Controllers\Controller;
use App\Models\CreditCoupon;
use App\Models\Customer;
use App\Models\FabricSelling;
use App\Models\Inventory;
use App\Models\InventoryHistory;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderItemStatus;
use App\Models\Payment;
use App\Services\AuthInfo;
use App\Services\BillDashboard;
use App\Services\LogServices;
use App\Services\Notification_history;
use App\Services\UploadImage;
use App\Trait\StatusTrait;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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

    #Bind Inventory History
    protected $inventoryHistory;

    #Bind Notification Model
    protected $notification;

    #Bind fabric Selling Model
    protected $fabricSelling;

    #Bind Notification History
    protected $notificationHistory;

    #Bind File Upload Services
    protected $upload;

    #Bind Bill Dashboard Service
    protected $billDashboard;


    #Dependency Injection 
    public function __construct(LogServices $logServices,Customer $customer,Order $order,CreditCoupon $creditCoupon,OrderItemStatus $orderItemStatus,AuthInfo $authInfo,Payment $payment,Inventory $inventory,InventoryHistory $inventoryHistory,Notification $notification,FabricSelling $fabricSelling,Notification_history $notificationHistory,UploadImage $upload,BillDashboard $billDashboard)
    {
        $this->customer            = $customer;
        $this->logServices         = $logServices;
        $this->order               = $order;
        $this->creditCoupon        = $creditCoupon;
        $this->orderItemStatus     = $orderItemStatus;
        $this->authInfo            = $authInfo;
        $this->payment             = $payment;
        $this->inventory           = $inventory;
        $this->inventoryHistory    = $inventoryHistory;
        $this->notification        = $notification;
        $this->fabricSelling       = $fabricSelling;
        $this->notificationHistory = $notificationHistory;
        $this->upload              = $upload;
        $this->billDashboard       = $billDashboard;
    }
    /**
     * @method helps to get All Customers(GET)
     * @param 
     * @return 
     */
    public function AdvanceCustomer(Request $request)
    {
        try{
            $customers = $this->customer->whereHas('orders', function($query) {
                $query->where('advance_payment_status', 0);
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
                    return '<a title="View Order List" class="user_link" href="'. route('advance-customer-order-list',['id' => $row->slug]) .'"> '.$row->customer_id.'</a>';
                    })
                    ->addColumn('avtar',function($row){
                        $imageUrl = isset($row->avtar) ? $this->imageBaseurl.$row->avtar : url('/assets/images/profile2.jpg');
                        return '
                                    <div class="Trial_Image">
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#imageModal" onclick="imageEnlarge(\''.$imageUrl.'\')">
                                        <img class="Design_Image_td" src="'.$imageUrl.'" alt="Customer Image">
                                        </a>
                                    </div>';
                    })
                    ->addColumn('customer_name',function($row){
                                  return $row->name;
                    })
                    ->addColumn('salesman_name',function($row){
                    return isset($row->order->salesman) ? $row->orders->salesman->name : 'NA';
                    })
                        ->rawColumns(['customer_name','customer_id','salesman_name','avtar'])
                        ->filterColumn('customer_name', function($query, $keyword) {
                        $sql = "name like ?";
                        $query->whereRaw($sql, ["%{$keyword}%"]);
                    })
                    ->make(true);
                    return $customersData;
            }
            return view('Billing.advanceCustomer.advance-customer');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in AdvanceCustomer()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to get all orderList of customer (GET)
     * @param slug
     * @return 
     */
    public function advanceCustomerOrderList($customerSlug,Request $request)
    {
        try{
            $customer = $this->customer->firstWhere('slug',$customerSlug);
            if(!$customer)
            {
                $notification = [
                    'message'    => 'Data not found',
                    'alert-type' => 'error'
                ];
                return redirect()->back()->with($notification);
            }
            $orders = $this->order->whereHas('customer')->with('salesman','customer')->where(['advance_payment_status' => 0,'customer_id' => $customer->id])->orderBy('created_at','DESC'); 
            if($request->ajax())
            {
               $orderListings =  DataTables::of($orders)
                                    ->editColumn('order_no',function($row){
                                        return isset($row->order_no) ?  '<a title="View Customer Detail" class="user_link" href="'. route('advance-customer-details',['id' => $row->slug]) .'"> '.$row->order_no.'</a>': $row->order_no;
                                    })
                                    ->editColumn('total_payment',function($row){
                                        return isset($row->total_payment) ? " ₹".number_format($row->total_payment) : "---";
                                    })
                                    ->editColumn('status',function($row){
                                        if($row->status == 0)
                                        {
                                            return '<p class="panding_status">Pending</p>';
                                        }else{
                                            return '<p class="paid_status">Delivered</p>';
                                        }
                                    })
                                    ->editColumn('created_at',function($row){
                                        return date('d-m-Y',strtotime($row->created_at));
                                    })
                                    ->editColumn('delivery_date',function($row){
                                        return date('d-m-Y',strtotime($row->delivery_date));
                                    })
                                    ->addColumn('added_by',function($row){
                                                return isset($row->salesman) ? $row->salesman->name : 'NA';
                                            })
                                    ->rawColumns(['order_no','status','added_by','total_payment','created_at','delivery_date'])
                                    ->make(true);
               return $orderListings;
            }
            $outstandingbalance =  $this->getOutStandingBalance($customer->slug);
            // dd($orders->get());
            return view('Billing.advanceCustomer.customerOrderList')->with(['customer' => $customer,'outstandingbalance' => $outstandingbalance ?? 0]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in advanceCustomerOrderList()','MFD_Web');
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
            $backUrlReferer = $request->header('referer');
            $order = $this->order->with('orderDetail','orderDetail.getInventory','salesman','customer','orderDetail.getGarments')->firstWhere('slug', $orderSlug);   
            if(!$order)
            {
                $notification = [
                    'message'    => 'Order detail not found',
                    'alert-type' => 'error'
                    ];
                return redirect()->back()->with($notification,404);   
            }  
            $initialPayment = $this->payment->where('order_id',$order->id)->get();
            if($initialPayment)
            {
                $advanceAmount  = $initialPayment->sum('paid_amount');
            }else{
                $advanceAmount  = ($order->advance_payment ?? 0);
            } 
            $outstandingbalance =  $this->getOutStandingBalance($order->customer->slug);
            return view('Billing.advanceCustomer.advance-customer-details')->with(['order' => $order,'advanceAmount' => $advanceAmount,'outstandingbalance' => $outstandingbalance ?? 0,'backUrlReferer' => $backUrlReferer]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in AdvanceCustomerDetails()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helpd to get billingHistory of customers'every order
     * @param request
     * @return bill data
     */
    public function BillingHistory(Request $request,$customerSlug)
    {
        try{
            $backUrlReferer     = $request->header('referer');
            $customer           = $this->customer->withSum(['orders as all_orders_total_amount' => function($query){
                                                                                                    $query->where('advance_payment_status',1);
                                                                                                }],'total_payment')
                                                                                    ->withSum('getPayments as t_paid_amount' ,'paid_amount')
                                                                                    ->whereSlug($customerSlug)->first();
            // $orderTotalPaymentRelatedToCustomer = $customer->all_orders_total_amount;
            // $actualPaymentDoneWithoutCoupon     = $customer->t_paid_amount;
            // $totalOutstandingBalance            = $orderTotalPaymentRelatedToCustomer - $actualPaymentDoneWithoutCoupon;
            $outstandingbalance =  $this->getOutStandingBalance($customerSlug);
            if(!$customer)
            {
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                    ];
                return redirect()->back()->with($notification);
            }
             $paymentList =  $this->payment->whereHas('getOrder')->with(['getOrder','getCreditCoupon'])->where('customer_id',$customer->id)->whereNotNull('order_id')->orderBy('created_at','DESC');
            //  dd($paymentList->get());
             if ($request->ajax()) {
                $bills = DataTables::of($paymentList)
                //    ->editColumn('payment_type',function($row){
                //         if(isset($row->payment_type) && !empty($row->payment_type))
                //         {
                //             $paymentType = json_decode($row->payment_type,true);
                //             $paymentMode = [];
                //             foreach($paymentType as $type)
                //             {
                //                 $paymentMode[] = $type == '1' ? "Cash Payment" :
                //                  ($type == '2' ? "Card Payment" : 
                //                  ($type == '3' ? "Upi Payment" :
                //                   "Credit Coupon payment"));
                //             }
                //             return $paymentMode;
                //         }
                //         return "NA";
                //    })
                 ->addColumn('amount_with_payment_type', function($row) {
                        if (!empty($row->amount_with_payment_type)) {
                            $payment = json_decode($row->amount_with_payment_type, true);

                            if(isset($payment) && sizeof($payment) > 0)
                            {
                                $output = [];
                                foreach ($payment as $key => $value) {
                                    $output[] = ucfirst($key) . ': ' . "₹" . number_format($value, 2);
                                }
                                return implode('<br>', $output);
                            }
                            return "Credit Coupon";
                        }
                        return '---'; 
                    })
                    ->addColumn('payment_at',function($row){
                        switch($row->payment_category_status)
                        {
                            case 1 : return "Advance";
                            break;

                            case 2 : return "Delivery";
                            break;

                            case 3 : return "Credit Bill";
                            break;

                            default: return "---";
                        }
                    })
                   ->editColumn('order_id',function($row){
                        return isset($row->getOrder) ? $row->getOrder->order_no : 'NA';
                   })
                   ->editColumn('total_amount',function($row){
                      return isset($row->getOrder) ? $row->getOrder->total_payment : 'NA';
                   })
                //    ->editColumn('grand_total',function($row){
                //         return $row->getOrder->total_payment;
                //    })
                   ->editColumn('order_delivered',function($row){
                        return isset($row->getOrder) &&  $row->getOrder->status == 1 ? "Delivered" : "Pending";
                   })
                   ->editColumn('total_item',function($row){
                    return isset($row->getOrder) ? $row->getOrder->total_item : 'NA';
                  })
                  ->editColumn('credit_coupon_id',function($row){
                    if ($row->credit_coupon_id) {
                        // if ($row->item_id === null) {
                        //     return $row->getOrder->credit_coupon_amount;
                        // } else {
                        //     return $row->getCreditCoupon->credit_amount;
                        // }
                               $creditCoupon =  $this->creditCoupon->firstWhere('id',$row->credit_coupon_id);
                               return isset($creditCoupon->credit_amount) ? number_format($creditCoupon->credit_amount,2)  : '---';
                    } else {
                        return '---';
                    }                    
                  })
                    ->addColumn('credit_coupon',function($row){
                        // return isset($row->getCreditCoupon) ? $row->getCreditCoupon->coupon_code : '---';  
                      if(isset($row->credit_coupon_id))
                            {
                               $creditCoupon =  $this->creditCoupon->firstWhere('id',$row->credit_coupon_id);
                               return isset($creditCoupon->coupon_code) ? $creditCoupon->coupon_code :  '---';
                            }
                            return '---';                
                  })
                   ->editColumn('created_at',function($row){
                    return date('d-m-Y',strtotime($row->created_at));
                   })
                    ->addColumn ('action',function($row){
                        return  '<div class="table_view_icon">
                                <a title="Print Bill Detail" class="view_icon_table" title="View"
                                    onclick="openBillModal(\''.$row->bill_no.'\',\''.$row->payment_category_status.'\')">
                                    <img src="'. url('/assets/images/printer.svg') .'"
                                        alt="view-icon">
                                </a>
                          </div>';
                    //       <a class="view_icon_table"
                    //       href="#">
                    //       <img src="'. url('/assets/images/view-icon.svg') .'"
                    //           alt="view-icon">
                    //   </a>
                    })
                    ->with(['customer' => $customer,'slug' => $customer->slug])
                    ->rawColumns(['action','payment_at','total_amount','grand_total','total_item','created_at','order_id','amount_with_payment_type','credit_coupon'])
                    ->make(true);
                return $bills;
            }
            return view('Billing.advanceCustomer.billing-history')->with(['slug' => $customerSlug,'totalOutstandingBalance' => $outstandingbalance ?? 0,'referer' => $backUrlReferer,'customer' => $customer]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in BillingHistory()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to check credit coupon(GET)
     * @param request
     * @return 
     */
    public function checkCreditCoupon(Request $request)
    {
        try{
            $couponCode = $request->coupon_code;
                if (!$couponCode) {
                    return response()->json(['error' => 'Please provide a coupon code, if having'], 422); 
                }
                $crCoupon = $this->creditCoupon->firstWhere(['coupon_code' => $couponCode,'customer_id' => $request->customer_id]);
                if (!$crCoupon) {
                    return response()->json(['error' => 'Coupon code not found'], 404);
                }
                $crCouponStatus = $crCoupon->status;
                if (!$crCouponStatus) {
                    return response()->json(['error' => 'Coupon code is inactive or invalid'], 400); 
                }
                if($crCoupon->order_id)
                {
                    return response()->json(['error' => 'This coupon code has been already used'],400);
                }
                $crCouponAmount = $crCoupon->credit_amount;
                if ($crCouponAmount <= 0) {
                    return response()->json(['error' => 'Coupon amount is invalid or zero'], 400); 
                }
                return response()->json(['status' => true, 'amount' => $crCouponAmount], 200);
        }
        catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in checkCreditCoupon()','MFD_Web');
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
            $couponCode         = $request->couponCode;
            $creditCouponAmount = $request->creditCouponAmount;
            $orderSlug          = $request->order_slug;

            $order1 = $this->order->with('orderDetail')->firstWhere(['slug' => $orderSlug, 'customer_id' => $request->customer_id]);
            $customer = $this->customer->firstWhere('id',$customerId);
            
            if (!$order1) {
                return response()->json(['status' => false, 'error' => "Order not found"], 404);
            }

            $orderAdvancepaymentStatus = $order1->advance_payment_status;
            if ($orderAdvancepaymentStatus) {
                return response()->json(['status' => false, 'error' => "Advance payment has been already paid"], 400);
            }

            $orderTotalAmount          = $order1->total_payment;
            $minAdvanceRequired        = $orderTotalAmount * 0.3;

            if(!isset($upiAmount) && !isset($cashAmount) && !isset($creditCouponAmount) && !isset($cardAmount))
            {
                return response()->json(['status' => false, 'error' => "Please choose one of the payment option and fill some amount"], 400);
            }
               #if credit coupon is there
            if(isset($couponCode))
            {
                $crCoupon = $this->creditCoupon->firstWhere(['coupon_code' => $couponCode,'customer_id' => $request->customer_id]);
                if (!$crCoupon) {
                    return response()->json(['status' => false,'error' => 'Coupon code not found'], 404);
                }
                $crCouponStatus = $crCoupon->status;
                if (!$crCouponStatus) {
                    return response()->json(['status' => false,'error' => 'Coupon code is inactive or invalid'], 400); 
                }
                if($crCoupon->order_id)
                {
                    return response()->json(['status' => false,'error' => 'This coupon code has been already used'],400);
                }
                $crCouponAmount = $crCoupon->credit_amount;
                if ($crCouponAmount <= 0) {
                    return response()->json(['status' => false,'error' => 'Coupon amount is invalid or zero'], 400); 
                }
                if($creditCouponAmount > $orderTotalAmount)
                {
                    return response()->json(['status' => false, 'error' => "Credit coupon amount is bigger than order total payment"], 400);
                }
            }
            $totalPaidAmount = (isset($upiAmount) ? (int)$upiAmount : 0) + (isset($cardAmount) ? (int)$cardAmount : 0) + (isset($cashAmount) ? (int)$cashAmount : 0) + (isset($creditCouponAmount) ? (int)$creditCouponAmount : 0);
            if($totalPaidAmount < $minAdvanceRequired)
            {
                return response()->json(['status' => false, 'error' => "Need to Pay Minimum 30% of Total Amount Is :" . " ₹" .number_format(ceil($minAdvanceRequired),2)], 400);
            }
            if( $totalPaidAmount > $orderTotalAmount)
            {
                return response()->json(['status' => false, 'error' => "Advance amount is bigger than order total payment"], 400);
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
            if(isset($creditCouponAmount)){
                $paymentType[] = 4;
            }
         
            $advanceAmount      = $totalPaidAmount - (isset($request->creditCouponAmount) ? (int)$creditCouponAmount : 0);
            $creditCouponAmount = isset($request->creditCouponAmount) ? $creditCouponAmount : '';
            #now we will make status change or will add some data in related tables
            #1. in orders table
            $data = [
                        'advance_payment_status' => 1,
                        'advance_payment'        => isset($advanceAmount) ? (int)($advanceAmount) : 0 ,
                        'credit_coupon'          => null,
                        'credit_coupon_amount'   => null,
                        'updated_by'             => $this->authInfo->getUserId() ?? Auth::user()->id
            ];
            $creditCoupon = isset($couponCode) ? $couponCode : null;
            if($creditCoupon)
            {
                $data['credit_coupon']         = $creditCoupon;
                $data['credit_coupon_amount']  = $creditCouponAmount ?? 0;

                 #2 make credit coupon inactive
                    $creditCouponData = [
                              'status'    => 0,
                              'order_id'  => $order1->id, 
                    ];
                   $firstCreditCoupon =  $this->creditCoupon->firstWhere(['coupon_code' => $creditCoupon,'customer_id' => $request->customer_id]);
                                            $firstCreditCoupon->update($creditCouponData);
            }
             $this->order->where('slug',$request->order_slug)->update($data);
            #3.in order item status table
            if($order1->order_add_from == 2)
            {
                $orderItemStatusData = [
                                            'item_current_status'  => 1,
                                            'inventory_status'     => 0,
                                            'factory_head_status'  => 1,
                ];
            }else{
                $orderItemStatusData = [
                                    'item_current_status'  => 1,
                                    'inventory_status'     => 1,
                                    'factory_head_status'  => 1,
                          ];
            }
           $orderItemStatus   =  $this->orderItemStatus->firstWhere('order_id', $order1->id);
      
           if($orderItemStatus)
           {
               $this->orderItemStatus->where('order_id', $order1->id)->update($orderItemStatusData);
           }
            #4 . in payment table add payment data
            $amountWithoutGst = $this->calculateActualAmount($orderTotalAmount);
            $gstAmountIs      = $orderTotalAmount - (int)$amountWithoutGst;
    
            $paymentData = [
                'slug'                      => str()->random(10),
                'order_id'                  => $order1->id,
                'customer_id'               => $request->customer_id,
                'amount_with_payment_type'  => json_encode($paidAmountArray),
                'paid_amount'               => isset($advanceAmount) ? (int)($advanceAmount) : 0 ,
                'payment_type'              => json_encode($paymentType),
                'payment_status'            =>  2,
                'bill_no'                   => 'MFD' .'_'. substr(intval(microtime(true) * 1000), -5) . rand(0, 9),
                'gst_amount'                =>  isset($gstAmountIs) ? $gstAmountIs : 0,
                'added_by'                  =>  $this->authInfo->getUserId() ?? Auth::user()->id,
                'credit_coupon_id'          =>  $creditCoupon ? $firstCreditCoupon->id : null,
                'payment_category_status'   =>  1 //for advance payment
            ];
            //Generating bill pdf and save it to s3
            // $returnedFilePath = $this->upload->savePaymentBillToS3($customer,$paymentData['bill_no'],$paymentData);
            // if($returnedFilePath)
            // {
            //     $paymentData['bill_pdf'] = $returnedFilePath;
            //  }
            $this->payment->create($paymentData);
             #reduce inventory qty after payment
             $allItemsRelatedToOrder = $order1->orderDetail;
             if(isset($allItemsRelatedToOrder) && sizeof($allItemsRelatedToOrder) > 0 && $order1->order_add_from == 1)
             {
                foreach($allItemsRelatedToOrder as $item)
                {
                   $relevantInventory              =  $this->inventory->firstWhere('id',$item->inventory_id);
                   if($relevantInventory)
                   {
                       $inventoryQuantityToUpdate      =  $relevantInventory->qty - $item->qty;
                       $relevantInventory->update(['qty' => $inventoryQuantityToUpdate]);
                   }
                   
                 # creating inventory history
                        $inventoryHistoryData = [
                            'slug'          => str()->random(10),
                            'inventory_id'  => $item->inventory_id,
                            'type'          => 3,
                            'order_type'    => 1,
                            'customer_id'   => $request->customer_id ?? '',
                            'item_id'       => $item->id ?? '',
                            'out_date'      => now(),
                            'qty'           => $item->qty ?? 0,
                            'total_qty'     => $relevantInventory->qty ?? 0,
                            'amount'        => (($relevantInventory->qty * $relevantInventory->selling_price) ?? 0),
                            'updated_by'    => $this->authInfo->getUserId() ?? Auth::user()->id,
                        ];
                    $this->inventoryHistory->create($inventoryHistoryData);
                }   
             }
             $initialPayment = $this->payment->where('order_id',$order1->id)->get();
             if($initialPayment)
             {
                 $advanceAmount  = $initialPayment->sum('paid_amount');
             }

             $this->notificationHistory->ordercreated($order1->id,$order1->added_by);
             $outstandingbalance =  $this->getOutStandingBalance($customer->slug);
            DB::commit();
            return response()->json(['status' => true,'data_saved' => true, 'success' => "Advance payment recieved successfully",'totalAmountPaid' => isset($advanceAmount) ? (int)($advanceAmount) : 0 ,'outstandingbalance' => $outstandingbalance],200);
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
     * @method helps to recieve credit bill payment
     * @param takes request data
     * @return response in json
     */
    public function payCreditBill(Request $request)
    {   
            DB::beginTransaction();
            try{
                $paymentType        = [];
                $paidAmountArray    = [];
    
                $upiAmount          = $request->upiAmount;
                $cardAmount         = $request->cardAmount;
                $cashAmount         = $request->cashAmount;
                $orderSlug          = $request->order_slug;
                $needToPay          = $request->pending_payment;
    
                $order1 = $this->order->with('salesman')->firstWhere(['slug' => $orderSlug, 'customer_id' => $request->customer_id]);
                if (!$order1) {
                    return response()->json(['status' => false, 'error' => "Order not found"], 404);
                }
               
                $orderTotalAmount   = $order1->total_payment;
                $needToPay          = isset($needToPay) ? $needToPay : 0 ;
    
                if(!isset($upiAmount) && !isset($cashAmount) && !isset($cardAmount))
                {
                    return response()->json(['status' => false, 'error' => "Please choose one of the payment option and fill some amount"], 400);
                }
               
                $totalPaidAmount = (isset($upiAmount) ? (int)$upiAmount : 0) + (isset($cardAmount) ? (int)$cardAmount : 0) + (isset($cashAmount) ? (int)$cashAmount : 0);
    
                // if($totalPaidAmount < $needToPay)
                // {
                //     return response()->json(['status' => false, 'error' => "The amount you're paying is lower than the item's total cost or the pending amount which is" ." ₹". $needToPay ."."], 400);
                // }
                if( $totalPaidAmount > $needToPay)
                {
                    return response()->json(['status' => false, 'error' => "The amount you're paying is greater than the item's total cost or the pending amount."], 400);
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
                #now we will make status change or will add some data in related tables
                #1 . in payment table add payment data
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
                    'bill_no'                   => 'MFD' .'_'. substr(intval(microtime(true) * 1000), -5) . rand(0, 9),
                    'gst_amount'                =>  isset($gstAmountIs) ? $gstAmountIs : 0,
                    'added_by'                  =>  $this->authInfo->getUserId() ?? Auth::user()->id,
                    'payment_category_status'   =>  3 //for credit bill payment
                ];
                $currentPaymentMade  = $totalPaidAmount;
                $this->payment->create($paymentData);
                    $olderPayments = $this->payment->where('customer_id',$request->customer_id)->get();
                    if($olderPayments)
                    {
                        $latestPaidAmount  = $olderPayments->sum('paid_amount');
                    }
                    $customer = $this->customer->firstWhere('id',$request->customer_id);
                    $outstandingbalance =  isset($customer) ? $this->getOutStandingBalance($customer->slug) : 0;
                    DB::commit();
                return response()->json(['status' => true,'data_saved' => true, 'success' => "Advance payment recieved successfully",'totalAmountPaid' => isset($latestPaidAmount) ? (int)($latestPaidAmount) : 0,'currentPaymentMade' => $currentPaymentMade ?? 0,'outstandingbalance' => $outstandingbalance ?? 0,'salesman' => isset($order1->salesman->name) ? $order1->salesman->name : 'NA'],200);
    }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' payCreditBill() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
}

/********************  Credit Bill *************** */
/**
     * @method helps to get credit bills list
     * @param takes customer slug
     * @return datatable
     */
    public function CreditBill(Request $request,$customerSlug)
    {
        try{
            $backUrlReferer = $request->header('referer');
            $customer       = $this->customer->withSum('orders as total_order_pay_amount','total_payment')
                                       ->withSum('getPayments as t_paid_amount' ,'paid_amount')
                                       ->firstWhere('slug',$customerSlug);
            if(!$customer)
            {
                $notification = [
                    'alert-type' => "error",
                    'message'    => 'An error occurred. Please try again later.',
                ];
                return redirect()->back()->with($notification);
            }
       
            $orderLists = $this->order->with(['orderDetail', 'salesman', 'getPayments', 'customer'])
                                        ->withSum('getPayments as t_paid_amount', 'paid_amount')
                                        ->havingRaw('total_payment - t_paid_amount > 0')
                                        ->where(['customer_id'=> $customer->id,'status' => 1]);
            if(!$orderLists)
            {
                $notification = [
                    'alert-type' => "error",
                    'message'    => 'An error occurred. Please try again later.',
                ];
                return redirect()->back()->with($notification);
            }
            $outstandingbalance =  $this->getOutStandingBalance($customerSlug);
            if($request->ajax())
            {
                $orderListData = DataTables::of($orderLists)
                                 ->addColumn('pending',function($row){
                                    return ($row->total_payment - $row->t_paid_amount) ?? 0;
                                 })
                                 ->editColumn('delivery_date',function($row){
                                    return date('d-m-Y',strtotime($row->delivery_date));
                                 })
                                 ->editColumn('created_at',function($row){
                                    return date('d-m-Y',strtotime($row->created_at));
                                 })
                                 ->addColumn('action',function($row){
                                    return  '<div class="table_view_icon">
                                                    <a onclick="openPayModal('.addslashes($row->order_no).','.addslashes($row->total_payment).','.addslashes($row->t_paid_amount).','.addslashes($row->advance_payment).',\''.$row->slug.'\',\''.$row->salesman->name.'\')"
                                                        class="user_link mr-3"> Pay</a>
                                                    <a class="view_icon_table" title="View"
                                                        href="'. route('credit-bill-history-list',['id' => $row->slug]) .'">
                                                        <img src="'. url('/assets/images/view-icon.svg') .'"
                                                            alt="view-icon">
                                                    </a>
                                            </div>';
                                 })
                                 ->rawColumns(['pending','action','delivery_date','created_at'])
                                 ->make(true);
                return $orderListData;
            }
            return view('Billing.creditBill.credit-bill')->with(['customer' => $customer,'outstandingbalance' => $outstandingbalance ?? 0,'backUrlReferer' => $backUrlReferer]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' CreditBill() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to get the credit bill history page (GET)
     * @param takes customer slug
     * @return view
     */
    public function CreditBillHistoryList($orderSlug,Request $request)
    {
        try{
            $backUrlReferer  = $request->header('referer');
           $order =  $this->order->with('customer')->firstWhere('slug',$orderSlug);
           if(!$order)
           {
                $notification = [
                    'message'    => "Order not found",
                    'alert-type' => "error",
                ];
                return redirect()->back()->with($notification);
           }
            $customer  = $order->customer;
            $paymentRelatedToOrder = $this->payment->with('getOrder')->where('order_id',$order->id);
            if($request->ajax())
            {
                $paymentHistory =  DataTables::of($paymentRelatedToOrder)
                ->editColumn('order_no',function($row){
                    return isset($row->getOrder) ? $row->getOrder->order_no : 'NA';
                })
                ->editColumn('total_payment',function($row){
                    return isset($row->getOrder) ? $row->getOrder->total_payment : 0;
                })
                ->editColumn('pending',function($row){
                    return isset($row->getOrder) ? (($row->getOrder->total_payment - $row->paid_amount) ?? 0) : 0;
                })
                ->editColumn('created_at',function($row){
                    return date('d-m-Y',strtotime($row->created_at));
                })
                ->editColumn('payment_category_status',function($row){
                    if($row->payment_category_status == 2)
                    {
                        return "At Delivery";
                    }elseif($row->payment_category_status == 3)
                    {
                        return "At Credit Bill";
                    }else{
                        return "---";
                    }
                 })
                ->editColumn('payment_type',function($row){
                    if(isset($row->payment_type) && !empty($row->payment_type))
                    {
                        $paymentType = json_decode($row->payment_type,true);
                        $paymentMode = [];
                        foreach($paymentType as $type)
                        {
                            $paymentMode[] = $type == '1' ? "Cash Payment" :
                             ($type == '2' ? "Card Payment" : 
                             ($type == '3' ? "Upi Payment" :
                              "Credit Coupon payment"));
                        }
                        return $paymentMode;
                    }
                    return "NA";
               })
                ->rawColumns(['order_no','total_payment','pending','created_at'])
                ->make(true);
                return $paymentHistory;
            }
            // $customerWithAllOrderAndRelatedPayments = $this->customer->withSum('orders as total_order_pay_amount','total_payment')
            //                                                             ->withSum('getPayments as t_paid_amount' ,'paid_amount')
            //                                                             ->withSum('fabricOrders as t_fabric_amount','total_amount')
            //                                                             ->firstWhere('slug',$customer->slug);
            $outstandingPayment = $this->getOutStandingBalance($customer->slug);
            return view('Billing.creditBill.credit-bill-history-list')->with(['customer' => $customer,'outstandingPayment' => $outstandingPayment,'backUrlReferer' => $backUrlReferer]);
        }
        catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' CreditBillHistoryList() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    
    }
    /**
     * @method helps to render partial views (GET)
     * @param request
     * @return table html
     */
    public function renderBillPartialView(Request $request)
    {
        try{
            if($request->id == "pending_tab")
            {
                $table_view = view('Billing.advanceCustomer.fabricBillHistory')->render();
                return response()->json(['status' => true, 'id' => 'pending_tab', 'table_view' => $table_view]);
            }
            else{
                $table_view = view('Billing.advanceCustomer.orderBillHistory')->render();
                return response()->json(['status' => true, 'id' => 'complete_tab', 'table_view' => $table_view]);
            }
        } catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in renderBillPartialView()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to render CreditBillPartialView  (GET)
     * @param request
     * @return table html
     */
    public function renderCreditBillPartialView(Request $request)
    {
        try{
            if($request->id == "pending_tab")
            {
                $table_view = view('Billing.creditBill.fabricCreditBill')->render();
                return response()->json(['status' => true, 'id' => 'pending_tab', 'table_view' => $table_view]);
            }
            else{
                $table_view = view('Billing.creditBill.orderCreditBill')->render();
                return response()->json(['status' => true, 'id' => 'complete_tab', 'table_view' => $table_view]);
            }
        } catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in renderCreditBillPartialView()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }

    /************ fabric credit bill **************/
    /**
     * @method helps to show fabric credit bill page  (GET)
     * @param request with customer slug
     * @return DataTable
     */
    public function fabricCreditBill(Request $request,$customerSlug)
    {
        try{
            $customer = $this->customer->withSum('fabricOrders as total_order_pay_amount','total_amount')
                                        ->withSum(['getPayments as t_paid_amount' => function($query){
                                            $query->whereNotNull('fabric_selling_order_id');
                                        }],'paid_amount')
                                       ->firstWhere('slug',$customerSlug);
            if(!$customer)
            {
                $notification = [
                    'alert-type' => "error",
                    'message'    => 'An error occurred. Please try again later.',
                ];
                return redirect()->back()->with($notification);
            }

            $fabricOrderLists = $this->fabricSelling->with(['fbOrderDetail','getSalesman','getPayments','customer'])
                                                    ->withSum(['getPayments as t_paid_amount' => function($query){
                                                        $query->whereNotNull('fabric_selling_order_id');
                                                    }],'paid_amount')
                                                    ->havingRaw('total_amount - t_paid_amount > 0')
                                                    ->where('customer_id',$customer->id);
            if(!$fabricOrderLists)
            {
                $notification = [
                    'alert-type' => "error",
                    'message'    => 'An error occurred. Please try again later.',
                ];
                return redirect()->back()->with($notification);
            }
            if($request->ajax())
            {
                $orderListData = DataTables::of($fabricOrderLists)
                                 ->addColumn('pending',function($row){
                                    return ($row->total_amount - $row->t_paid_amount) ?? 0;
                                 })
                                 ->editColumn('created_at',function($row){
                                    return date('d-m-Y',strtotime($row->created_at));
                                 })
                                 ->addColumn('action',function($row){
                                    return  '<div class="table_view_icon">
                                                    <a onclick="openFabricPayModal('.addslashes($row->order_no).','.addslashes($row->total_amount).','.addslashes($row->t_paid_amount).',\''.$row->getSalesman->name.'\',\''.$row->slug.'\')"
                                                        class="user_link mr-3"> Pay</a>
                                                    <a class="view_icon_table" title="View"
                                                        href="'. route('fabric-selling-credit-bill-history-list',['id' => $row->slug]) .'">
                                                        <img src="'. url('/assets/images/view-icon.svg') .'"
                                                            alt="view-icon">
                                                    </a>
                                            </div>';
                                 })
                                 ->rawColumns(['pending','action','created_at'])
                                 ->make(true);
                return $orderListData;
            }
            return view('Billing.creditBill.credit-bill')->with(['customer' => $customer,'pay_for' => "fabric_credit"]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' fabricCreditBill() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to show fabric selling credit bill history list page (GET)
     * @param request with fabric selling order slug
     * @return DataTable
     */
    public function fsCreditBillHistoryList($fsOrderSlug,Request $request)
    {
        try{
            $fOrder =  $this->fabricSelling->with('customer')->firstWhere('slug',$fsOrderSlug);
            if(!$fOrder)
            {
                 $notification = [
                     'message'    => "Order not found",
                     'alert-type' => "error",
                 ];
                 return redirect()->back()->with($notification);
            }
             $customer  = $fOrder->customer;
             $paymentRelatedToOrder = $this->payment->with('fabricSellingOrder')
                                                    ->where('fabric_selling_order_id',$fOrder->id);
             if($request->ajax())
             {
                 $paymentHistory =  DataTables::of($paymentRelatedToOrder)
                 ->editColumn('order_no',function($row){
                     return isset($row->fabricSellingOrder) ? $row->fabricSellingOrder->order_no : 'NA';
                 })
                 ->editColumn('total_amount',function($row){
                     return isset($row->fabricSellingOrder) ? $row->fabricSellingOrder->total_amount : 0;
                 })
                 ->editColumn('pending',function($row){
                     return isset($row->fabricSellingOrder) ? (($row->fabricSellingOrder->total_amount - $row->paid_amount) ?? 0) : 0;
                 })
                 ->editColumn('created_at',function($row){
                     return date('d-m-Y',strtotime($row->created_at));
                 })
                 ->editColumn('payment_category_status',function($row){
                    if($row->payment_category_status == 2)
                    {
                        return "At Delivery";
                    }elseif($row->payment_category_status == 3)
                    {
                        return "At Credit Bill";
                    }else{
                        return "---";
                    }
                 })
                 ->editColumn('payment_type',function($row){
                     if(isset($row->payment_type) && !empty($row->payment_type))
                     {
                         $paymentType = json_decode($row->payment_type,true);
                         $paymentMode = [];
                         foreach($paymentType as $type)
                         {
                             $paymentMode[] = $type == '1' ? "Cash Payment" :
                              ($type == '2' ? "Card Payment" : 
                              ($type == '3' ? "Upi Payment" :
                               "Credit Coupon payment"));
                         }
                         return $paymentMode;
                     }
                     return "NA";
                })
                 ->rawColumns(['order_no','total_amount','pending','created_at'])
                 ->make(true);
                 return $paymentHistory;
             }
             $outstandingPayment = $this->getOutStandingBalance($customer->slug);
             return view('Billing.creditBill.fabricCreditBillHistory')->with(['customer' => $customer,'outstandingPayment' => $outstandingPayment]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' fsCreditBillHistoryList() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to pay the fabric credit bill
     * @param request
     * @return json response
     */
    public function submitFabricCreditBill(Request $request)
    {
        DB::beginTransaction();
        try{
            $paymentType        = [];
            $paidAmountArray    = [];

            $upiAmount          = $request->upiAmount;
            $cardAmount         = $request->cardAmount;
            $cashAmount         = $request->cashAmount;
            $fabricOrderSlug    = $request->order_slug;
            $needToPay          = $request->pending_payment;

            $fabricOrder = $this->fabricSelling->with('getSalesman')->firstWhere(['slug' => $fabricOrderSlug, 'customer_id' => $request->customer_id]);
            if (!$fabricOrder) {
                return response()->json(['status' => false, 'error' => "Fabric order not found"], 404);
            }
           
            $orderTotalAmount   = $fabricOrder->total_amount;
            $needToPay          = isset($needToPay) ? $needToPay : 0 ;

            if(!isset($upiAmount) && !isset($cashAmount) && !isset($cardAmount))
            {
                return response()->json(['status' => false, 'error' => "Please choose one of the payment option and fill some amount"], 400);
            }
           
            $totalPaidAmount = (isset($upiAmount) ? (int)$upiAmount : 0) + (isset($cardAmount) ? (int)$cardAmount : 0) + (isset($cashAmount) ? (int)$cashAmount : 0);

            if( $totalPaidAmount > $needToPay)
            {
                return response()->json(['status' => false, 'error' => "The amount you're paying is greater than the item's total cost or the pending amount."], 400);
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
            #now we will make status change or will add some data in related tables
            #1 . in payment table add payment data
            $amountWithoutGst = $this->calculateActualAmount($orderTotalAmount);
            $gstAmountIs      = $orderTotalAmount - (int)$amountWithoutGst;
    
            $paymentData = [
                'slug'                      => str()->random(15),
                'fabric_selling_order_id'   => $fabricOrder->id,
                'customer_id'               => $request->customer_id,
                'amount_with_payment_type'  => json_encode($paidAmountArray),
                'paid_amount'               => isset($totalPaidAmount) ? (int)($totalPaidAmount) : 0 ,
                'payment_type'              => json_encode($paymentType),
                'payment_status'            =>  2,
                'bill_no'                   => 'MFD' .'_'. substr(intval(microtime(true) * 1000), -5) . rand(0, 9),
                'gst_amount'                =>  isset($gstAmountIs) ? $gstAmountIs : 0,
                'added_by'                  =>  $this->authInfo->getUserId() ?? Auth::user()->id,
                'payment_category_status'   =>  3 //for credit payment
            ];
                $currentPaymentMade  = $totalPaidAmount;
                $this->payment->create($paymentData);

                $olderPayments = $this->payment->where('customer_id',$request->customer_id)->get();
                if($olderPayments)
                {
                    $latestPaidAmount  = $olderPayments->sum('paid_amount');
                }
                $customer = $this->customer->firstWhere('id',$request->customer_id);
                $outstandingbalance =  isset($customer) ? $this->getOutStandingBalance($customer->slug) : 0;
                DB::commit();
            return response()->json(['status' => true,'data_saved' => true, 'success' => "Advance payment recieved successfully",'totalAmountPaid' => isset($latestPaidAmount) ? (int)($latestPaidAmount) : 0,'currentPaymentMade' => $currentPaymentMade ?? 0,'outstandingbalance' => $outstandingbalance,'salesman' => isset($fabricOrder->getSalesman) ? $fabricOrder->getSalesman->name : 'NA'],200);
        }catch(\Throwable $e)
            {
                $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' payCreditBill() function','MFD_Web');
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                ];
                return redirect()->back()->with($notification);
            }
    }
    /**
     * @method helps to get total outstanding of that customer
     * @param customer slug
     * @return TotalOutstandingBalance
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


    // bill pdf view
    public function billPdfView(Request $request)
    {
        try{
           $billNumber     = $request->bill_no;
           $paymentAt      = $request->paymentAt;
           $paymentData    = $this->payment->with('getOrder','getOrder.customer','getOrder.orderDetail')->firstWhere('bill_no',$billNumber);
            
           if(!$paymentData)
           {
               $notification = [
                   'alert-type' => 'error',
                   'message'    => "Payment Data not found !!",
                ];
                return redirect()->back()->with($notification);
            }
            $allItems             = $paymentData->getOrder->orderDetail->pluck('id');
            $deliveredItemsArr    = $paymentData->getorder->orderDetail->where('status',0)->pluck('id')->toArray();
            $itemAtDeliveryArr    = $this->orderItemStatus->whereIn('item_id',$allItems)->where(['delivery_status'=> 5,'billing_status' => 1])->pluck('item_id')->toArray();

            $customer             = $this->customer->firstWhere('id',$paymentData->customer_id);
            $outstandingAmount    = $this->billDashboard->getOutStandingBalance($customer->slug);

            $paymentArray         = json_decode($paymentData->amount_with_payment_type,true);
            $cashAmount           = array_key_exists('cash',$paymentArray) ? $paymentArray['cash'] : 0;
            $upiAmount            = array_key_exists('upi',$paymentArray) ? $paymentArray['upi'] : 0;
            $cardAmount           = array_key_exists('card',$paymentArray) ? $paymentArray['card'] : 0;

            $orderId                = $paymentData->getOrder->id;
            $totalPaidAmountOfOrderAtDelivery  = $this->payment->where(['order_id' => $orderId,'payment_category_status' => 2])->sum('paid_amount');
            $data                 = [
                                        'paymentData'                      => $paymentData,
                                        'outstandingAmount'                => $outstandingAmount,
                                        'cashAmount'                       => $cashAmount,
                                        'upiAmount'                        => $upiAmount,
                                        'cardAmount'                       => $cardAmount,
                                        'deliveredItemsArr'                => $deliveredItemsArr ,
                                        'itemAtDeliveryArr'                => $itemAtDeliveryArr,
                                        'totalPaidAmountOfOrderAtDelivery' => $totalPaidAmountOfOrderAtDelivery ?? 0
                                     ];
            $orderId = isset($paymentData->getOrder) ? $paymentData->getOrder->id : null;
            $totalPaidAmountOfOrder = $this->payment->where('order_id',$orderId)->sum('paid_amount');

            $data['totalPaidAmountOfOrder'] = $totalPaidAmountOfOrder;
           switch ($paymentAt)
           {
                case "1" :
                           $table_view = view('pdfBillView.advance')->with($data)->render();
                           return response()->json(['status' => true, 'table_view' => $table_view]);
                  break;
                case "2" :
                           $table_view = view('pdfBillView.delivery')->with($data)->render();
                           return response()->json(['status' => true, 'table_view' => $table_view]);
                    break;
                case "3" : 
                           $table_view = view('pdfBillView.credit')->with($data)->render();
                           return response()->json(['status' => true, 'table_view' => $table_view]);
                    break;        
           }
        }
        catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' billPdfView() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
}
