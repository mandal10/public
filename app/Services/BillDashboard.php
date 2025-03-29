<?php 
namespace App\Services;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Web\AddPettyCash;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\PettyCash;
use App\Services\AuthInfo;
use App\Services\LogServices;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class BillDashboard
{
    #Bind Customer Model
    protected $customer;

    #Bind LogServices
    protected $logServices;

    #Bind Petty Cash Model
    protected $pettyCash;

    #Bind Credit Coupon Model
    protected $creditCoupon;

    #Bind Payment Model
    protected $payment;

    #Bind billDashboard Services
    protected $billDashboard;

    public function __construct(      
                                    LogServices $logServices,
                                    Customer    $customer,
                                    Payment     $payment,
                                    PettyCash   $pettyCash,
                                )
    {
        $this->customer        = $customer;
        $this->logServices     = $logServices;
        $this->payment         = $payment;
        $this->pettyCash       = $pettyCash;
    }
    function getBillDashboard($request)
    {
        $cardPayment   = 0;
        $cashPayment   = 0;
        $upiPayment    = 0;
        $totalExpenses = 0;
    
        $pettyCashList =  $this->pettyCash->orderBy('id','DESC');
        if(isset($request->fromDate) && isset($request->toDate))
        {   
            session(['fromDate' => $request->fromDate ?? '']);
            session(['toDate'   => $request->toDate ?? '']);
    
            $pettyCashLists   = $pettyCashList->whereDate('created_at','>=',$request->fromDate)
                                              ->whereDate('created_at','<=',$request->toDate);
            $datePayments     =  $this->payment->whereDate('created_at','>=',$request->fromDate)
                                               ->whereDate('created_at','<=',$request->toDate)->get();
            $pettyCashData    = $this->pettyCash->whereDate('created_at','>=',$request->fromDate)
                                                ->whereDate('created_at','<=',$request->toDate)->get();
              
        }else{
            session(['fromDate' =>  null]);
            session(['toDate'   =>  null]);
    
           $pettyCashLists  =  $pettyCashList->whereDate('created_at' ,'=',Carbon::now());
           $datePayments    =  $this->payment->whereDate('created_at','=',Carbon::now())->get();
           $pettyCashData   =  $this->pettyCash->whereDate('created_at','=',Carbon::now())->get();
        }
        if(isset($datePayments) && sizeof($datePayments) > 0)
        {
         foreach($datePayments as $index => $value)
             {
                $paymentWithType =  json_decode($value['amount_with_payment_type'],true);
                if($paymentWithType != null)
                    {
                            $cashPayment     += isset($paymentWithType['cash']) ? (int)$paymentWithType['cash'] : 0;
                            $cardPayment     += isset($paymentWithType['card']) ? (int)$paymentWithType['card'] : 0;
                            $upiPayment      += isset($paymentWithType['upi'])  ? (int)$paymentWithType['upi'] : 0;
                    }
             }
        }
        if($pettyCashData)
        {
            $totalExpenses = $pettyCashData->sum('amount');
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
       $data = [
        'cardPayment'   => $cardPayment,
        'cashPayment'   => $cashPayment,
        'upiPayment'    => $upiPayment,
        'totalExpenses' => $totalExpenses,
       ];
       return $data;
    }

}