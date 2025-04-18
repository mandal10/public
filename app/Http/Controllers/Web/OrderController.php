<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CreditCoupon;
use App\Models\Customer;
use App\Models\History;
use App\Models\Measurment;
use App\Models\MeasurmentDetail;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderHistory;
use App\Models\User;
use App\Services\LogServices;
use App\Services\UploadImage;
use App\Trait\StatusTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{
    use StatusTrait;

    #Bind Customer Model
    protected $customer;

    #Bind Log Services
    protected $logServices;

    #controller name
    protected $controller = "OrderController";

    # Bind s3
    protected $s3;

     # Bind User Model
     protected $user;

    # Bind UploadImage service
    protected $upload;

    # Bind orderDetail Model
    protected $orderDetail;

    # Bind orderDetail Model
    protected $order;

    # Bind measurementDetail Model
    protected $measurementDetails;

    # Bind measurement Model
    protected $measurement;

    #Bind History Model
    protected $history;

    #Bind Model OrderHistory Model
    protected $orderHistory;

     #Bind Model creditCoupon Model
     protected $creditCoupon;

    public function __construct(Customer $customer,LogServices $logServices,UploadImage $upload,OrderDetail $orderDetail,MeasurmentDetail $measurementDetails,Order $order,Measurment $measurement,User $user,History $history,OrderHistory $orderHistory,CreditCoupon $creditCoupon)
    {
        $this->customer           = $customer;
        $this->logServices        = $logServices;
        $this->s3                 = Storage::disk('s3');
        $this->upload             = $upload;
        $this->orderDetail        = $orderDetail;
        $this->measurementDetails = $measurementDetails;
        $this->order              = $order;
        $this->measurement        = $measurement;
        $this->user               = $user;
        $this->history            = $history;
        $this->orderHistory       = $orderHistory;
        $this->creditCoupon       = $creditCoupon;
    }
    /**
     * @method helps to get order index page
     * @param
     * @return 
     */
    public function orders(Request $request)
    {
        try{
            $orderStatus = $request->order_status;
            $order = $this->order->whereHas('getCustomer')->with('getCustomer','getPayments')
                                                            ->withSum('getPayments as t_paid_amount','paid_amount')
                                                            ->where(['status'=>$orderStatus,'order_type' => 1])->orderBy('created_at','DESC');
            if ($request->ajax()) {
                $order = DataTables::of($order) 
                    ->addColumn('customer_name',function($row){
                        return isset($row->getCustomer) ? $row->getCustomer->name : '---';
                    })
                    ->addColumn('customer_contact',function($row){
                        return  isset($row->getCustomer) ? $row->getCustomer->contact : '---';
                    })
                    ->editColumn('customer_id',function($row){
                        return  isset($row->getCustomer) ? $row->getCustomer->customer_id : '---';
                    })
                    ->addColumn('due_amount',function($row){
                        $dueAmount = ($row->total_payment - $row->t_paid_amount) ?? $row->total_payment;
                        return $dueAmount ?? 0;
                    })
                    ->editColumn('t_paid_amount',function($row){
                        return isset($row->t_paid_amount) ? " ₹".$row->t_paid_amount : "---";
                    })
                    ->addColumn('action',function($row){
                        if($row->status == 1)
                        {
                        return  '<div class="table_view_icon">
                                    <a class="view_icon_table" href="' . route('complete-order-view',['id' => $row->slug]) . '">
                                        <img src="' . url('/assets/images/view-icon.svg') .'" alt="view-icon"></a>
                                    <a onclick="callDeleteModal(\''.$row->slug.'\')" class="deleteIcon">
                                        <img src="'. url('/assets/images/delete.png') .'" alt="edit-icon"></a>
                               </div>';
                        }else{
                            return  '<div class="table_view_icon">
                                        <a class="view_icon_table"
                                            href="'. route('running-order-view',['id' => $row->slug]) .'">
                                            <img src="'. url('/assets/images/view-icon.svg') .'"
                                                alt="view-icon"></a>
                                        <a href="'. route('running-order-edit',['id' => $row->slug]) .'">
                                            <img src="'. url('/assets/images/edit-icon.svg') .'"
                                                alt="edit-icon"></a>
                                    </div>';
                        }
                    })
                    ->rawColumns(['due_amount','action','customer_contact','customer_name','customer_id'])
                    ->make(true);
                return $order;
            }
            return view('Admin.Orders.orders');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' orders() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

     /**
     * @method helps to get running order view page
     * @param
     * @return 
     */
    public function RunningOrdersView($slug)
    {
        try{
            $data = $this->getCustomerOrderData($slug);
            return view('Admin.Orders.running-orders-view')->with($data);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' RunningOrdersView() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
     /**
     * @method helps to get running order edit  page
     * @param
     * @return 
     */
    public function RunningOrdersEdit($slug)
    {
        try{
            $data = $this->getCustomerOrderData($slug);
            return view('Admin.Orders.running-orders-edit')->with($data);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' RunningOrdersEdit() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to get complete order view  page
     * @param
     * @return 
     */
    public function CompleteOrdersView($slug)
    {
        try{
            $order =  $this->order->with('getCustomer','salesman')
                                    ->withSum('getPayments as t_paid_amount','paid_amount')
                                    ->firstWhere('slug',$slug);


            if(!$order)
            {
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                    ];
                return redirect()->back()->with($notification);
            }
            return view('Admin.Orders.complete-order-view')->with(['order' => $order]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' CompleteOrdersView() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

     /**
     * @method helps to get complete order edit  page
     * @param
     * @return 
     */
    public function CompleteOrdersEdit($slug)
    {
        try{
            $order =  $this->order->with('getCustomer','salesman')->firstWhere('slug',$slug);
            if(!$order)
            {
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                    ];
                return redirect()->back()->with($notification);
            }
            return view('Admin.Orders.complete-order-edit')->with(['order' => $order]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' CompleteOrdersEdit() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to delete order 
     * @param
     * @return 
     */
    public function deleteOrder(Request $request)
    {
            $slug = $request->orderSlug;
            if(!$slug)
            {
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                    ];
                return redirect()->back()->with($notification);
            }
            $order              = $this->order->firstWhere('slug',$slug);
            if(!$order)
            {
                $notification = [
                    'message'    => 'Order not found.',
                    'alert-type' => 'error'
                    ];
                return redirect()->back()->with($notification);
            }
            DB::beginTransaction();

            try {
                // Delete related records
                 $this->history->where('order_id',$order->id)->delete();
                 $this->measurementDetails->where('order_id',$order->id)->delete();
                 $this->measurement->where('order_id',$order->id)->delete();
                 $this->orderHistory->where('order_id',$order->id)->delete();
                 $this->orderDetail->where('order_id',$order->id)->delete();
                 $this->creditCoupon->where('order_id',$order->id)->delete();

                // Delete the order itself
                $orderDeleted = $order->delete();
            
                if ($orderDeleted) {
                    DB::commit();
                    return response()->json(['success' => 'Order deleted successfully','status' => true],200);
                } else {
                    DB::rollBack();
                    return response()->json(['success' => 'Order deletion failed','status' => true],404);
                }
            }
        catch(\Exception $e)
        {
            DB::rollBack();
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' inside deleteOrder()','MFD_Web');
            return response()->json(['success' => 'An error occurred. Please try again later','status' => true],400);
        }
    }
     /**
     * @method helps to get customer order page(GET)
     * @param slug or requests data
     * @return message
     */
    public function getCustomerOrderData($slug)
    {
        try{
                $order                   = $this->order->withSum('orderDetail as t_stiching_price','stitching_amount')
                                                                                    ->withSum('orderDetail as t_extra_amount','extra_amount')
                                                                                    ->firstWhere(['slug'=> $slug]);  
                                                                                 
                $salesman                = $this->user->firstWhere('id' ,$order->added_by); 

                // $orderDetails            = $this->orderDetail->with('getGarments.lengthMeasurement')->where(['order_id' => $order->id])->get();
                $orderDetails            = $this->orderDetail->join('orders','orders.id','=','order_details.order_id')
                                                                ->join('measurment_details','measurment_details.customer_id','=','orders.customer_id')
                                                                ->where(['order_details.order_id' => $order->id,'measurment_details.measurement_type'=>1])->groupBy('measurment_details.key')
                                                                ->select([
                                                                'order_details.*',
                                                                'measurment_details.id as me_id','measurment_details.measurment_id','measurment_details.customer_id','measurment_details.measurement_type','measurment_details.order_id','measurment_details.key','measurment_details.value',
                                                                'orders.id','orders.customer_id','orders.order_no'
                                                            ])
                                                          ->get();

                $measurements            = $this->measurement->with('measurementDetail')
                                                                                    ->where('customer_id', $order->customer_id)
                                                                                    ->whereIn('measurment_type', [1, 2, 3])
                                                                                    ->get()
                                                                                    ->groupBy('measurment_type'); 
                $allUpperBodyMeasurements = $measurements->get(2); 
                $allLowerBodyMeasurements = $measurements->get(3); 
         

                $allUpperBodyMeasurements = isset($allUpperBodyMeasurements) ? $allUpperBodyMeasurements->first() : null; 

                $upperBodyArray           = isset($allUpperBodyMeasurements) && is_object($allUpperBodyMeasurements) && isset($allUpperBodyMeasurements->measurementDetail) && !empty($allUpperBodyMeasurements->measurementDetail) 
                                                                                        ? $allUpperBodyMeasurements->measurementDetail 
                                                                                        : null;

                $upperBodymeasurement     = isset($upperBodyArray) && !empty($upperBodyArray) 
                                                        ? collect($upperBodyArray)->pluck('value', 'key')->toArray() 
                                                        : [];


                $allLowerBodyMeasurements = isset($allLowerBodyMeasurements) ? $allLowerBodyMeasurements->first() : null;
                $lowerBodyArray           = isset($allLowerBodyMeasurements) && is_object($allLowerBodyMeasurements) && isset($allLowerBodyMeasurements->measurementDetail) && !empty($allLowerBodyMeasurements->measurementDetail) 
                                                                                ? $allLowerBodyMeasurements->measurementDetail 
                                                                                : null;
                $lowerBodymeasurement     = isset($lowerBodyArray) && !empty($lowerBodyArray) 
                                                                            ? collect($lowerBodyArray)->pluck('value', 'key')->toArray() 
                                                                            : [];

                collect($orderDetails)->map(function ($q) {
                                $qrCode       =  $this->upload->qrShow($q->item_qr);
                                $q['qr_code'] =  $qrCode;
                                return $q;
                });
                $customer     = $this->customer->where(['id' => $order->customer_id])->first();
                // dd($orderDetails);
                // $qrCode       =  $this->upload->qrShow($order->slug);
                if(!$order && !$salesman)
                {
                $notification = [
                                'message'    => 'An error occurred. Please try again later.',
                                'alert-type' => 'error'
                                ];
                                return redirect()->back()->with($notification);
                }
                $data = [
                            'upperBodymeasurement'     => isset($upperBodymeasurement) ? $upperBodymeasurement : [],
                            'measurementWithDetails'   => isset($measurements) ? $measurements : '',
                            'lowerBodymeasurement'     => isset($lowerBodymeasurement) ? $lowerBodymeasurement : [],
                            'orderItems'               => isset($orderDetails) ? $orderDetails : [],
                            'salesman'                 => $salesman ,
                            'customer'                 => $customer,
                            'order'                    => $order,
                ];
                return $data;
            }catch(\Throwable $e){
                $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller .' in getCustomerOrderData()','MFD_Web');
                $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
                ];
                return redirect()->back()->with($notification);
            }
    }
}
