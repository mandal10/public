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
     * @method helps to get the billing dashboard (GET)
     * @param nothing
     * @return view
     */
    public function Dashboard()
    {
        try{
            return view('Billing.dashboard.dashboard');
        }catch(\Exception $e)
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
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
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
    public function showPettyCashList(Request $request)
    {
        try{
            $pettyCashList =  $this->pettyCash::whereDate('created_at' ,'>=',Carbon::parse('first day of this month'))->orderBy('id','DESC');
           if($request->ajax())
           {
                $pettyData = DataTables::of($pettyCashList)
                ->editColumn('amount',function($row){
                    return " ₹".$row->amount;
                })
                ->editColumn('payment_type',function($row){
                    return str()->ucfirst($row->payment_type);
                })
                ->rawColumns(['amount','payment_type'])
                ->make(true);
                return $pettyData;
           }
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
}
