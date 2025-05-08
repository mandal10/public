<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\AddCouponRequest;
use App\Models\CouponCode;
use App\Models\Customer;
use App\Models\Order;
use App\Services\AuthInfo;
use App\Services\LogServices;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class CouponController extends Controller
{
    #Bind Coupon Model
    protected $coupon ;

    #Bind Log Services
    protected $logServices;

    #Bind Order Model
    protected $order;

    #Bind Customer Model
    protected $customer;

    #Bind AuthInfo Service
    protected $authInfo;
    
    #name of current cntroller
    protected $controller = "CouponController";

    public function __construct(CouponCode $coupon,LogServices $logServices,Order $order,Customer $customer,AuthInfo $authInfo)
    {
        $this->coupon      = $coupon;
        $this->logServices = $logServices;
        $this->order       = $order;
        $this->customer    = $customer;
        $this->authInfo    = $authInfo;
    }

    /**
     * @method helps to get Coupons code list(GET)
     * @param
     * @return 
     */
    public function CouponCode(Request $request)
    {   
        try{
            $couponData = $this->coupon::orderBy('created_at','DESC');
            if ($request->ajax()) {
                $coupons = DataTables::of($couponData)
                ->editColumn('coupon_code',function($row){
                    return '<div class="code_no">' . $row->coupon_code .'</div>';
                })
                ->editColumn('discount_percentage', function($row) {
                   return '<div class="discounts_no">' . $row->discount_percentage . '% off' . '</div>';
                })
                ->addColumn('total_used',function($row){
                    $totalUsedCoupon = $this->order->where('discount_coupon',$row->coupon_code)->count();
                        return $totalUsedCoupon .' Used'. 
                        '<a class="view_icon_table mr-0 ml-1" title="View"
                            href="'. route('coupon-used-list',['id' => $row->slug]) .'">
                            <img src="'. url('/assets/images/view-icon.svg') .'"
                                alt="view-icon"></a>';
                })
                ->addColumn('status', function($row) {
                    return '<label class="switch_togal">
                                       <input class="switch_togal_input" type="checkbox" '.($row->status ? 'checked' : '').' data-id="'.$row->slug.'"  data-on="Active" data-off="Not Active" data-onstyle="success" data-offstyle="danger" onclick="changeStatus(\''.$row->slug.'\')">
                                       <span class="slider_togal round"></span>
                                   </label>';
                   })
                ->addColumn ('action',function($row){
                    return '<div class="table_view_icon">
                                <a title="Edit" href="' . route('coupon-edit', ['id' => $row->slug]) . '">
                                    <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                </a>
                            </div>
                        ';
                })
                ->rawColumns(['action','total_used','discount_percentage','status','coupon_code'])
                    ->make(true);
                return $coupons;
            }
            return view('Admin.Coupon.coupon-code')->with(['coupon' => $couponData->get()]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' CouponCode() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    public function CouponAdd()
    {
        return view('Admin.Coupon.coupon-add');
    }
    
    /**
     * @method helps to add Coupons code (POST)
     * @param
     * @return 
     */
    public function storeCoupon(AddCouponRequest $request)
    {
        try{
            $data = [
                'slug'                    => str()->random(10), 
                'coupon_code'             => $request->coupon_code ?? '',
                'discount_percentage'     => $request->discount_percentage ?? null,
                'start_at'                => $request->start_at ?? '',
                'end_at'                  => $request->end_at ?? '',
                'added_by'                => $this->authInfo->getUserId() ?? Auth::user()->id,
            ];
            $couponCreated = $this->coupon->create($data);
            $notification = [
                'message'    => $couponCreated ? 'coupon created successfully' : 'Something went wrong',
                'alert-type' => $couponCreated ? 'success' : 'error'
            ];
            // return redirect()->back()->with($notification, $couponCreated ? 200 : 400);
            return to_route('coupon-code')->with($notification, $couponCreated ? 200 : 400);
        }
        catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' storeCoupon() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to make Coupons code edit (GET)
     * @param
     * @return 
     */
    public function CouponEdit($slug)
    {
        try{
            $coupon = $this->coupon->firstWhere('slug',$slug);
            if(!$coupon)
            {
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                    ];
                    return redirect()->back()->with($notification);
            }
           return view('Admin.Coupon.coupon-edit')->with(['coupon' => $coupon]);
        }
        catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' CouponEdit() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to update Coupons code  (POST)
     * @param
     * @return 
     */
    public function updateCoupon(Request $request,$slug)
    {
        try{
            $couponCode  = $this->coupon->firstWhere('slug',$slug);
            if(!$couponCode)
            {
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                    ];
                    return redirect()->back()->with($notification);
            }
            $data = [
                'discount_percentage'   => $request->discount_percentage ?? $couponCode->discount_percentage,
                'end_at'                => $request->end_at  ?? $couponCode->end_at,
                'updated_by'            => $this->authInfo->getUserId() ?? Auth::user()->id,
            ];
           $updateSuccess =  $couponCode->update($data);
           $notification = [
                'message'    => $updateSuccess ? 'Coupon Code updated successfully' : 'Something went wrong',
                'alert-type' => $updateSuccess ? 'success' : 'error'
                ];
        //   return redirect()->back()->with($notification, $updateSuccess ? 200 : 400);
          return to_route('coupon-code')->with($notification, $updateSuccess ? 200 : 400);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' updateCoupon() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to update show coupon used by users|| customers (POST)
     * @param
     * @return 
     */
    public function CouponUsedList($couponSlug,Request $request)
    {
        try{
            $couponCode        = $this->coupon->with('couponInOrder')->firstWhere('slug',$couponSlug);
            if(!$couponCode)
            {
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                    ];
                 return redirect()->back()->with($notification);
            }
            if ($request->ajax()) {
                $customers = DataTables::of($couponCode->couponInOrder)
                ->editColumn('discount_coupon',function($row){
                    return '<div class="code_no">'. $row->discount_coupon.'</div>';
                })
                ->editColumn('customer_id', function($row) {
                       $customer =  $this->customer->where('id',$row->customer_id)->select('name')->first();
                    return isset($customer) ? $customer->name : 'NA';
                 })->addcolumn('discount_percentage',function($row){
                        $coupon = $this->coupon->where('coupon_code',$row->discount_coupon)->first();
                    return '<div class="discounts_no">' .$coupon->discount_percentage .'% off' . '</div>';
                 })
                 ->editColumn('created_at',function($row){
                    return Carbon::parse($row->created_at)->format('Y-m-d');
                 })->with(['coupon' => $couponCode])
                 ->rawColumns(['discount_percentage','discount_coupon'])
                ->make(true);
                return $customers;
                }
           return view('Admin.Coupon.coupon-used-list');
        }
        catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' CouponUsedList() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to make Coupons code status change(GET)
     * @param
     * @return 
     */
    public function changeStatus(Request $request)
    {
        try{
            $slug = $request->couponSlug;
            if(isset($slug))
            {
                $coupon = $this->coupon->firstWhere('slug', $slug);
                if ($coupon) {
                                $status = $coupon->status == 0 ? 1 : 0;
                                $coupon->update(['status' => $status]);
                                return response()->json(['success' => 'Status updated successfully','status' => true],200);
                                } else {
                                    return response()->json(['error' => 'Coupon Code not found'],404);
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

}
