<?php

namespace App\Http\Controllers\Web\Billing;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CreditCoupon;
use App\Models\Customer;
use App\Models\FabricSelling;
use App\Models\FabricSellingItem;
use App\Models\Inventory;
use App\Models\InventoryHistory;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderItemStatus;
use App\Models\Payment;
use App\Services\AuthInfo;
use App\Services\BillDashboard;
use App\Services\LogServices;
use App\Trait\StatusTrait;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

use function Laravel\Prompts\alert;

class FabricSellingController extends Controller
{
    use StatusTrait;

    #Bind Customer Model
    protected $customer;

    #Bind LogServices
    protected $logServices;

    #Name of Controller
    protected $controller = "FabricSellingController";

    #Bind Credit Coupon Model
    protected $creditCoupon;

    #Bind AuthInfo Service;
    protected $authInfo;

    #Bind Payment Model
    protected $payment;

    #Bind Inventory Model
    protected $inventory;

    #Bind fabric Selling Model
    protected $fabricSelling;

    #Bind fabric selling items model
    protected $fabricSellingItems;

    #Bind Inventory History Model
    protected $inventoryHistory;

    #Bind Notification Model
    protected $notification;

    #Bind bill dashboard services
    protected $billDashboard;

    public function __construct(LogServices $logServices,Customer $customer,CreditCoupon $creditCoupon,AuthInfo $authInfo,
                                        Payment $payment,Inventory $inventory,FabricSelling $fabricSelling,
                                        FabricSellingItem $fabricSellingItems,InventoryHistory $inventoryHistory,
                                        Notification $notification,BillDashboard $billDashboard
                                    )
    {
        $this->customer            = $customer;
        $this->logServices         = $logServices;
        $this->creditCoupon        = $creditCoupon;
        $this->authInfo            = $authInfo;
        $this->payment             = $payment;
        $this->inventory           = $inventory;
        $this->fabricSelling       = $fabricSelling;
        $this->fabricSellingItems  = $fabricSellingItems;
        $this->inventoryHistory    = $inventoryHistory;
        $this->notification        = $notification;
        $this->billDashboard       = $billDashboard;
    }
    /**
     * @method helps to get the list of fabric selling customers (GET)
     * @param takes $request
     * @return dataTable
     */
    public function FabricSelling(Request $request)
    {
        try{
           $fabricCustomers = $this->fabricSelling->with('getFabricSellingItems','getSalesman','customer')->orderBy('created_at','DESC');
           if(!$fabricCustomers)
           {
                $notification = [
                    'message'    => "Data not found",
                    'alert-type' => "error",
                ];
                return redirect()->back()->with($notification);
           }
            if($request->ajax())
            {
                $customersList = DataTables::of($fabricCustomers)
                ->editColumn('customer_name',function($row){
                    return '
                    <div class="Trial_Image">
                         <a title=" View Fabric Selling Details" class="user_link" href="'. route('fabric-selling-details',['id' => $row->slug]) .'">
                                             '. $row->customer->name ?? 'NA'.'
                                     </a>
                    </div>';
                })
                ->addColumn('avtar',function($row) {
                    $imageUrl = isset($row->customer->avtar) ? $this->imageBaseurl.$row->customer->avtar : url('/assets/images/profile2.jpg');
                    return '
                    <div class="Trial_Image">
                        <a  href="#" data-bs-toggle="modal" data-bs-target="#imageModal" onclick="imageEnlarge(\''.$imageUrl.'\')">
                            <img class="Design_Image_td" src="'.$imageUrl.'" alt="Customer Image">
                        </a>
                    </div>';
                })
                ->editColumn('payment_status',function($row){
                    if($row->payment_status == 0)
                    {
                        return '<p class="panding_status">Pending</p>';
                    }else{          
                        return  '<p class="paid_status">Paid</p>';
                    }
                })
                ->editColumn('added_by',function($row){
                    return isset($row->getSalesman) ? $row->getSalesman->name : 'NA';
                })
                ->filterColumn('customer_name', function($query, $keyword) {
                    $query->whereHas('customer', function($query) use ($keyword) {
                        $query->whereRaw("name like ?", ["%{$keyword}%"]);
                    });
                })
                ->rawColumns(['added_by','payment_status','customer_name','avtar'])
                ->make(true);
                return $customersList;
            }
            return view('Billing.fabricSelling.fabric-selling');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' FabricSelling() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
     /**
     * @method helps to get the detail of fabric (GET)
     * @param takes slug of fabric selling
     * @return view
     */
    public function FabricSellingDetails($fabricSellingSlug)
    {
        try{
            $fabricCustmer  = $this->fabricSelling->with('getSalesman','customer')->firstWhere('slug',$fabricSellingSlug);
            if(!$fabricCustmer)
            {
                $notification = [
                    'message'    => "Custmer not found!!",
                    'alert-type' => "error",
                ];
                return redirect()->back()->with($notification);
            }
           $relatedItems =  $this->fabricSellingItems->with('getInventory')->where('fabric_selling_id',$fabricCustmer->id)->get();
           if(!$relatedItems)
           {
                $notification = [
                    'message'    => "Item's details not found!!",
                    'alert-type' => "error",
                ];
                return redirect()->back()->with($notification);
           }
            $payment           = $this->payment->where('fabric_selling_order_id',$fabricCustmer->id)->get();
            $totalPaidAmount   = isset($payment) ? $payment->sum('paid_amount') : 0;
            $totalOutStanding  = $this->billDashboard->getOutStandingBalance($fabricCustmer->customer->slug);

            if((int)$fabricCustmer->total_amount == $totalPaidAmount)
            {
                //make flag true means payment fully done
                $fullPaymentDone = true;
            }else{
                $fullPaymentDone = false;
            }
            return view('Billing.fabricSelling.fabric-selling-details')->with(['relatedItems' => $relatedItems,'fabricCustomer' => $fabricCustmer,'fullPaymentDone' => $fullPaymentDone,'totalPaidAmount' => $totalPaidAmount,'totalOutStanding' => $totalOutStanding]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' FabricSellingDetails() function','MFD_Web');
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
    public function fabricSellingPaymentRecieved(Request $request)
    {
        DB::beginTransaction();
        try{
            $paymentType        = [];
            $paidAmountArray    = [];

            $upiAmount          = $request->upiAmount;
            $cardAmount         = $request->cardAmount;
            $cashAmount         = $request->cashAmount;
            $fabricSellingSlug  = $request->fabric_selling_slug;
            $couponCode         = $request->couponCode;
            $creditCouponAmount = $request->creditCouponAmount;

            $fabricSellingOrder = $this->fabricSelling->with('getFabricSellingItems','customer')->firstWhere(['slug' => $fabricSellingSlug]);
            
            if (!$fabricSellingOrder) {
                return response()->json(['status' => false, 'error' => "Order not found"], 404);
            }
            $orderTotalAmount      = $fabricSellingOrder->total_amount;
            $minAmountRequired     = $orderTotalAmount;

            if(!isset($upiAmount) && !isset($cashAmount) &&  !isset($creditCouponAmount) && !isset($cardAmount))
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

            $totalPaidAmount = (isset($upiAmount) ? (int)$upiAmount : 0) + (isset($cardAmount) ? (int)$cardAmount : 0) + (isset($cashAmount) ? (int)$cashAmount : 0)  + (isset($creditCouponAmount) ? (int)$creditCouponAmount : 0);
            if($totalPaidAmount < $minAmountRequired)
            {
                return response()->json(['status' => false, 'error' => "The amount you're paying is lower than the item's total cost which is" ." ₹". number_format($minAmountRequired,2) ."."], 400);
            }
            if( $totalPaidAmount > $orderTotalAmount)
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
            $actualPaymentWithoutCoupon = $totalPaidAmount - (isset($request->creditCouponAmount) ? (int)$creditCouponAmount : 0);
            $creditCouponAmount = isset($request->creditCouponAmount) ? $creditCouponAmount : '';

            $data = [
                'payment_status'         => 1, 
                'updated_by'             => $this->authInfo->getUserId() ?? Auth::user()->id
            ];
            $creditCoupon = isset($couponCode) ? $couponCode : null;
            if($creditCoupon)
            {
                $data['credit_coupon']         = $creditCoupon;
                $data['credit_coupon_amount']  = $creditCouponAmount ?? 0;

                 #2 make credit coupon inactive
                    $creditCouponData = [
                              'status'                   => 0,
                              'fabric_selling_order_id'  => $fabricSellingOrder->id, 
                    ];
                   $firstCreditCoupon =  $this->creditCoupon->firstWhere(['coupon_code' => $creditCoupon,'customer_id' => $request->customer_id]);
                                            $firstCreditCoupon->update($creditCouponData);
            }
            $this->fabricSelling->where('slug',$fabricSellingSlug)->update($data);

            #4 . in payment table add payment data
            $amountWithoutGst = $this->calculateActualAmount($orderTotalAmount);
            $gstAmountIs      = $orderTotalAmount - (int)$amountWithoutGst;
    
            $paymentData = [
                'slug'                      => str()->random(10),
                'fabric_selling_order_id'   => $fabricSellingOrder->id,
                'customer_id'               => $request->customer_id,
                'amount_with_payment_type'  => json_encode($paidAmountArray),
                'paid_amount'               => isset($actualPaymentWithoutCoupon) ? (int)($actualPaymentWithoutCoupon) : 0 ,
                'payment_type'              => json_encode($paymentType),
                'payment_status'            =>  2,
                'bill_no'                   => 'MFD' .'_'. substr(intval(microtime(true) * 1000), -5) . rand(0, 9),
                'gst_amount'                =>  isset($gstAmountIs) ? $gstAmountIs : 0,
                'added_by'                  =>  $this->authInfo->getUserId() ?? Auth::user()->id,
                'credit_coupon_id'          =>  $creditCoupon ? $firstCreditCoupon->id : null,
                'payment_category_status'   =>  2 //for delivery payment
            ];
            $this->payment->create($paymentData);
             #reduce inventory qty after payment
             $allItemsRelatedToFabricSellingOrder = $fabricSellingOrder->getFabricSellingItems;
             if(isset($allItemsRelatedToFabricSellingOrder) && sizeof($allItemsRelatedToFabricSellingOrder) > 0)
             {
                foreach($allItemsRelatedToFabricSellingOrder as $item)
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
                            'order_type'    => 2,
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
             $initialPayment = $this->payment->where('fabric_selling_order_id',$fabricSellingOrder->id)->get();
             if($initialPayment)
             {
                 $tillPaidAmount  = $initialPayment->sum('paid_amount');
             }
             #Create Notification for order create after payment done
             $notificationData = [
                    'type'         => 2,
                    'order_id'     => $fabricSellingOrder->id,
                    'description'  => $fabricSellingOrder->order_no."-Order Created Successfully." ??'',
             ];
             $this->notification->create($notificationData);
             $totalOutStanding  = $this->billDashboard->getOutStandingBalance($fabricSellingOrder->customer->slug);
             DB::commit();
            return response()->json(['status' => true,'data_saved' => true, 'success' => "Payment recieved successfully",'totalAmountPaid' => isset($tillPaidAmount) ? (int)($tillPaidAmount) : 0,'totalOutStanding' => $totalOutStanding ?? 0 ],200);
        }catch(\Throwable $e)
        {
            DB::rollBack();
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' fabricSellingPaymentRecieved() function','MFD_Web');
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
     * @method helps to get fabric selling billing history page (GET)
     * @param fabric selling slug
     * @return datatable
     */
    // public function getBillHistory($fabricSellingSlug,Request $request)
    public function getBillHistory(Request $request,$customerSlug)
    {
        try{
             $referer = $request->header('referer');                                  
             $customer = $this->customer->with('fabricOrders','fabricOrders.getFabricSellingItems')
                                        ->withSum(['getPayments as t_paid_amount' => function($query){
                                            $query->whereNotNull('fabric_selling_order_id');
                                        }],'paid_amount')
                                        ->firstWhere('slug',$customerSlug);

            if(!$customer)
            {
                $notification = [
                    'message'    => "Customer no found!!",
                    'alert-type' => "error",
                ];
                return redirect()->back()->with($notification);
            }
           
            $fabricSellingBillHistory = $this->payment->with('fabricSellingOrder','fabricSellingOrder.getFabricSellingItems')->where('customer_id',$customer->id)->whereNotNull('fabric_selling_order_id')->orderBy('created_at','DESC');
            if($request->ajax())
            {
                $billData = DataTables::of($fabricSellingBillHistory)
                ->editColumn('total_item',function($row){
                    return isset($row->fabricSellingOrder->getFabricSellingItems) ? count($row->fabricSellingOrder->getFabricSellingItems) : 0;
                })
                // ->editColumn('payment_type',function($row){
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
                // })
                   ->addColumn('amount_with_payment_type', function($row) {
                        if (!empty($row->amount_with_payment_type)) {
                            $payment = json_decode($row->amount_with_payment_type, true);

                            $output = [];
                            if(isset($payment) && sizeof($payment) > 0)
                            {
                             foreach ($payment as $key => $value) {
                                $output[] = ucfirst($key) . ': ' . "₹" . number_format($value, 2);
                              }
                               return implode('<br>', $output);
                            }
                            return 'Credit Coupon';
                        }
                        return '---'; 
                       })
                        ->addColumn('credit_coupon',function($row)
                        {
                            if(isset($row->credit_coupon_id))
                            {
                               $creditCoupon =  $this->creditCoupon->firstWhere('id',$row->credit_coupon_id);
                               return isset($creditCoupon->coupon_code) ? $creditCoupon->coupon_code :  '---';
                            }
                            return '---';
                        })
                        ->addColumn('credit_coupon_amount',function($row)
                        {
                            if(isset($row->credit_coupon_id))
                            {
                               $creditCoupon =  $this->creditCoupon->firstWhere('id',$row->credit_coupon_id);
                               return isset($creditCoupon->credit_amount) ? number_format($creditCoupon->credit_amount,2)  : '---';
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
                ->editColumn('fabric_selling_order_id',function($row){
                    return isset($row->fabricSellingOrder) ? $row->fabricSellingOrder->order_no : '--';
               })
                ->editColumn('created_at',function($row){
                    return date('d-m-Y',strtotime($row->created_at));
                })
                ->editColumn('total_amount',function($row){
                    return isset($row->fabricSellingOrder) ? $row->fabricSellingOrder->total_amount : 0;
                })
                ->addColumn ('action',function($row){
                     return  '<div class="table_view_icon">
                                <a title="Print Bill Detail" class="view_icon_table" title="View"
                                    onclick="openFabricSellingBillModal(\''.$row->bill_no.'\',\''.$row->payment_category_status.'\')">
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
                ->rawColumns(['total_item','payment_at','total_amount','amount_with_payment_type','created_at','action','fabric_selling_order_id','credit_coupon','credit_coupon_amount'])
                ->make(true);
                return $billData;
            }
            // return view('Billing.fabricSelling.billingHistory')->with(['referer' => $referer]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' getBillHistory() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to get the bill details of fabric selling order
     * @param takes bill no and payment category status
     * @return view
     */
    public function getFabricSellingBill(Request $request)
    {
        try{

           $billNumber     = $request->bill_no;
           $paymentAt      = $request->paymentAt;
           $paymentData    = $this->payment->with('fabricSellingOrder','fabricSellingOrder.customer','fabricSellingOrder.fbOrderDetail','fabricSellingOrder.getSalesman')->firstWhere('bill_no',$billNumber);
            
           if(!$paymentData)
           {
               $notification = [
                   'alert-type' => 'error',
                   'message'    => "Payment Data not found !!",
                ];
                return redirect()->back()->with($notification);
            }
        
            $customer             = $this->customer->firstWhere('id',$paymentData->customer_id);
            $outstandingAmount    = $this->billDashboard->getOutStandingBalance($customer->slug);

            $paymentArray         = json_decode($paymentData->amount_with_payment_type,true);
            $cashAmount           = array_key_exists('cash',$paymentArray) ? $paymentArray['cash'] : 0;
            $upiAmount            = array_key_exists('upi',$paymentArray) ? $paymentArray['upi'] : 0;
            $cardAmount           = array_key_exists('card',$paymentArray) ? $paymentArray['card'] : 0;

            $fOrderId             = $paymentData->fabricSellingOrder->id;
            $totalPaidAmountOfOrderAtDelivery  = $this->payment->where(['fabric_selling_order_id' => $fOrderId,'payment_category_status' => 2])->sum('paid_amount');
            $totalPaidAmountOfOrder            = $this->payment->where('fabric_selling_order_id',$fOrderId)->sum('paid_amount');
            $data                 = [
                                        'paymentData'                      => $paymentData,
                                        'outstandingAmount'                => $outstandingAmount,
                                        'cashAmount'                       => $cashAmount,
                                        'upiAmount'                        => $upiAmount,
                                        'cardAmount'                       => $cardAmount,
                                        'totalPaidAmountOfOrderAtDelivery' => $totalPaidAmountOfOrderAtDelivery ?? 0,
                                        'totalPaidAmountOfOrder'           => $totalPaidAmountOfOrder ?? 0
                                     ];
           switch ($paymentAt)
           {
                case "2" :
                           $table_view = view('pdfBillView.fabricBill')->with($data)->render();
                           return response()->json(['status' => true, 'table_view' => $table_view]);
                    break;  
                    case "3" :
                           $table_view = view('pdfBillView.fabricCreditBill')->with($data)->render();
                           return response()->json(['status' => true, 'table_view' => $table_view]);
                    break;  
           }

        }catch(\Throwable $e)
        {
              $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' getFabricSellingBill() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

}
