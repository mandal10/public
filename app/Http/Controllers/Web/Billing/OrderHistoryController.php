<?php

namespace App\Http\Controllers\Web\Billing;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CreditCoupon;
use App\Models\Customer;
use App\Models\FabricSelling;
use App\Models\Order;
use App\Models\OrderItemStatus;
use App\Models\Payment;
use App\Services\AuthInfo;
use App\Services\BillDashboard;
use App\Services\LogServices;
use App\Trait\StatusTrait;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class OrderHistoryController extends Controller
{
    use StatusTrait;

    #Bind Customer Model
    protected $customer;

    #Bind LogServices
    protected $logServices;

    #Name of Controller
    protected $controller = "OrderHistoryController";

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

    #Bind BillDashBoard Service
    protected $billDashboard;

    #Bind fabric Selling Orders
    protected $fabricSellingOrders;

    public function __construct(LogServices $logServices,Customer $customer,Order $order,CreditCoupon $creditCoupon,OrderItemStatus $orderItemStatus,AuthInfo $authInfo,Payment $payment,BillDashboard $billDashboard,FabricSelling $fabricSellingOrders)
    {
        $this->customer              = $customer;
        $this->logServices           = $logServices;
        $this->order                 = $order;
        $this->creditCoupon          = $creditCoupon;
        $this->orderItemStatus       = $orderItemStatus;
        $this->authInfo              = $authInfo;
        $this->payment               = $payment;
        $this->billDashboard         = $billDashboard;
        $this->fabricSellingOrders   = $fabricSellingOrders;
    }
   
   /**
    * @method helps to get customer order history
    * @param takes slug
    * @return histories
    */
    public function OrderHistory(Request $request,$customerSlug)
    {
        try{
            $backUrlRefferer = $request->header('referer');
            $customer   = $this->customer->withSum('orders as all_orders_total_amount','total_payment')
                                                                ->withSum('getPayments as t_paid_amount' ,'paid_amount')
                                                                ->whereSlug($customerSlug)->first();
            $totalOutStanding  = $this->billDashboard->getOutStandingBalance($customer->slug);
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
                            ->editColumn('delivery_date',function($row){
                                return date('d-m-Y',strtotime($row->delivery_date));
                            })
                            ->editColumn('pending_amount',function($row){
                                return $row->total_payment - $row->advance_payment;
                            })
                            ->editColumn('status', function($row){
                                if($row->status == 1)
                                {
                                    return '<p class="paid_status">Delivered</p>';
                                }else{
                                    return '<p class="panding_status">Pending</p>';
                                }
                            })
                    ->rawColumns(['order_no','created_at','added_by','pending_amount','status','delivery_date'])
                    ->make(true);
               return $orderData;
            }
            return view('Billing.orderHistory.order-history')->with(['customer' => $customer,'totalOutstandingBalance' => $totalOutStanding ?? 0,'backUrlRefferer' => $backUrlRefferer]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' OrderHistory() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to get oustanding breakup
     * @param takes customer slug
     * @return response in json
     */
    public function getOustandingBreakup(Request $request)
    {
        try{
            $customer =  $this->customer->firstWhere('slug',$request->customerSlug);
            if(!$customer)
            {
                return response()->json(['error' => 'Customer not found','status' => false],404);
            }
            $totalOutStanding                    = $this->billDashboard->getOutStandingBalance($customer->slug);
            #Non-Delivered Orders
            $nonDeliveredOrders                  =  $this->order->withSum('getPayments as t_paid_amount' ,'paid_amount')->where(['customer_id' => $customer->id,'status' => 0])->get();
            $nonDeliveredFabricOrders            =  $this->fabricSellingOrders->withSum('getPayments as t_paid_amount' ,'paid_amount')->where(['customer_id' => $customer->id])->whereBetween('status' ,[0,2])->get();


            $totalPaymentOfNonDeliveredOrders    = $nonDeliveredOrders->sum('total_payment') + $nonDeliveredFabricOrders->sum('total_amount');
            $totalPaidAmountOfNonDeliveredOrders = $nonDeliveredOrders->sum('t_paid_amount') + $nonDeliveredFabricOrders->sum('t_paid_amount');

            #Delivered Orders
            $deliveredOrders                    =  $this->order->withSum('getPayments as t_paid_amount' ,'paid_amount')->where(['customer_id' => $customer->id,'status' => 1])->get();
            $deliveredFabricOrders              =  $this->fabricSellingOrders->withSum('getPayments as t_paid_amount' ,'paid_amount')->where(['customer_id' => $customer->id,'status' => 3])->get();

            $totalPaymentOfDeliveredOrders      = $deliveredOrders->sum('total_payment') + $deliveredFabricOrders->sum('total_amount');
            $totalPaidAmountOfDeliveredOrders   = $deliveredOrders->sum('t_paid_amount') + $deliveredFabricOrders->sum('t_paid_amount');

            #running orders dues
            $runningOrderDues   = ($totalPaymentOfNonDeliveredOrders - $totalPaidAmountOfNonDeliveredOrders) ?? 0;

            #deliveredOrderDues
            $deliveredOrdersDues = ($totalPaymentOfDeliveredOrders - $totalPaidAmountOfDeliveredOrders) ?? 0;

            // dd($nonDeliveredOrders,$deliveredOrders,$totalPaymentOfNonDeliveredOrders,$totalPaidAmountOfNonDeliveredOrders);
            return response()->json(['status' => true,'totalOutStanding' => number_format($totalOutStanding,2) ?? 0,'runningOrderDues' => number_format($runningOrderDues,2) ?? 0,'deliveredOrdersDues' => number_format($deliveredOrdersDues,2) ?? 0],200);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' getOustandingBreakup() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

}
