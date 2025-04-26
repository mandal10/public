<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\AddCreditCouponRequest;
use App\Http\Requests\Web\UpdateCreditCouponRequest;
use App\Models\CreditCoupon;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use App\Services\AuthInfo;
use App\Services\LogServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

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

    #Bind AuthInfo Service
    protected $authInfo;

    #Bind Payment Model
    protected $payment;
     
    #name of current cntroller
    protected $controller = "CreditCouponController";

    public function __construct(LogServices $logServices,Order $order,Customer $customer,CreditCoupon $creditCoupon,AuthInfo $authInfo,Payment $payment)
    {
        $this->creditCoupon = $creditCoupon;
        $this->order        = $order;
        $this->customer     = $customer;
        $this->logServices  = $logServices;
        $this->authInfo     = $authInfo;
        $this->payment      = $payment;
    }

    /**
     * @method helps to get index page of credit coupon(GET)
     * @param
     * @return
     */
    public function CreditCoupon(Request $request)
    {
        try{
            $creditCouponList = $this->creditCoupon->with('getCustomer','getOrder','getFabricOrder')->orderBy('id','desc');
            if($request->ajax())
            {
                $creditCoupons = DataTables::of($creditCouponList)
                ->editColumn('coupon_code',function($row){
                    return '<div class="code_no">' . $row->coupon_code .'</div>';
                })
                ->editColumn('order_id',function($row){
                    return isset($row->order_id) ? $row->getOrder->order_no : '---';
                })
                ->editColumn('customer_id',function($row){
                    return isset($row->getCustomer) ? $row->getCustomer->customer_id : '---';
                })

                ->addColumn('customer_name', function($row) {
                    return isset($row->getCustomer) ? $row->getCustomer->name : 'NA';
                   })
                ->addColumn('customer_contact', function($row) {
                return isset($row->getCustomer) ? $row->getCustomer->contact : 'NA';
                })
                ->editColumn('fabric_selling_order_id',function($row){
                    return isset($row->fabric_selling_order_id) ? $row->getFabricOrder->order_no : '---';
                })
                ->addColumn('status', function($row) {
                    return '<label class="switch_togal">
                                       <input class="switch_togal_input" type="checkbox" '.($row->status ? 'checked' : '').' data-id="'.$row->slug.'"  data-on="Active" data-off="Not Active" data-onstyle="success" data-offstyle="danger" onclick="changeStatus(\''.$row->slug.'\')">
                                       <span class="slider_togal round"></span>
                                   </label>';
                   })
                ->addColumn ('action',function($row){
                    return '<div class="table_view_icon">
                                <a title="Edit" href="' . route('credit-coupon-edit', ['id' => $row->slug]) . '">
                                    <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                </a>
                            </div>
                        ';
                })
                ->rawColumns(['action','status','coupon_code','fabric_order_id'])
                    ->make(true);
                return $creditCoupons;
            }
            return view('Admin.CreditCoupon.credit-coupon');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' CreditCoupon() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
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
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' CreditCouponAdd() function','MFD_Web');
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
    public function storeCreditCoupon(AddCreditCouponRequest $request)
    {
        try{
            $data = [
                'slug'                    => str()->random(10), 
                'coupon_code'             => $request->coupon_code ?? '',
                'customer_id'             => $request->customer_id ?? '',
                'credit_amount'           => $request->credit_amount ?? null,
                'added_by'                => $this->authInfo->getUserId() ?? Auth::user()->id,
            ];
            $couponCreated = $this->creditCoupon->create($data);
            $notification = [
                'message'    => $couponCreated ? 'Credit coupon created successfully' : 'Something went wrong',
                'alert-type' => $couponCreated ? 'success' : 'error'
            ];
            // return redirect()->back()->with($notification, $couponCreated ? 200 : 400);
            return to_route('credit-coupon')->with($notification, $couponCreated ? 200 : 400);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' storeCreditCoupon() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
     /**
     * @method helps to change credit coupon status(POST)
     * @param
     * @return
     */
    public function changeStatus(Request $request)
    {
        try{
            $slug = $request->creditCouponSlug;
            if(isset($slug))
            {
                $coupon     = $this->creditCoupon->firstWhere('slug', $slug);
                $usedCouponCount = $this->payment->where('credit_coupon_id', $coupon->id)->count();
                if($usedCouponCount > 0)
                {
                    return response()->json(['error' => 'Cannot change status of used coupon','status' => false], 400);
                }
                if ($coupon) {
                                $status = $coupon->status == 0 ? 1 : 0;
                                $coupon->update(['status' => $status]);
                                return response()->json(['success' => 'Status updated successfully','status' => true],200);
                                } else {
                                    return response()->json(['error' => 'Coupon Code not found','status' => false],404);
                                }
            }
     } catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' changeStatus() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to get edit page of credit coupon (GET)
     * @param
     * @return
     */
    public function CreditCouponEdit($slug)
    {
        try{
            $customers    = $this->customer->select('customer_id','name','id','contact')->get();
            $creditCoupon = $this->creditCoupon->with('getCustomer')->firstWhere('slug',$slug);
            if(!$customers && !$creditCoupon)
            {
                $notification = [
                    'message'    => 'Data not found.',
                    'alert-type' => 'error'
                    ];
               return redirect()->back()->with($notification,404);
            }
            return view('Admin.CreditCoupon.credit-coupon-edit')->with(['customers' => $customers,'creditCoupon' => $creditCoupon]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' CreditCouponEdit() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to update credit coupon (POST)
     * @param
     * @return
     */
    public function updateCreditCoupon(UpdateCreditCouponRequest $request,$slug)
    {
        try{
            $creditCoupon = $this->creditCoupon->firstWhere('slug',$slug);
            if(!$creditCoupon)
            {
                $notification = [
                    'message'    => 'Data not found.',
                    'alert-type' => 'error'
                    ];
              return redirect()->back()->with($notification,404);
            }
            $data = [
                'credit_amount'  => $request->credit_amount ?? $creditCoupon->credit_amount,
                'customer_id'    => $request->customer_id   ?? $creditCoupon->customer_id,
                'updated_by'     => $this->authInfo->getUserId() ?? Auth::user()->id,
            ];
            $updateSuccess =  $creditCoupon->update($data);
            $notification = [
                 'message'    => $updateSuccess ? 'Coupon Code updated successfully' : 'Something went wrong',
                 'alert-type' => $updateSuccess ? 'success' : 'error'
                 ];
            //  return redirect()->back()->with($notification);
             return to_route('credit-coupon')->with($notification, $updateSuccess ? 200 : 400);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' updateCreditCoupon() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
}
