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
                                if($row->status == 1)
                                {
                                    return '<p class="paid_status">Delivered</p>';
                                }else{
                                    return '<p class="panding_status">Pending</p>';
                                }
                            })
                    ->rawColumns(['order_no','created_at','added_by','pending_amount','status'])
                    ->make(true);
               return $orderData;
            }
            return view('Billing.orderHistory.order-history')->with(['customer' => $customer,'totalOutstandingBalance' => $totalOutstandingBalance,'backUrlRefferer' => $backUrlRefferer]);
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
}
