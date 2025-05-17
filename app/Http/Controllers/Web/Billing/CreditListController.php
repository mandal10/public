<?php

namespace App\Http\Controllers\Web\Billing;

use App\Http\Controllers\Controller;
use App\Models\CreditCoupon;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use App\Services\AuthInfo;
use App\Services\LogServices;
use App\Trait\StatusTrait;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CreditListController extends Controller
{

    use StatusTrait;

    #Bind Customer model
    protected $customer;

    #Bind AuthInfo Service;
    protected $authInfo;

    #Bind Payment Model
    protected $payment;

    #Bind Order Model
    protected $order;

    #Bind LogServices 
    protected $logServices;

    #Bind Credit Coupon Model
    protected $creditCoupon;

    #Bind Controller name
    protected $controller = "CreditListController";
    
    public function __construct(LogServices $logServices,Customer $customer,AuthInfo $authInfo,Payment $payment,CreditCoupon $creditCoupon,Order $order)
    {
        $this->customer        = $customer;
        $this->logServices     = $logServices;
        $this->order           = $order;
        $this->creditCoupon    = $creditCoupon;
        $this->authInfo        = $authInfo;
        $this->payment         = $payment;
    }
    /**
     * @method helps to get credit List
     * @param request
     * @return response in json
     */
    public function CreditList(Request $request)
    {
        try{
            $customers = $this->customer->whereHas('orders', function ($query) {
                                  $query->whereNotNull('credit_coupon_amount');
                            })->withSum(['orders as t_credit' => function ($query) {
                                $query->whereNotNull('credit_coupon_amount');
                            }], 'credit_coupon_amount')
                            ->withSum('orders as t_orders_payment','total_payment')
                            ->withSum('getPayments as t_paid_amount','paid_amount')
                            ->havingRaw('t_orders_payment - t_paid_amount > 0');    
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
                ->addColumn('customer_name',function($row){
                    return $row->name;
                })
                ->addColumn('avtar',function($row){
                    return  '<div class="Trial_Image">
                                <img class="Design_Image_td"
                                    src="'. (isset($row->avtar) ?  $this->imageBaseurl.$row->avtar : url('/assets/images/profile2.jpg')) .'"
                                    alt="Customer Image" onclick="imageEnlarge(this.src)" style="cursor: pointer">
                            </div>';
                })
                ->addColumn('total_credit',function($row){
                    return isset($row->t_credit) ? " ₹" .$row->t_credit : '0';
                })
                ->addColumn('pending_credit',function($row){
                    $ordersTotalPayment = (int)$row->t_orders_payment;
                    $ordersTotalPendingAmount = ($ordersTotalPayment - $row->t_paid_amount) ?? 0;
                    if($row->t_credit < $ordersTotalPendingAmount)
                    {
                        return " ₹".$row->t_credit ?? 0;
                    }else{
                        return " ₹".$ordersTotalPendingAmount ?? 0;
                    }
                })
                ->rawColumns(['customer_name','total_credit','pending_credit','avtar'])
                    ->make(true);
                return $customersData;
            }
            return view('Billing.creditList.credit-list');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' CreditList() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to render credit list partial views
     * @param request
     * @return response in json
     */
    public function renderCreditLists(Request $request)
    {
        try{
            if($request->id == "pending_tab")
            {
                $table_view = view('Billing.creditList.fabric-order-credit-list')->render();
                return response()->json(['status' => true, 'id' => 'pending_tab', 'table_view' => $table_view]);
            }
            else{
                $table_view = view('Billing.creditList.order-credit-list')->render();
                return response()->json(['status' => true, 'id' => 'complete_tab', 'table_view' => $table_view]);
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' renderCreditLists() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to get fabric order credit list
     * @param request
     * @return response in json
     */
    public function fabricOrderCreditList(Request $request)
    {
        try{
                $customers = $this->customer->whereHas('fabricOrders', function ($query) {
                    $query->whereNotNull('credit_coupon_amount');
                        })->withSum(['fabricOrders as t_credit' => function ($query) {
                            $query->whereNotNull('credit_coupon_amount');
                        }], 'credit_coupon_amount')
                        ->withSum('fabricOrders as t_orders_payment','total_amount')
                      ->withSum('getPayments as t_paid_amount','paid_amount')
                       ->havingRaw('t_orders_payment - t_paid_amount > 0');    ;    
          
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
                    ->addColumn('customer_name',function($row){
                         return $row->name;
                    })
                    ->addColumn('avtar',function($row){
                        return  '<div class="Trial_Image">
                                <img class="Design_Image_td"
                                    src="'. (isset($row->avtar) ?  $this->imageBaseurl.$row->avtar : url('/assets/images/profile2.jpg')) .'"
                                    alt="Customer Image" onclick="imageEnlarge(this.src)" style="cursor: pointer">
                            </div>';
                    })
                    ->addColumn('total_credit',function($row){
                    return isset($row->t_credit) ? " ₹" .$row->t_credit : '0';
                    })
                    ->addColumn('pending_credit',function($row){
                            $ordersTotalPayment = (int)$row->t_orders_payment;
                            $ordersTotalPendingAmount = ($ordersTotalPayment - $row->t_paid_amount) ?? 0;
                    if($row->t_credit < $ordersTotalPendingAmount)
                    {
                        return " ₹".$row->t_credit ?? 0;
                    }else{
                        return " ₹".$ordersTotalPendingAmount ?? 0;
                    }
                    })
                    ->rawColumns(['customer_name','total_credit','pending_credit','avtar'])
                    ->make(true);
                    return $customersData;
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' fabricOrderCreditList() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
}
