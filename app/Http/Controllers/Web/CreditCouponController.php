<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CreditCoupon;
use App\Models\Customer;
use App\Models\Order;
use App\Services\LogServices;
use Illuminate\Http\Request;

class CreditCouponController extends Controller
{
    #Bind Coupon Model
    protected $creditCoupon ;

    #Bind Log Services
    protected $logServices;
 
    #Bind Order Model
    protected $order;
 
    #Bind Customer Model
    protected $customer;
     
    #name of current cntroller
    protected $controller = "CreditCouponController";

    public function __construct(LogServices $logServices,Order $order,Customer $customer,CreditCoupon $creditCoupon)
    {
        $this->creditCoupon = $creditCoupon;
        $this->order        = $order;
        $this->customer     = $customer;
        $this->logServices  = $logServices;
    }

    public function CreditCoupon()
    {
        return view('Admin.CreditCoupon.credit-coupon');
    }
    /**
     * @method helps to get Add page of credit coupon(GET)
     * @param
     * @return
     */
    public function CreditCouponAdd()
    {
        try{
            $customers = $this->customer->select('customer_id','name','id','contact')->get();
            if(!$customers)
            {
                $notification = [
                    'message'    => 'Customer lists not found.',
                    'alert-type' => 'error'
                    ];
               return redirect()->back()->with($notification,404);
            }
            return view('Admin.CreditCoupon.credit-coupon-add')->with(['customers' => $customers]);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web');
                $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
                ];
           return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to store Add credit coupon(POST)
     * @param
     * @return
     */
    public function storeCreditCoupon(Request $request)
    {
        dd($request->all());
    }
    public function CreditCouponEdit()
    {
        return view('Admin.CreditCoupon.credit-coupon-edit');
    }
}
