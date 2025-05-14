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

    protected $controller = "BillDashboardController";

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
        try{
        $cardPayment   = 0;
        $cashPayment   = 0;
        $upiPayment    = 0;
        $totalExpenses = 0;
    
        $pettyCashList =  $this->pettyCash->orderBy('id','DESC');
        if(isset($request->fromDate) && isset($request->toDate))
        {   
            $request->fromDate =  date('Y-m-d', strtotime($request->fromDate));
            $request->toDate   =  date('Y-m-d', strtotime($request->toDate));
            
            session(['fromDate' => $request->fromDate ?? '']);
            session(['toDate'   => $request->toDate ?? '']);
    
            $pettyCashLists   = $pettyCashList->whereDate('created_at','>=',$request->fromDate)
                                              ->whereDate('created_at','<=',$request->toDate);
            $datePayments     =  $this->payment->whereDate('created_at','>=',$request->fromDate)
                                               ->whereDate('created_at','<=',$request->toDate)->get();
            $pettyCashData    = $this->pettyCash->whereDate('created_at','>=',$request->fromDate)
                                                ->whereDate('created_at','<=',$request->toDate)->get();
              
        }
        else{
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
                return " ₹".number_format($row->amount,2);
            })
            ->editColumn('payment_type',function($row){
                return str()->ucfirst($row->payment_type)=='Upi'? strtoupper($row->payment_type) : str()->ucfirst($row->payment_type);
            })
            ->addColumn('action',function($row){
                return '<div class="table_view_icon">
                                <a title="Edit" onclick="getPettyCash(\''.$row->slug.'\')">
                                    <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                </a>
                            </div>
                        ';
            })
            ->with(['cashPayment' => $cashPayment,'cardPayment' => $cardPayment,'upiPayment' => $upiPayment,'totalCredit' => $totalCredit,'totalExpenses' => isset($totalExpenses) ? $totalExpenses : 0,'totalClosingBalance' => isset($totalClosingBalance) ? $totalClosingBalance : 0])
            ->rawColumns(['amount','payment_type','action'])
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
        catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' getBillDashboard() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    #Cash Listing Page Data
    public function cashListingOtherData()
    {
        try{
            $paymentType        =  1; //for cash
            $paymentMode        = 'cash';
            $paymentData        =  $this->payment::query();
            $fromDate           = session('fromDate');
            $toDate             = session('toDate');
            if(isset($fromDate) && isset($toDate))
            {
                $paymentData = $paymentData->whereDate('created_at','>=',$fromDate)
                                        ->whereDate('created_at','<=',$toDate);
            }else{
                $paymentData = $paymentData->whereDate('created_at',now());
            }
            $paymentData2       =  clone $paymentData;
            $paymentData3       =  clone $paymentData2;   

            #for advance
            $totalAdvanceCash  =  $this->getTotalCashInfo($paymentData,1,$paymentType,$paymentMode);
            #for Delivery
            $totalDeliveryCash =  $this->getTotalCashInfo($paymentData2,2,$paymentType,$paymentMode);
            #for Credit
            $totalCreditCash   =  $this->getTotalCashInfo($paymentData3,3,$paymentType,$paymentMode);
            #Total 
            $totalCashAmountIs = ($totalAdvanceCash ?? 0) + ($totalDeliveryCash ?? 0) + ($totalCreditCash ?? 0);
            $data = [
                'totalAdvanceCash'  => $totalAdvanceCash,
                'totalDeliveryCash' => $totalDeliveryCash,
                'totalCreditCash'   => $totalCreditCash,
                'totalCashAmountIs' => $totalCashAmountIs
            ];
            return $data;
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' advancePartialData() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    public function advancePartialData($request)
    {
        try{
            $paymentType= 1;  //for cash
            $advanceCashData       = $this->payment->with('customer','getOrder:order_no,id','fabricSellingOrder:order_no,id')->where('payment_category_status',1)
                                                                                                                             ->whereJsonContains('payment_type',$paymentType);

            $fromDate = session('fromDate');
            $toDate   = session('toDate');
            if(isset($fromDate) && isset($toDate))
            {
                $advanceCashData = $advanceCashData->whereDate('created_at','>=',$fromDate)
                                                   ->whereDate('created_at','<=',$toDate);
            }else{
                $advanceCashData = $advanceCashData->whereDate('created_at',now());
            }
                                                                                                    
            if($request->ajax())
            {
                $cashListing = DataTables::of($advanceCashData)
                                ->addColumn('name',function($row){
                                    return isset($row->customer) ? $row->customer->name : 'NA';
                                })
                                ->addColumn('customer_id',function($row){
                                    return isset($row->customer) ? $row->customer->customer_id : 'NA';
                                })
                                ->editColumn('fabric_selling_order_id',function($row){
                                    return isset($row->fabric_selling_order_id) && isset($row->fabricSellingOrder) ? $row->fabricSellingOrder->order_no :  '---';
                                })
                                ->editColumn('payment_type',function($row){
                                    return "Cash";
                                })
                                ->editColumn('amount_with_payment_type',function($row){
                                     if($row->amount_with_payment_type)
                                     {
                                        $amountWithType = json_decode($row->amount_with_payment_type,true);
                                        $cashAmount = isset($amountWithType) && sizeof($amountWithType) > 0 ?  $amountWithType['cash'] : 0;
                                      }
                                      return " ₹".$cashAmount;
                                })
                                ->editColumn('order_id',function($row){
                                    return isset($row->order_id) && isset($row->getOrder) ? $row->getOrder->order_no :  '---';
                                })
                                ->rawColumns(['name','customer_id','fabric_selling_order_id','order_id','amount_with_payment_type'])
                               ->make(true);
                return $cashListing;
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' advancePartialData() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    public function deliveryPartialData($request)
    {
        try{
        $paymentType =  1; //for cash
            $deliveryCashData   = $this->payment->with('customer','getOrder:order_no,id','fabricSellingOrder:order_no,id')->where('payment_category_status',2)
                                                                                                                             ->whereJsonContains('payment_type',$paymentType);
            $fromDate           = session('fromDate');
            $toDate             = session('toDate');
            if(isset($fromDate) && isset($toDate))
            {
                $deliveryCashData = $deliveryCashData->whereDate('created_at','>=',$fromDate)
                                        ->whereDate('created_at','<=',$toDate);
            }else{
                $deliveryCashData = $deliveryCashData->whereDate('created_at',now());
            }
            if($request->ajax())
            {
                $cashListing = DataTables::of($deliveryCashData)
                                ->addColumn('name',function($row){
                                    return isset($row->customer) ? $row->customer->name : 'NA';
                                })
                                ->addColumn('customer_id',function($row){
                                    return isset($row->customer) ? $row->customer->customer_id : 'NA';
                                })
                                ->editColumn('fabric_selling_order_id',function($row){
                                    return isset($row->fabric_selling_order_id) && isset($row->fabricSellingOrder) ? $row->fabricSellingOrder->order_no :  '---';
                                })
                                ->editColumn('payment_type',function($row){
                                    return "Cash";
                                })
                                ->editColumn('amount_with_payment_type',function($row){
                                     if($row->amount_with_payment_type)
                                     {
                                        $amountWithType = json_decode($row->amount_with_payment_type,true);
                                        $cashAmount = isset($amountWithType) && sizeof($amountWithType) > 0 ?  $amountWithType['cash'] : 0;
                                      }
                                      return " ₹".$cashAmount;
                                })
                                ->editColumn('order_id',function($row){
                                    return isset($row->order_id) && isset($row->getOrder) ? $row->getOrder->order_no :  '---';
                                })
                                ->rawColumns(['name','customer_id','fabric_selling_order_id','order_id','amount_with_payment_type'])
                               ->make(true);
                return $cashListing;
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' deliveryPartialData() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    public function creditPartialData($request)
    {
        try{
        $paymentType        =  1; //for cash
        $creditBillCashData   = $this->payment->with('customer','getOrder:order_no,id','fabricSellingOrder:order_no,id')->where('payment_category_status',3)
                                                                                                                         ->whereJsonContains('payment_type',$paymentType);
        $fromDate           = session('fromDate');
        $toDate             = session('toDate');
        if(isset($fromDate) && isset($toDate))
        {
            $creditBillCashData = $creditBillCashData->whereDate('created_at','>=',$fromDate)
                                    ->whereDate('created_at','<=',$toDate);
        }else{
            $creditBillCashData = $creditBillCashData->whereDate('created_at',now());
        }
                                                                                                                                                                                                                         
        if($request->ajax())
        {
            $cashListing = DataTables::of($creditBillCashData)
                            ->addColumn('name',function($row){
                                return isset($row->customer) ? $row->customer->name : 'NA';
                            })
                            ->addColumn('customer_id',function($row){
                                return isset($row->customer) ? $row->customer->customer_id : 'NA';
                            })
                            ->editColumn('fabric_selling_order_id',function($row){
                                return isset($row->fabric_selling_order_id) && isset($row->fabricSellingOrder) ? $row->fabricSellingOrder->order_no :  '---';
                            })
                            ->editColumn('payment_type',function($row){
                                return "Cash";
                            })
                            ->editColumn('amount_with_payment_type',function($row){
                                 if($row->amount_with_payment_type)
                                 {
                                    $amountWithType = json_decode($row->amount_with_payment_type,true);
                                    $cashAmount = isset($amountWithType) && sizeof($amountWithType) > 0 ?  $amountWithType['cash'] : 0;
                                  }
                                  return " ₹".$cashAmount;
                            })
                            ->editColumn('order_id',function($row){
                                return isset($row->order_id) && isset($row->getOrder) ? $row->getOrder->order_no :  '---';
                            })
                            ->rawColumns(['name','customer_id','fabric_selling_order_id','order_id','amount_with_payment_type'])
                           ->make(true);
            return $cashListing;
        }
    }catch(\Throwable $e)
    {
        $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' creditPartialData() function','MFD_Web');
        $notification = [
            'message'    => 'An error occurred. Please try again later.',
            'alert-type' => 'error'
        ];
        return redirect()->back()->with($notification);
    }
    }

    #Card Listing
    public function cardListingOtherData()
    {   
        try{
            $paymentType        =  2; //for card
            $paymentMode        = 'card';
            $paymentData        =  $this->payment::query();

            $fromDate           = session('fromDate');
            $toDate             = session('toDate');
            if(isset($fromDate) && isset($toDate))
            {
                $paymentData = $paymentData->whereDate('created_at','>=',$fromDate)
                                           ->whereDate('created_at','<=',$toDate);
            }else{
                $paymentData = $paymentData->whereDate('created_at',now());
            }
            $paymentData2       =  clone $paymentData;
            $paymentData3       =  clone $paymentData2;   
 
            #for advance
            $totalAdvanceCard  =  $this->getTotalCashInfo($paymentData,1,$paymentType,$paymentMode);
            #for Delivery
            $totalDeliveryCard =  $this->getTotalCashInfo($paymentData2,2,$paymentType,$paymentMode);
            #for Credit
            $totalCreditCard   =  $this->getTotalCashInfo($paymentData3,3,$paymentType,$paymentMode);
            #Total 
            $totalCardAmountIs = ($totalAdvanceCard ?? 0) + ($totalDeliveryCard ?? 0) + ($totalCreditCard ?? 0);
            $data = [
                'totalAdvanceCard' => $totalAdvanceCard,
                'totalDeliveryCard' => $totalDeliveryCard,
                'totalCreditCard'   => $totalCreditCard,
                'totalCardAmountIs' => $totalCardAmountIs
            ];
            return $data;
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' cardListingOtherData() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    public function cardPartialAdvanceData($request)
    {
        try{
            $paymentType        = 2;  //for card
          $advanceCardData    = $this->payment->with('customer','getOrder:order_no,id','fabricSellingOrder:order_no,id')->where('payment_category_status',1)
                                                                                                                           ->whereJsonContains('payment_type',$paymentType);

          $fromDate           = session('fromDate');
          $toDate             = session('toDate');
          if(isset($fromDate) && isset($toDate))
          {
                $advanceCardData = $advanceCardData->whereDate('created_at','>=',$fromDate)
                                            ->whereDate('created_at','<=',$toDate);
          }else{
                $advanceCardData = $advanceCardData->whereDate('created_at',now());
          }
                                                                                                                 
          if($request->ajax())
          {
              $cardListing = DataTables::of($advanceCardData)
                              ->addColumn('name',function($row){
                                  return isset($row->customer) ? $row->customer->name : 'NA';
                              })
                              ->addColumn('customer_id',function($row){
                                  return isset($row->customer) ? $row->customer->customer_id : 'NA';
                              })
                              ->editColumn('fabric_selling_order_id',function($row){
                                  return isset($row->fabric_selling_order_id) && isset($row->fabricSellingOrder) ? $row->fabricSellingOrder->order_no :  '---';
                              })
                              ->editColumn('payment_type',function($row){
                                  return "Card";
                              })
                              ->editColumn('amount_with_payment_type',function($row){
                                   if($row->amount_with_payment_type)
                                   {
                                      $amountWithType = json_decode($row->amount_with_payment_type,true);
                                      $cardAmount = isset($amountWithType) && sizeof($amountWithType) > 0 ?  $amountWithType['card'] : 0;
                                    }
                                    return " ₹".$cardAmount;
                              })
                              ->editColumn('order_id',function($row){
                                  return isset($row->order_id) && isset($row->getOrder) ? $row->getOrder->order_no :  '---';
                              })
                              ->rawColumns(['name','customer_id','fabric_selling_order_id','order_id','amount_with_payment_type'])
                             ->make(true);
              return $cardListing;
          }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' cardPartialAdvanceData() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    public function cardPartialDeliveryData($request)
    {
        try{
            $paymentType =  2; //for card
            $deliveryCardData       = $this->payment->with('customer','getOrder:order_no,id','fabricSellingOrder:order_no,id')->where('payment_category_status',2)
                                                                                                                             ->whereJsonContains('payment_type',$paymentType);
            $fromDate           = session('fromDate');
            $toDate             = session('toDate');
            if(isset($fromDate) && isset($toDate))
            {
                $deliveryCardData = $deliveryCardData->whereDate('created_at','>=',$fromDate)
                                            ->whereDate('created_at','<=',$toDate);
            }else{
                $deliveryCardData = $deliveryCardData->whereDate('created_at',now());
            }                                                                                                 
            if($request->ajax())
            {
                $cardListing = DataTables::of($deliveryCardData)
                                ->addColumn('name',function($row){
                                    return isset($row->customer) ? $row->customer->name : 'NA';
                                })
                                ->addColumn('customer_id',function($row){
                                    return isset($row->customer) ? $row->customer->customer_id : 'NA';
                                })
                                ->editColumn('fabric_selling_order_id',function($row){
                                    return isset($row->fabric_selling_order_id) && isset($row->fabricSellingOrder) ? $row->fabricSellingOrder->order_no :  '---';
                                })
                                ->editColumn('payment_type',function($row){
                                    return "Card";
                                })
                                ->editColumn('amount_with_payment_type',function($row){
                                     if($row->amount_with_payment_type)
                                     {
                                        $amountWithType = json_decode($row->amount_with_payment_type,true);
                                        $cardAmount = isset($amountWithType) && sizeof($amountWithType) > 0 ?  $amountWithType['card'] : 0;
                                      }
                                      return " ₹".$cardAmount;
                                })
                                ->editColumn('order_id',function($row){
                                    return isset($row->order_id) && isset($row->getOrder) ? $row->getOrder->order_no :  '---';
                                })
                                ->rawColumns(['name','customer_id','fabric_selling_order_id','order_id','amount_with_payment_type'])
                               ->make(true);
                return $cardListing;
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' cardPartialDeliveryData() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    public function cardPartialCreditData($request)
    {
        try{
            $paymentType       =  2; //for card
            $creditCardData    = $this->payment->with('customer','getOrder:order_no,id','fabricSellingOrder:order_no,id')->where('payment_category_status',3)
                                                                                                                             ->whereJsonContains('payment_type',$paymentType);
            $fromDate           = session('fromDate');
            $toDate             = session('toDate');
            if(isset($fromDate) && isset($toDate))
            {
                $creditCardData = $creditCardData->whereDate('created_at','>=',$fromDate)
                                            ->whereDate('created_at','<=',$toDate);
            }else{
                $creditCardData = $creditCardData->whereDate('created_at',now());
            }
                                                                                                                                                                                                                                 
            if($request->ajax())
            {
                $cardListing = DataTables::of($creditCardData)
                                ->addColumn('name',function($row){
                                    return isset($row->customer) ? $row->customer->name : 'NA';
                                })
                                ->addColumn('customer_id',function($row){
                                    return isset($row->customer) ? $row->customer->customer_id : 'NA';
                                })
                                ->editColumn('fabric_selling_order_id',function($row){
                                    return isset($row->fabric_selling_order_id) && isset($row->fabricSellingOrder) ? $row->fabricSellingOrder->order_no :  '---';
                                })
                                ->editColumn('payment_type',function($row){
                                    return "Card";
                                })
                                ->editColumn('amount_with_payment_type',function($row){
                                     if($row->amount_with_payment_type)
                                     {
                                        $amountWithType = json_decode($row->amount_with_payment_type,true);
                                        $cardAmount = isset($amountWithType) && sizeof($amountWithType) > 0 ?  $amountWithType['card'] : 0;
                                      }
                                      return " ₹".$cardAmount;
                                })
                                ->editColumn('order_id',function($row){
                                    return isset($row->order_id) && isset($row->getOrder) ? $row->getOrder->order_no :  '---';
                                })
                                ->rawColumns(['name','customer_id','fabric_selling_order_id','order_id','amount_with_payment_type'])
                               ->make(true);
                return $cardListing;
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' cardPartialCreditData() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    #Upi Listing
    public function upiListingOtherData()
    {   
        try{
            $paymentType        =  3; //for upi
            $paymentMode        = 'upi';
            $paymentData        =  $this->payment::query();
            $fromDate           = session('fromDate');
            $toDate             = session('toDate');
            if(isset($fromDate) && isset($toDate))
            {
                $paymentData = $paymentData->whereDate('created_at','>=',$fromDate)
                                            ->whereDate('created_at','<=',$toDate);
            }else{
                $paymentData = $paymentData->whereDate('created_at',now());
            }
            $paymentData2       =  clone $paymentData;
            $paymentData3       =  clone $paymentData2;   
 
            #for advance
            $totalAdvanceUpi  =  $this->getTotalCashInfo($paymentData,1,$paymentType,$paymentMode);
            #for Delivery
            $totalDeliveryUpi =  $this->getTotalCashInfo($paymentData2,2,$paymentType,$paymentMode);
            #for Credit
            $totalCreditUpi   =  $this->getTotalCashInfo($paymentData3,3,$paymentType,$paymentMode);
            #Total 
            $totalUpiAmountIs = ($totalAdvanceUpi ?? 0) + ($totalDeliveryUpi ?? 0) + ($totalCreditUpi ?? 0);
            $data = [
                'totalAdvanceUpi'  => $totalAdvanceUpi,
                'totalDeliveryUpi' => $totalDeliveryUpi,
                'totalCreditUpi'   => $totalCreditUpi,
                'totalUpiAmountIs' => $totalUpiAmountIs
            ];
            return $data;
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' cardListingOtherData() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    public function upiPartialAdvanceData($request)
    {
        try{
            $paymentType       = 3;  //for upi
            $advanceUpiData    = $this->payment->with('customer','getOrder:order_no,id','fabricSellingOrder:order_no,id')->where('payment_category_status',1)
                                                                                                                             ->whereJsonContains('payment_type',$paymentType);
            $fromDate           = session('fromDate');
            $toDate             = session('toDate');
            if(isset($fromDate) && isset($toDate))
            {
                $advanceUpiData = $advanceUpiData->whereDate('created_at','>=',$fromDate)
                                            ->whereDate('created_at','<=',$toDate);
            }else{
                $advanceUpiData = $advanceUpiData->whereDate('created_at',now());
            }
                                                                                                                       
            if($request->ajax())
            {
                $upiListing = DataTables::of($advanceUpiData)
                                ->addColumn('name',function($row){
                                    return isset($row->customer) ? $row->customer->name : 'NA';
                                })
                                ->addColumn('customer_id',function($row){
                                    return isset($row->customer) ? $row->customer->customer_id : 'NA';
                                })
                                ->editColumn('fabric_selling_order_id',function($row){
                                    return isset($row->fabric_selling_order_id) && isset($row->fabricSellingOrder) ? $row->fabricSellingOrder->order_no :  '---';
                                })
                                ->editColumn('payment_type',function($row){
                                    return "Upi";
                                })
                                ->editColumn('amount_with_payment_type',function($row){
                                     if($row->amount_with_payment_type)
                                     {
                                        $amountWithType = json_decode($row->amount_with_payment_type,true);
                                        $upiAmount = isset($amountWithType) && sizeof($amountWithType) > 0 ?  $amountWithType['upi'] : 0;
                                      }
                                      return " ₹".$upiAmount;
                                })
                                ->editColumn('order_id',function($row){
                                    return isset($row->order_id) && isset($row->getOrder) ? $row->getOrder->order_no :  '---';
                                })
                                ->rawColumns(['name','customer_id','fabric_selling_order_id','order_id','amount_with_payment_type','payment_type'])
                               ->make(true);
                return $upiListing;
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' upiPartialAdvanceData() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    public function upiPartialDeliveryData($request)
    {
        try{
            $paymentType        =  3; //for upi
            $deliveryUpiData    = $this->payment->with('customer','getOrder:order_no,id','fabricSellingOrder:order_no,id')->where('payment_category_status',2)
                                                                                                                             ->whereJsonContains('payment_type',$paymentType);
            $fromDate           = session('fromDate');
            $toDate             = session('toDate');
            if(isset($fromDate) && isset($toDate))
            {
                $deliveryUpiData = $deliveryUpiData->whereDate('created_at','>=',$fromDate)
                                            ->whereDate('created_at','<=',$toDate);
            }else{
                $deliveryUpiData = $deliveryUpiData->whereDate('created_at',now());
            }
                                                                                                                                                                                                                               
            if($request->ajax())
            {
                $upiListing = DataTables::of($deliveryUpiData)
                                ->addColumn('name',function($row){
                                    return isset($row->customer) ? $row->customer->name : 'NA';
                                })
                                ->addColumn('customer_id',function($row){
                                    return isset($row->customer) ? $row->customer->customer_id : 'NA';
                                })
                                ->editColumn('fabric_selling_order_id',function($row){
                                    return isset($row->fabric_selling_order_id) && isset($row->fabricSellingOrder) ? $row->fabricSellingOrder->order_no :  '---';
                                })
                                ->editColumn('payment_type',function($row){
                                    return "Upi";
                                })
                                ->editColumn('amount_with_payment_type',function($row){
                                     if(isset($row->amount_with_payment_type))
                                     {
                                        $amountWithType = json_decode($row->amount_with_payment_type,true);
                                        $upiAmount = isset($amountWithType) && count($amountWithType) > 0 ?  $amountWithType['upi'] : 0;
                                      }
                                      return " ₹".$upiAmount;
                                })
                                ->editColumn('order_id',function($row){
                                    return isset($row->order_id) && isset($row->getOrder) ? $row->getOrder->order_no :  '---';
                                })
                                ->rawColumns(['name','customer_id','fabric_selling_order_id','order_id','amount_with_payment_type','payment_type'])
                               ->make(true);
                return $upiListing;
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' upiPartialDeliveryData() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    
    public function upiPartialCreditData($request)
    {
        try{
            $paymentType =  3; //for upi
            $creditUpiData       = $this->payment->with('customer','getOrder:order_no,id','fabricSellingOrder:order_no,id')->where('payment_category_status',3)
                                                                                                                             ->whereJsonContains('payment_type',$paymentType);
            $fromDate           = session('fromDate');
            $toDate             = session('toDate');
            if(isset($fromDate) && isset($toDate))
            {
                $creditUpiData = $creditUpiData->whereDate('created_at','>=',$fromDate)
                                            ->whereDate('created_at','<=',$toDate);
            }else{
                $creditUpiData = $creditUpiData->whereDate('created_at',now());
            }                                                                                                                                                                                                          
            if($request->ajax())
            {
                $upiListing = DataTables::of($creditUpiData)
                                ->addColumn('name',function($row){
                                    return isset($row->customer) ? $row->customer->name : 'NA';
                                })
                                ->addColumn('customer_id',function($row){
                                    return isset($row->customer) ? $row->customer->customer_id : 'NA';
                                })
                                ->editColumn('fabric_selling_order_id',function($row){
                                    return isset($row->fabric_selling_order_id) && isset($row->fabricSellingOrder) ? $row->fabricSellingOrder->order_no :  '---';
                                })
                                ->editColumn('payment_type',function($row){
                                    return "Upi";
                                })
                                ->editColumn('amount_with_payment_type',function($row){
                                     if($row->amount_with_payment_type)
                                     {

                                        $amountWithType = json_decode($row->amount_with_payment_type,true);
                                        $upiAmount = isset($amountWithType) && sizeof($amountWithType) > 0 ?  $amountWithType['upi'] : 0;
                                      }
                                      return " ₹".$upiAmount;
                                })
                              
                                ->editColumn('order_id',function($row){
                                    return isset($row->order_id) && isset($row->getOrder) ? $row->getOrder->order_no :  '---';
                                })
                                ->rawColumns(['name','customer_id','fabric_selling_order_id','order_id','amount_with_payment_type','payment_type'])
                               ->make(true);
                return $upiListing;
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' upiPartialCreditData() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }



    /**
     * @method gives the total cash amount detail of advance,delivery ,credit moment
     * @param takes paymentData as parameter
     * @return amount
     */
    public function getTotalCashInfo($paymentData,$paymentcategory,$paymentType,$paymentMode)
    {
        try{

            $cashAtAdvance    = $paymentData->where('payment_category_status',$paymentcategory)->whereJsonContains('payment_type',$paymentType)->pluck('amount_with_payment_type')->toArray();
            $data             = collect($cashAtAdvance);
            $totalCashAmount = $data->sum(fn($item) => json_decode($item, true)[$paymentMode] ?? 0);
            return $totalCashAmount ?? 0;
        }
        catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' getTotalCashInfo() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

          /**
     * @method helps to get total outstanding of that customer
     */
    public function getOutStandingBalance($customerSlug)
    {
        try{
            $customerWithAllOrderAndRelatedPayments = $this->customer->withSum('orders as total_order_pay_amount','total_payment')
                                                                      ->withSum('fabricOrders as t_fabric_amount','total_amount')
                                                                        ->withSum('getPayments as t_paid_amount' ,'paid_amount')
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



    #For pdf generating 
   public function getBillDashboardDataForPdf($request)
   {
    try{
        $cardPayment   = 0;
        $cashPayment   = 0;
        $upiPayment    = 0;
        $totalExpenses = 0;
    
        $pettyCashList =  $this->pettyCash->orderBy('id','DESC');
        if(isset($request->fromDate) && isset($request->toDate))
        {   
            $request->fromDate =  date('Y-m-d', strtotime($request->fromDate));
            $request->toDate   =  date('Y-m-d', strtotime($request->toDate));
            
            session(['fromDate' => $request->fromDate ?? '']);
            session(['toDate'   => $request->toDate ?? '']);
    
            $pettyCashLists   = $pettyCashList->whereDate('created_at','>=',$request->fromDate)
                                              ->whereDate('created_at','<=',$request->toDate);
            $datePayments     =  $this->payment->whereDate('created_at','>=',$request->fromDate)
                                               ->whereDate('created_at','<=',$request->toDate)->get();
            $pettyCashData    = $this->pettyCash->whereDate('created_at','>=',$request->fromDate)
                                                ->whereDate('created_at','<=',$request->toDate)->get();
              
        }
        else{
            session(['fromDate' =>  null]);
            session(['toDate'   =>  null]);
    
           $pettyCashLists  =  $pettyCashList->whereDate('created_at' ,'=',Carbon::now())->get();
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
        
            $data = [
                'cardPayment'         => $cardPayment,
                'cashPayment'         => $cashPayment,
                'upiPayment'          => $upiPayment,
                'totalExpenses'       => $totalExpenses,
                'totalClosingBalance' => $totalClosingBalance,
                'pettyCashLists'      => $pettyCashLists->get(),
                'fromDate'            => $request->fromDate,
                'toDate'              => $request->toDate
            ];
            return $data;
        }
        catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' getBillDashboardDataForPdf() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
   }

   /**
    * @method helps to get cashListingAdvanceData data for pdf
    */
    public function cashListingAdvanceDataForPdf($request)
    {
        try{
        $paymentType= 1;  //for cash
        $advanceCashData       = $this->payment->with('customer','getOrder:order_no,id','fabricSellingOrder:order_no,id')->where('payment_category_status',1)
                                                                                                                         ->whereJsonContains('payment_type',$paymentType);

        $fromDate = session('fromDate');
        $toDate   = session('toDate');
       
        if(isset($fromDate) && isset($toDate))
        {
            $advanceCashData = $advanceCashData->whereDate('created_at','>=',$fromDate)
                                               ->whereDate('created_at','<=',$toDate);
        }else{
            $advanceCashData = $advanceCashData->whereDate('created_at',now());
        }
        return $advanceCashData->get();
     }catch(\Throwable $e)
     {
        $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' cashListingAdvanceDataForPdf() function','MFD_Web');
        $notification = [
            'message'    => 'An error occurred. Please try again later.',
            'alert-type' => 'error'
        ];
        return redirect()->back()->with($notification);
     }
    }

    /**
     * @method helps to get cash listing data at delivery 
     */
    public function cashListingDeliveryDataForPdf($request)
    {
        try{
            $paymentType =  1; //for cash
            $deliveryCashData   = $this->payment->with('customer','getOrder:order_no,id','fabricSellingOrder:order_no,id')->where('payment_category_status',2)
                                                                                                                             ->whereJsonContains('payment_type',$paymentType);
            $fromDate           = session('fromDate');
            $toDate             = session('toDate');
            if(isset($fromDate) && isset($toDate))
            {
                $deliveryCashData = $deliveryCashData->whereDate('created_at','>=',$fromDate)
                                        ->whereDate('created_at','<=',$toDate);
            }else{
                $deliveryCashData = $deliveryCashData->whereDate('created_at',now());
            }
            return $deliveryCashData->get();
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' cashListingDeliveryDataForPdf() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to get cash listing data At credit payment
     */
    public function cashListingAtCreditDataForPdf($request)
    {
        try{
            $paymentType        =  1; //for cash
            $creditBillCashData   = $this->payment->with('customer','getOrder:order_no,id','fabricSellingOrder:order_no,id')->where('payment_category_status',3)
                                                                                                                             ->whereJsonContains('payment_type',$paymentType);
            $fromDate           = session('fromDate');
            $toDate             = session('toDate');
            if(isset($fromDate) && isset($toDate))
            {
                $creditBillCashData = $creditBillCashData->whereDate('created_at','>=',$fromDate)
                                        ->whereDate('created_at','<=',$toDate);
            }else{
                $creditBillCashData = $creditBillCashData->whereDate('created_at',now());
            }
            return $creditBillCashData->get();
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' cashListingAtCreditDataForPdf() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    #Card Listing function for pdf generation
    /**
     * @method helps to get using card at advance payment data 
     */
    public function cardListingAdvanceDataForPdf($request)
    {
        try{
            $paymentType        = 2;  //for card
            $advanceCardData    = $this->payment->with('customer','getOrder:order_no,id','fabricSellingOrder:order_no,id')->where('payment_category_status',1)
                                                                                                                             ->whereJsonContains('payment_type',$paymentType);
  
            $fromDate           = session('fromDate');
            $toDate             = session('toDate');
            if(isset($fromDate) && isset($toDate))
            {
                  $advanceCardData = $advanceCardData->whereDate('created_at','>=',$fromDate)
                                              ->whereDate('created_at','<=',$toDate);
            }else{
                  $advanceCardData = $advanceCardData->whereDate('created_at',now());
            }
            return $advanceCardData->get();
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' cardListingAdvanceDataForPdf() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
     /**
     * @method helps to get using card at delivery payment data 
     */
    public function cardListingDeliveryDataForPdf($request)
    {
        try{
            $paymentType =  2; //for card
            $deliveryCardData       = $this->payment->with('customer','getOrder:order_no,id','fabricSellingOrder:order_no,id')->where('payment_category_status',2)
                                                                                                                             ->whereJsonContains('payment_type',$paymentType);
            $fromDate           = session('fromDate');
            $toDate             = session('toDate');
            if(isset($fromDate) && isset($toDate))
            {
                $deliveryCardData = $deliveryCardData->whereDate('created_at','>=',$fromDate)
                                            ->whereDate('created_at','<=',$toDate);
            }else{
               return $deliveryCardData->get();
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' cardListingDeliveryDataForPdf() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
     /**
     * @method helps to get using card at credit payment data 
     */
    public function cardListingAtCreditDataForPdf($request)
    {
        try{
            $paymentType       =  2; //for card
            $creditCardData    = $this->payment->with('customer','getOrder:order_no,id','fabricSellingOrder:order_no,id')->where('payment_category_status',3)
                                                                                                                             ->whereJsonContains('payment_type',$paymentType);
            $fromDate           = session('fromDate');
            $toDate             = session('toDate');
            if(isset($fromDate) && isset($toDate))
            {
                $creditCardData = $creditCardData->whereDate('created_at','>=',$fromDate)
                                            ->whereDate('created_at','<=',$toDate);
            }else{
                $creditCardData = $creditCardData->whereDate('created_at',now());
            }
            return $creditCardData->get();
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' cardListingAtCreditDataForPdf() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    #Upi Listing all function for generating pdf
    
    /**
     * @method helps to get upi payment listing at advance customer payment 
     */
    public function upiListingAdvanceDataForPdf($request)
    {
        try{
            $paymentType       = 3;  //for upi
            $advanceUpiData    = $this->payment->with('customer','getOrder:order_no,id','fabricSellingOrder:order_no,id')->where('payment_category_status',1)
                                                                                                                             ->whereJsonContains('payment_type',$paymentType);
            $fromDate           = session('fromDate');
            $toDate             = session('toDate');
            if(isset($fromDate) && isset($toDate))
            {
                $advanceUpiData = $advanceUpiData->whereDate('created_at','>=',$fromDate)
                                            ->whereDate('created_at','<=',$toDate);
            }else{
                $advanceUpiData = $advanceUpiData->whereDate('created_at',now());
            }
            return $advanceUpiData->get();
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' upiListingAdvanceDataForPdf() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to get upi payment listing at delivery 
     */
    public function upiListingOfPaymentAtDelivery($request)
    {
        try{
            $paymentType        =  3; //for upi
            $deliveryUpiData    = $this->payment->with('customer','getOrder:order_no,id','fabricSellingOrder:order_no,id')->where('payment_category_status',2)
                                                                                                                             ->whereJsonContains('payment_type',$paymentType);
            $fromDate           = session('fromDate');
            $toDate             = session('toDate');
            if(isset($fromDate) && isset($toDate))
            {
                $deliveryUpiData = $deliveryUpiData->whereDate('created_at','>=',$fromDate)
                                            ->whereDate('created_at','<=',$toDate);
            }else{
                $deliveryUpiData = $deliveryUpiData->whereDate('created_at',now());
            }
            return $deliveryUpiData->get();
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' upiListingOfPaymentAtDelivery() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to get upi Listing of payments at Credit Bill pay
     */
    public function upiListingOfPaymentAtCreditBill($request)
    {
        try{
            $paymentType =  3; //for upi
            $creditUpiData       = $this->payment->with('customer','getOrder:order_no,id','fabricSellingOrder:order_no,id')->where('payment_category_status',3)
                                                                                                                             ->whereJsonContains('payment_type',$paymentType);
            $fromDate           = session('fromDate');
            $toDate             = session('toDate');
            if(isset($fromDate) && isset($toDate))
            {
                $creditUpiData = $creditUpiData->whereDate('created_at','>=',$fromDate)
                                            ->whereDate('created_at','<=',$toDate);
            }else{
                $creditUpiData = $creditUpiData->whereDate('created_at',now());
            } 
            return $creditUpiData->get();
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' upiListingOfPaymentAtCreditBill() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification); 
        }
    } 

}