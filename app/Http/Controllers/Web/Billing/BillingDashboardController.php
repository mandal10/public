<?php

namespace App\Http\Controllers\Web\Billing;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\AddPettyCash;
use Illuminate\Http\Request;
use App\Models\CreditCoupon;
use App\Models\Customer;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderItemStatus;
use App\Models\Payment;
use App\Models\PettyCash;
use App\Services\AuthInfo;
use App\Services\LogServices;
use App\Trait\StatusTrait;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class BillingDashboardController extends Controller
{
    use StatusTrait;

    #Bind Customer Model
    protected $customer;

    #Bind LogServices
    protected $logServices;

    #Name of Controller
    protected $controller = "BillingDashboardController";

    #Bind Order Model
    protected $order;

    #Bind Petty Cash Model
    protected $pettyCash;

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

    public function __construct(      
                                    LogServices $logServices,
                                    Customer    $customer,
                                    Order       $order,
                                    AuthInfo    $authInfo,
                                    Payment     $payment,
                                    PettyCash   $pettyCash
                                )
    {
        $this->customer        = $customer;
        $this->logServices     = $logServices;
        $this->order           = $order;
        $this->authInfo        = $authInfo;
        $this->payment         = $payment;
        $this->pettyCash       = $pettyCash;
    }
 
    /**
     * @method helps to store petty cash info (POST)
     * @param request of form data
     * @return nothing
     */
    public function addPettyCash(AddPettyCash $request)
    {
        try{
                $pettyCashData = [
                    'slug'         => str()->random(12),
                    'amount'       => $request->amount ?? 0,
                    'payment_type' => $request->payment_method ?? '',
                    'remark'       => $request->remarks ?? '',
                    'added_by'     => $this->authInfo->getUserId() ?? Auth::user()->id,
                ];
               $pettyCashDataCreated =  $this->pettyCash->create($pettyCashData);
               if($pettyCashDataCreated)
               {
                return response()->json(['success' => "Petty cash added successfully" ,'status' => true],200);
               }else{
                   return response()->json(['error' => "Data not saved",'status' => false],400);
               }
        }catch(\Exception $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' addPettyCash() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to get petty cash list (GET)
     * @param request
     * @return list through yajra
     */
    public function Dashboard(Request $request)
    {
        try{
            $cardPayment   = 0;
            $cashPayment   = 0;
            $upiPayment    = 0;
            $totalExpenses = 0;

            $pettyCashList =  $this->pettyCash->orderBy('id','DESC');
            if(isset($request->fromDate) && isset($request->toDate))
            {   
                $pettyCashLists   = $pettyCashList->whereDate('created_at','>=',$request->fromDate)
                                                  ->whereDate('created_at','<=',$request->toDate);
                $filteredPayments =  $this->payment->whereDate('created_at','>=',$request->fromDate)
                                                   ->whereDate('created_at','<=',$request->toDate)->get();
                if(isset($filteredPayments) && sizeof($filteredPayments) > 0)
                foreach($filteredPayments as $index => $value)
                    {
                    $paymentWithType =  json_decode($value['amount_with_payment_type'],true);
                    if($paymentWithType != null)
                        {
                            $cashPayment     += isset($paymentWithType['cash']) ? (int)$paymentWithType['cash'] : 0;
                            $cardPayment     += isset($paymentWithType['card']) ? (int)$paymentWithType['card'] : 0;
                            $upiPayment      += isset($paymentWithType['upi'])  ? (int)$paymentWithType['upi'] : 0;
                        }
                    }

                    $pettyCashData = $this->pettyCash->whereDate('created_at','>=',$request->fromDate)
                                                    ->whereDate('created_at','<=',$request->toDate)->get();
                    if($pettyCashData)
                    {
                        $totalExpenses = $pettyCashData->sum('amount');
                    }
            }else{
               $pettyCashLists  =  $pettyCashList->whereDate('created_at' ,'=',Carbon::now());
               $todaysPayment   =  $this->payment->whereDate('created_at','=',Carbon::now())->get();
               if(isset($todaysPayment) && sizeof($todaysPayment) > 0)
               foreach($todaysPayment as $index => $value)
                {
                   $paymentWithType =  json_decode($value['amount_with_payment_type'],true);
                   if($paymentWithType != null)
                   {
                        $cashPayment     += isset($paymentWithType['cash']) ? (int)$paymentWithType['cash'] : 0;
                        $cardPayment     += isset($paymentWithType['card']) ? (int)$paymentWithType['card'] : 0;
                        $upiPayment      += isset($paymentWithType['upi'])  ? (int)$paymentWithType['upi'] : 0;
                   }
                }
                $pettyCashData = $this->pettyCash->whereDate('created_at','=',Carbon::now())->get();
                if($pettyCashData)
                {
                    $totalExpenses = $pettyCashData->sum('amount');
                }
            }
            $totalCredit = isset($cashPayment) && isset($cardPayment) && isset($upiPayment)? $cashPayment + $upiPayment + $cardPayment : 0;
            $totalClosingBalance = isset($totalCredit) && isset($totalExpenses) ? $totalCredit - $totalExpenses : 0;
           if($request->ajax())
           {
                $pettyData = DataTables::of($pettyCashLists)
                ->editColumn('amount',function($row){
                    return " ₹".$row->amount;
                })
                ->editColumn('payment_type',function($row){
                    return str()->ucfirst($row->payment_type);
                })
                ->with(['cashPayment' => $cashPayment,'cardPayment' => $cardPayment,'upiPayment' => $upiPayment,'totalCredit' => $totalCredit,'totalExpenses' => isset($totalExpenses) ? $totalExpenses : 0,'totalClosingBalance' => isset($totalClosingBalance) ? $totalClosingBalance : 0])
                ->rawColumns(['amount','payment_type'])
                ->make(true);
                return $pettyData;
           }
           return view('Billing.dashboard.dashboard')->with(['cashPayment' => $cashPayment,'cardPayment' => $cardPayment ,'upiPayment' => $upiPayment]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' Dashboard() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to get all cash data (GET)
     * @param key
     * @return DataTable of advance , delivery ,credit
     */
    public function CashListing()
    {
        try{
            return view('Billing.dashboard.cash-listing');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' Dashboard() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    public function renderCashPartialViews()
    {
        try{
            $advance_table_view   = view('Billing.dashboard.advance_cash_partial')->render();
            $delivery_table_view  = view('Billing.dashboard.delivery_cash_partial')->render();
            $credit_table_view    = view('Billing.dashboard.credit_cash_partial')->render();
            return response()->json(['status' => true, 'advance_table_view' => $advance_table_view,'delivery_table_view' => $delivery_table_view,'credit_table_view' => $credit_table_view]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' Dashboard() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
}
