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
    /*
     * @method helps to fetch all customers
     * @param request
     * @return data 
     */
    public function AllCustomer(Request $request)
    {
        try{
            $customers = $this->customer->with(['orders' => function($query){
                $query->where('advance_payment_status',1)->select('slug','delivery_date','customer_id','added_by');
            },'orders.orderDetail','orders.salesman','orders.customer'])->orderBy('created_at','DESC');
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
                    return '<a class="user_link" href="'. route('customer-order-list',['id' => $row->slug]) .'"> '.$row->customer_id.'</a>';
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
            $customer   = $this->customer->withSum(['orders as all_orders_total_amount' => function($query){
                                                                                 $query->where('advance_payment_status',1);
                                                                              }],'total_payment')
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
            $orderSummary = $this->order->with('salesman')->where(['customer_id' => $customer->id,'advance_payment_status' => 1]);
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
            $order = $this->order->with(['orderDetail'=> function($query)
            {
                $query->where('status', 9);
            },'orderDetail.getInventory','salesman','customer','orderDetail.getGarments'])->firstWhere('slug', $orderSlug); 
            if(!$order)
            {
                $notification = [
                    'message'    => 'Order detail not found',
                    'alert-type' => 'error'
                    ];
                return redirect()->back()->with($notification,404);   
            } 
           $orderRelatedPayment = $this->payment->where('order_id',$order->id)->get();
           $paidAmount          = $orderRelatedPayment->sum('paid_amount');
           
            return view('Billing.allCustomer.order-history-details')->with(['order' => $order,'paidAmount' => $paidAmount]);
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
     * @method helps to submit advance payment(GET)
     * @param request 
     * @return 
     */
    public function advanceRecieved(Request $request)
    {
        dd($request->all());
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
            $minAdvanceRequired        = $orderTotalAmount * 0.3;

            if(!isset($upiAmount) && !isset($cashAmount) && !isset($cardAmount))
            {
                return response()->json(['status' => false, 'error' => "Please choose one of the payment option and fill some amount"], 400);
            }

            $totalPaidAmount = (isset($upiAmount) ? (int)$upiAmount : 0) + (isset($cardAmount) ? (int)$cardAmount : 0) + (isset($cashAmount) ? (int)$cashAmount : 0);
            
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
            $advanceAmount      = $totalPaidAmount;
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
           $orderUpdateSuccess =  $this->order->where('slug',$request->order_slug)->update($data);
           $orderUpdateSuccess > 0 ? DB::commit() : DB::rollBack();
            #3.in order item status table
            $orderItemStatusData = [
                                        'item_current_status'  => 1,
                                        'inventory_status'     => 1,
            ];
           $orderItemStatus   =  $this->orderItemStatus->firstWhere('order_id', $order1->id);
      
           if($orderItemStatus)
           {
               $orderItemStatusUpdateSuccess =  $this->orderItemStatus->where('order_id', $order1->id)->update($orderItemStatusData);
               $orderItemStatusUpdateSuccess > 0 ? DB::commit() : DB::rollBack();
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
                'bill_no'                   => 'BILL'.rand(2,50),
                'gst_amount'                =>  isset($gstAmountIs) ? $gstAmountIs : 0,
                'added_by'                  =>  $this->authInfo->getUserId() ?? Auth::user()->id,
                'credit_coupon_id'          =>  $creditCoupon ? $firstCreditCoupon->id : null,
            ];
            $paymentDataCreatedSuccess =  $this->payment->create($paymentData);
            $paymentDataCreatedSuccess ? DB::commit() : DB::rollBack();
             #reduce inventory qty after payment
             $allItemsRelatedToOrder = $order1->orderDetail;
             if(isset($allItemsRelatedToOrder) && sizeof($allItemsRelatedToOrder) > 0)
             {
                foreach($allItemsRelatedToOrder as $item)
                {
                   $relevantInventory              =  $this->inventory->firstWhere('id',$item->inventory_id);
                   $inventoryQuantityToUpdate      = $relevantInventory->qty - $item->qty;
                   $relevantInventoryUpdateSuccess = $relevantInventory->update(['qty' => $inventoryQuantityToUpdate]);
                   $relevantInventoryUpdateSuccess > 0 ? DB::commit() : DB::rollBack();
                }   
             }
            return response()->json(['status' => true,'data_saved' => true, 'success' => "Advance payment recieved successfully",'totalAmountPaid' => isset($advanceAmount) ? (int)($advanceAmount) : 0 ],200);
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
}
