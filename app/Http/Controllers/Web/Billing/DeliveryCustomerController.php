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
use App\Services\BillDashboard;
use App\Services\LogServices;
use App\Services\Notification_history;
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

    #Bind Bill dashboard service
    protected $billDashboard;

    #Bind Notification and history services
    protected $notificationHistoryServices;

    public function __construct(LogServices $logServices,Customer $customer,Order $order,
                                        CreditCoupon $creditCoupon,OrderItemStatus $orderItemStatus,AuthInfo $authInfo,
                                        Payment $payment,OrderDetail $orderDetail,Notification_history $notificationHistoryServices,
                                        BillDashboard $billDashboard
                                    )
    {
        $this->customer                    = $customer;
        $this->logServices                 = $logServices;
        $this->order                       = $order;
        $this->creditCoupon                = $creditCoupon;
        $this->orderItemStatus             = $orderItemStatus;
        $this->authInfo                    = $authInfo;
        $this->payment                     = $payment;
        $this->orderDetail                 = $orderDetail;
        $this->notificationHistoryServices = $notificationHistoryServices;
        $this->billDashboard               = $billDashboard;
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
            })
            // ->whereHas('orders.orderDetail', function($query){
            //      $query->where('status', 11);
            //     })
                ->whereHas('orders.orderItemStatus', function($query){
                    $query->where(['delivery_status'=> 5,'billing_status' => 1]);
                   })
                ->with([
                    'orders' => function($query){
                        // $query->whereHas('orderDetail',function($query2){
                        //     $query2->where('status', 11);
                        // });
                        $query->whereHas('orderItemStatus',function($query2){
                            $query2->where(['delivery_status'=> 5,'billing_status' => 1]);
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
                        return '<a title="View Delivery Customer Order List" class="user_link" href="'. route('delivery-customer-order-list',['id' => $row->slug]) .'"> '.$row->customer_id.'</a>';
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
                    ->filterColumn('customer_name', function($query, $keyword) {
                        $sql = "name like ?";
                        $query->whereRaw($sql, ["%{$keyword}%"]);
                    })
                    ->rawColumns(['customer_name','customer_id','salesman_name','avtar'])
                    ->make(true);
                    return $customersData;
                }
            return view('Billing.deliveryCustomer.delivery-customer');
        }
        catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' DeliveryCustomer() function','MFD_Web');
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
             $orderSummary = $this->order
            //  ->whereHas('orderDetail',function($query){
            //                                         $query->where('status', 11);
            //                                     })
            ->whereHas('orderItemStatus', function($query){
                $query->where(['delivery_status'=> 5,'billing_status' => 1]);
               })
                                                ->with('salesman')
                                                  ->withSum('getPayments as t_paid_amount' ,'paid_amount')
                                                  ->where([
                                                        'customer_id'            => $customer->id,
                                                        'advance_payment_status' => 1
                                                    ]);
       
            if ($request->ajax()) {
               $orderData = DataTables::of($orderSummary)
                ->editColumn('order_no',function($row){
                        return '<a class="user_link" href="'.route('delivery-customer-details',['id' => $row->slug]).'">'.$row->order_no.'</a>';
                })
                ->editColumn('created_at',function($row){
                        return date('d-m-Y',strtotime($row->created_at));
                })
                ->editColumn('delivery_date',function($row){
                    return date('d-m-Y',strtotime($row->delivery_date));
               })
                 ->editColumn('total_payment',function($row){
                     return number_format($row->total_payment) ?? 0;
               })
                ->editColumn('added_by',function($row){
                        return isset($row->salesman) ? $row->salesman->name : 'NA';
                })
                ->editColumn('advance_payment',function($row){
                    return number_format($row->advance_payment) ?? 0;
                })
                  ->addColumn('paid_amount',function($row){
                    return number_format($row->t_paid_amount) ?? 0;
                })
                ->editColumn('pending_amount',function($row){
                        return number_format((($row->total_payment - $row->t_paid_amount)) ?? 0);
                })
                ->editColumn('status', function($row){
                    if($row->status == 1)
                    {
                        return '<p class="panding_status">Delivered</p>';
                    }else{
                        return '<p class="paid_status">Pending</p>';
                    }
                })
                ->rawColumns(['order_no','created_at','added_by','pending_amount','status','delivery_date','paid_amount'])
                ->make(true);
                    return $orderData;
                    }
            $outstandingbalance =  isset($customer) ? $this->getOutStandingBalance($customerSlug) : 0;
            return view('Billing.deliveryCustomer.customer-delivery-order-list')->with(['customer' => $customer,'outstandingbalance' => $outstandingbalance]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' DeliveryCustomerOrderList() function','MFD_Web');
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
            $backUrl = $request->header('referer');
            $orderSummary = $this->order
            // ->whereHas('orderDetail',function($query){
            //                                         $query->where('status', 11);
            //                                     })
            ->whereHas('orderItemStatus', function($query){
                $query->where(['delivery_status'=> 5,'billing_status' => 1]);
               })
                                                ->with(['salesman','customer','orderDetail.getGarments','orderDetail' => function($query){
                                                    $query->whereHas('getOrderDetailStatus',function($q1){
                                                        $q1->where(['delivery_status'=> 5,'billing_status' => 1]);
                                                    });
                                                }])
                                                ->withSum('getPayments as t_paid_amount' ,'paid_amount')
                                                ->firstWhere([
                                                        'slug'                   => $orderSlug,
                                                        'advance_payment_status' => 1
                                                    ]);
            $totalItemCount      = $this->orderDetail->where('order_id' , $orderSummary->id)->count();
            $deliveredOrderCount = $this->orderDetail->where(['status'=> 0,'order_id' => $orderSummary->id])->count() ?? 0;

            $customer = $this->customer->firstWhere('slug',$orderSummary->customer->slug);
            $outstandingbalance =  isset($customer) ? $this->getOutStandingBalance($customer->slug) : 0;
            if(!$orderSummary)
            {
                 $notification = [
                    'message'    => 'OrderSummary not found.',
                    'alert-type' => 'error'
                    ];
                return redirect()->back()->with($notification);
            }
            return view('Billing.deliveryCustomer.delivery-customer-details')->with(['orderSummary' => $orderSummary,'customer' => $orderSummary->customer,'totalItemCount' => $totalItemCount,'outstandingbalance' => $outstandingbalance ?? 0,'backUrl' => $backUrl,'deliveredOrderCount' => $deliveredOrderCount]);
        }
        catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' DeliveryCustomerDetails() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to take payment while delivery of items
     * @param request
     * @return json response
     */
    public function DeliveryAmountRecieved(Request $request)
    {
        DB::beginTransaction();
        try{
            $paymentType        = [];
            $paidAmountArray    = [];
            $orderDeliveredFlag = false;

            $upiAmount          = $request->upiAmount;
            $cardAmount         = $request->cardAmount;
            $cashAmount         = $request->cashAmount;
            $customerId         = $request->customer_id;
            $couponCode         = $request->couponCode;
            $creditCouponAmount = $request->creditCouponAmount;
            $orderSlug          = $request->order_slug;
            $itemIds            = isset($request->item_ids) ? json_decode($request->item_ids,true) : "";
            $needToPay          = $request->pending_pay;

            $order1 = $this->order->with('customer','orderDetail')->firstWhere(['slug' => $orderSlug, 'customer_id' => $request->customer_id]);
            if (!$order1) {
                return response()->json(['status' => false, 'error' => "Order not found"], 404);
            }
           
            $orderTotalAmount          = $order1->total_payment;
            $needToPay                 = isset($needToPay) ? $needToPay : 0 ;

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

            if($totalPaidAmount < $needToPay)
            {
                return response()->json(['status' => false, 'error' => "The amount you're paying is lower than the item's total cost or the pending amount which is" ." ₹". $needToPay ."."], 400);
            }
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
            if(isset($creditCouponAmount)){
                $paymentType[] = 4;
            }
            
            $advanceAmount      = $totalPaidAmount - (isset($request->creditCouponAmount) ? (int)$creditCouponAmount : 0);
            $creditCouponAmount = isset($request->creditCouponAmount) ? $creditCouponAmount : '';
            #now we will make status change or will add some data in related tables
            #1. in credit coupon  table
            $creditCoupon = isset($couponCode) ? $couponCode : null;
            if($creditCoupon)
            {
                    $creditCouponData = [
                              'status'    => 0,
                              'order_id'  => $order1->id, 
                    ];
                   $usedCreditCoupon =  $this->creditCoupon->firstWhere(['coupon_code' => $creditCoupon,'customer_id' => $request->customer_id]);
                                            $usedCreditCoupon->update($creditCouponData);
            }
          
            #1 . in payment table add payment data
            $amountWithoutGst = $this->calculateActualAmount($orderTotalAmount);
            $gstAmountIs      = $orderTotalAmount - (int)$amountWithoutGst;
    
            $paymentData = [
                'slug'                      => str()->random(10),
                'order_id'                  => $order1->id,
                'item_id'                   => json_encode($itemIds),
                'customer_id'               => $request->customer_id,
                'amount_with_payment_type'  => json_encode($paidAmountArray),
                'paid_amount'               => isset($advanceAmount) ? (int)($advanceAmount) : 0 ,
                'payment_type'              => json_encode($paymentType),
                'payment_status'            =>  2,
                'bill_no'                   => 'MFD' .'_'. substr(intval(microtime(true) * 1000), -5) . rand(0, 9),
                'gst_amount'                =>  isset($gstAmountIs) ? $gstAmountIs : 0,
                'added_by'                  =>  $this->authInfo->getUserId() ?? Auth::user()->id,
                'credit_coupon_id'          =>  $creditCoupon ? $usedCreditCoupon->id : null,
                'payment_category_status'   =>  2 //for delivery payment
            ];
            $this->payment->create($paymentData);

            if(isset($itemIds) && sizeof($itemIds) > 0 && is_array($itemIds))
            {
                foreach($itemIds as $id)
                {
                    #in order detail table
                   $firstOrderDetail =  $this->orderDetail->firstWhere('id',$id);
                   if($firstOrderDetail)
                   {
                        $firstOrderDetail->update(['status' => 0]);
                   }
                    #2.in order item status table
                    $orderItemStatus   =  $this->orderItemStatus->firstWhere('item_id', $id);
                    if($orderItemStatus)
                    {
                        $this->orderItemStatus->where(['order_id'=> $order1->id,'item_id' => $id])->update(['billing_status' => 2,'delivery_status' => 6,'item_current_status' => 13]);
                    }
                    #create notification and history when billing of items done
                    $this->notificationHistoryServices->billingCompletedOfItemsSentByDeliveryMan($firstOrderDetail->order_id,$firstOrderDetail->id);
                }
            }
                #ensuring all item has been delivered or not
                $totalItemsOfOrder     = sizeof($order1->orderDetail);
                $deliveredItemCounts   = $this->orderDetail->where(['status' => 0,'order_id' => $order1->id])->count();

                // dd($totalItemsOfOrder,$deliveredItemCounts);
                if($deliveredItemCounts == $totalItemsOfOrder)
                {
                    #updating the order status
                    $order1->update(['status'=> 1]);
                }
    
                $olderPayments = $this->payment->where('order_id',$order1->id)->get();
                if($olderPayments)
                {
                    $latestPaidAmount  = $olderPayments->sum('paid_amount');
                }
                $outstandingbalance =  isset($order1->customer) ? $this->billDashboard->getOutStandingBalance($order1->customer->slug) : 0;
                DB::commit();
            return response()->json(['status' => true,'data_saved' => true, 'success' => "Payment recieved successfully",'totalAmountPaid' => isset($latestPaidAmount) ? (int)($latestPaidAmount) : 0,'actualPaidAmount' => isset($advanceAmount) ? $advanceAmount : 0 ,'outstandingbalance' => $outstandingbalance],200);

        }catch(\Throwable $e)
        {
            DB::rollBack();
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' DeliveryAmountRecieved() function','MFD_Web');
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

    /**
     * @method helps to complete the flow if pending payment is 0 
     * @param request
     * @return responseInJson
     */
    public function makeProcessComplete(Request $request)
    {
            DB::beginTransaction();
        try{
            $orderSlug          = $request->order_slug;
            $itemIds            = isset($request->item_ids) ? json_decode($request->item_ids,true) : "";

            $order1 = $this->order->with('customer','orderDetail')->firstWhere(['slug' => $orderSlug, 'customer_id' => $request->customer_id]);
            if (!$order1) {
                return response()->json(['status' => false, 'error' => "Order not found"], 404);
            }
           
            if(isset($itemIds) && sizeof($itemIds) > 0 && is_array($itemIds))
            {
                foreach($itemIds as $id)
                {
                    #in order detail table
                   $firstOrderDetail =  $this->orderDetail->firstWhere('id',$id);
                   if($firstOrderDetail)
                   {
                        $firstOrderDetail->update(['status' => 0]);
                   }
                    #2.in order item status table
                    $orderItemStatus   =  $this->orderItemStatus->firstWhere('item_id', $id);
                    if($orderItemStatus)
                    {
                        $this->orderItemStatus->where(['order_id'=> $order1->id,'item_id' => $id])->update(['billing_status' => 2,'delivery_status' => 6,'item_current_status' => 13]);
                    }
                    #create notification and history when billing of items done
                    $this->notificationHistoryServices->billingCompletedOfItemsSentByDeliveryMan($firstOrderDetail->order_id,$firstOrderDetail->id);
                }
            }
                #ensuring all item has been delivered or not
                $totalItemsOfOrder     = sizeof($order1->orderDetail);
                $deliveredItemCounts   = $this->orderDetail->where(['status' => 0,'order_id' => $order1->id])->count();

                // dd($totalItemsOfOrder,$deliveredItemCounts);
                if($deliveredItemCounts == $totalItemsOfOrder)
                {
                    #updating the order status
                    $order1->update(['status'=> 1]);
                }
                DB::commit();
            return response()->json(['status' => true,'data_saved' => true, 'success' => "Payment Completed"],200);

        }catch(\Throwable $e)
        {
             $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' makeProcessComplete() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

}
