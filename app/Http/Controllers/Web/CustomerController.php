<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\CustomerUpdateRequest;
use App\Http\Requests\Web\UpdateOrderItemsRequest;
use App\Models\Customer;
use App\Models\Garments;
use App\Models\Measurment;
use App\Models\MeasurmentDetail;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use App\Services\LogServices;
use App\Services\UploadImage;
use App\Trait\StatusTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;

class CustomerController extends Controller
{
    use StatusTrait;

    #Bind Customer Model
    protected $customer;

    #Bind Log Services
    protected $logServices;

    #controller name
    protected $controller = "CustomerController";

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

    #Bind Garment
    protected $garment;

    # Bind measurement Model
    protected $measurement;

    public function __construct(Customer $customer,LogServices $logServices,UploadImage $upload,OrderDetail $orderDetail,MeasurmentDetail $measurementDetails,Order $order,Measurment $measurement,User $user,Garments $garment)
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
        $this->garment            = $garment;
    }

     /**
     * @method helps to get customer page(GET)
     * @param slug or requests data
     * @return message
     */
    public function customer(Request $request)
    {
        try{
            $customer = $this->customer->select('id','slug','avtar','name','customer_id','contact','created_at')->orderBy('id','DESC');
            if ($request->ajax()) {
                $customers = DataTables::of($customer)
                ->editColumn('avtar', function($row) {
                    if(!empty($row->avtar))
                    {
                        $avatarUrl = $this->imageBaseurl.$row->avtar;
                        return $avatarUrl;
                    }else{
                        return false;
                    }
                })
                ->addColumn ('action',function($row){
                    return '<div class="table_view_icon">
                                <a class="view_icon_table" href="' . route('customer-all-order', ['id' => $row->slug]) . '">
                                    <img src="' . url('/assets/images/view-icon.svg') . '" alt="view-icon">
                                </a>
                                <a href="' . route('customer-profile', ['id' => $row->slug]) . '">
                                    <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                </a>
                            </div>
                        ';
                })
                ->rawColumns(['action'])
                    ->make(true);
                return $customers;
            }
            return view('Admin.Customers.customer')->with(['customers' => $customer->get()]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' customer() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to get customer All Order(GET)
     * @param slug or requests data
     * @return message
     */
    public function customerAllOrder($slug,Request $request)
    {
        try{
            $customer              = $this->customer->whereSlug($slug)->first(); 
            $customerWithAllOrders = $this->order->with('salesman')
                                                 ->withSum('getPayments as t_paid_amount','paid_amount')
                                                 ->where(['customer_id' => $customer->id]);
            if ($request->ajax()) {
                $customerWithAllOrders = DataTables::of($customerWithAllOrders)
                    ->addColumn ('due_amount',function($row){
                        return ($row->total_payment - $row->t_paid_amount) ?? $row->total_payment;
                    })
                    ->editColumn('t_paid_amount',function($row){
                        return isset($row->t_paid_amount) ? $row->t_paid_amount : '---';
                    })
                    ->editColumn('advance_payment',function($row){
                        return isset($row->advance_payment) ? $row->advance_payment : '---';
                    })
                    ->addColumn ('action',function($row){
                        return '<div class="table_view_icon">
                                    <a class="view_icon_table" href="' . route('customer-view-order-detail', ['id' => $row->slug]) . '">
                                        <img src="' . url('/assets/images/view-icon.svg') . '" alt="view-icon">
                                    </a>
                                    <a href="' . route('customer-edit-order-detail', ['id' => $row->slug]) . '">
                                        <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                    </a>
                                </div>
                            ';
                    })
                    ->with([
                        'customerName'  => $customer->name,
                    ])
                    ->rawColumns(['action','due_amount'])
                        ->make(true);
                    return $customerWithAllOrders;
            }        
            return view('Admin.Customers.customer-all-order')->with(['customerAllOrders' => $customerWithAllOrders->get()]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' customerAllOrder() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

     /**
     * @method helps to get customer Edit Page(GET)
     * @param slug or requests data
     * @return message
     */
    public function customerProfileEdit(Request $request,$slug)
    {
       try{
            $customer = $this->customer->firstWhere(['slug'=> $slug]);
            if(!$customer)
            {
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                    ];
                    return redirect()->back()->with($notification);
            }
            return view('Admin.Customers.customer-profile-edit')->with(['customer' => $customer]);
         }catch(\Throwable $e)
         {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' customerProfileEdit() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

     /**
     * @method helps to get customer Order detail view page(GET)
     * @param slug or requests data
     * @return message
     */
    public function customerViewOrderDetail($slug)
    {
        try{
            $data = $this->getCustomerOrderData($slug);
            return view('Admin.Customers.customer-view-order-detail')->with($data);
         }catch(\Throwable $e)
         {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' customerViewOrderDetail() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

     /**
     * @method helps to get customer Order detail edit page(GET)
     * @param slug or requests data
     * @return message
     */
    public function customerEditOrderDetail(UpdateOrderItemsRequest $request,$slug)
    {
        try{
             $data = $this->getCustomerOrderData($slug);
            return view('Admin.Customers.customer-edit-order-detail')
                          ->with($data);
         }catch(\Throwable $e)
         {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' customerEditOrderDetail() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to update customer profile(POST)
     * @param slug or requests data
     * @return message
     */
    public function updateCustomerProfile(CustomerUpdateRequest $request,$slug)
    {
        try{
            $getCustomer = $this->customer->firstWhere(['slug' => $slug]);
            if (!$getCustomer) {
                return redirect()->back()->with([
                    'message' => 'User not found',
                    'alert-type' => 'error'
                ], 404);
            }
            $avtar = $getCustomer->avtar;
            if ($request->hasFile('profile')) {
                if ($avtar && $avtar != '' && $this->s3->exists($avtar)) {
                    $this->s3->delete($avtar);
                }
                $avtar = $this->upload->uploadToS3('customer/profile', $request->file('profile')) ?? '';
            }
            $data = [
                'name'     => $request->name ?? $getCustomer->name,
                'contact'  => $request->contact ?? $getCustomer->contact,
                'avtar'    => $avtar,
            ];
            $updateSuccess = $getCustomer->update($data);
            $notification = [
                'message' => $updateSuccess ? 'Profile updated successfully' : 'Something went wrong',
                'alert-type' => $updateSuccess ? 'success' : 'error'
            ];
            return redirect()->back()->with($notification, $updateSuccess ? 200 : 400);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' updateCustomerProfile() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to update customer order items(POST)
     * @param slug or requests data
     * @return message
     */
    public function updateCustomerOrderItems(UpdateOrderItemsRequest $request,$slug)
    {
    
            $measurementDetails = [];
            $totalStichingPrice = 0;
            $totalAmount        = 0;
            $order = $this->order->firstWhere(['id' => $request->order_id]);
            $upperBodyMeasurementDetails = $this->measurementDetails->where(['customer_id' => $order->customer_id, 'measurement_type' => 2])->pluck('value', 'key')->toArray();
            $lowerBodyMeasurementDetails = $this->measurementDetails->where(['customer_id' => $order->customer_id, 'measurement_type' => 3])->pluck('value', 'key')->toArray();

            // Upper body data
            $upperBodyData = [
                'BL'     => $request->BL ?? 0,
                'SL'     => $request->SL ?? 0,
                'SSL'   => $request->S_SL ?? 0,
                'SH'     => $request->SH ?? 0,
                'N'      => $request->N ?? 0,
                'C'      => $request->C ?? 0,
                'LC'     => $request->LC ?? 0,
                'W'      => $request->W ?? 0,
                'H'      => $request->H ?? 0,
                'AC'     => $request->AC ?? 0,
                'B'      => $request->B ?? 0,
                'BC'     => $request->BC ?? 0,
                'RB'     => $request->RB ?? 0,
                'SB'     => $request->SB ?? 0,
                'RS'     => $request->RS ?? 0,
                'LS'     => $request->LS ?? 0,
                'E'      => $request->E ?? 0
            ];

            // dd($upperBodyData);
            // Lower body data
            $lowerBodyData = [
                'L'      => $request->lower_body_L ?? 0,
                'IL'     => $request->lower_body_IL ?? 0,
                'W'      => $request->lower_body_W ?? 0,
                'H'      => $request->lower_body_H ?? 0,
                'C'      => $request->lower_body_C ?? 0,
                'B'      => $request->lower_body_B ?? 0,
                'S'      => $request->lower_body_S ?? 0,
                'TH'     => $request->lower_body_TH ?? 0,
                'K'      => $request->lower_body_K ?? 0,
            ];

            // Update measurement details
            foreach ($upperBodyMeasurementDetails as $key => $value) {
                if (array_key_exists($key, $upperBodyData)) {
                    $upperBodyMeasurementDetails[$key] = $upperBodyData[$key];
                }
            }

            foreach ($lowerBodyMeasurementDetails as $key => $value) {
                if (array_key_exists($key, $lowerBodyData)) {
                    $lowerBodyMeasurementDetails[$key] = $lowerBodyData[$key];
                }
            }
            $updateSuccess = false;
            try {
                // Updating the measurement details in the database
                foreach ($upperBodyMeasurementDetails as $key => $value) {
                    $this->measurementDetails->where(['customer_id' => $order->customer_id, 'measurement_type' => 2, 'key' => $key])
                        ->update(['value' => $value]);
                }
                // Update lower body measurement details
                foreach ($lowerBodyMeasurementDetails as $key => $value) {
                    $this->measurementDetails->where(['customer_id' => $order->customer_id, 'measurement_type' => 3, 'key' => $key])
                        ->update(['value' => $value]);
                }

         
                // Update order items
                if (isset($request->orderItems) && sizeof($request->orderItems) > 0) {
                    foreach ($request->orderItems as $item) {
                        $orderItems = $this->orderDetail->firstWhere('slug', $item['slug']); 

                        $measurementDetails = [
                            'id'     => $item['measurement_detail_id'],
                            'length' => $item['length_value'] ?? 0,
                        ];

                        $measureLength = $this->measurementDetails->firstWhere(['id' => $measurementDetails['id']]);
                        $mData = [
                            'value' => $measurementDetails['length'],
                        ];

                        // Prepare order item data
                        $data = [
                            'delivery_date'     => $item['delivery_date'] ?? $orderItems->delivery_date,
                            'stitching_amount'  => $item['stitching_amount'] ?? $orderItems->stitching_amount,
                            'embroidery_amount' => $item['embroidery_amount'] ?? $orderItems->embroidery_amount,
                            'qty'               => $item['qty'] ?? $orderItems->qty,
                            'buttons'           => $item['buttons'] ?? $orderItems->buttons,
                            'quality'           => isset($item['good_quality']) ? 1 : 0,
                            'extra_amount'      => $item['extra_amount'] ?? $orderItems->orderItems,
                            'total_amount'      => ($item['embroidery_amount'] + $item['stitching_amount'] + $item['extra_amount'] + $orderItems->fabric_amount) * $item['qty'],
                        ];

                        // Update total stitching price and amount
                        $totalStichingPrice += $item['stitching_amount'];
                        $orderItems->update($data);
                        if(isset($measureLength))
                        {
                            $measureLength->update($mData);
                        }
                        // Calculate total amount for this order item
                        $totalAmount += $orderItems->total_amount;
                    }
                }

                // Update the main order table
                $oData = [
                    'delivery_date' => isset($request->deliveryDate) ? $request->deliveryDate : $order->delivery_date,
                    'total_payment' => $totalAmount ?? $order->total_payment,
                ];
                $order->update($oData);

                $updateSuccess = true;
            } catch (\Throwable $e) {
                    $updateSuccess = false;
                    $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' inside updateCustomerOrderItems()','MFD_Web');
                    $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                    ];
                    return redirect()->back()->with($notification);
            }

            $notification = [
                'message'    => $updateSuccess ? 'Order updated successfully' : 'Something went wrong',
                'alert-type' => $updateSuccess ? 'success' : 'error',
            ];

            return redirect()->back()->with($notification, $updateSuccess ? 200 : 400);
    }

    /**
     * @method helps to get customer order page(GET)
     * @param slug or requests data
     * @return message
     */
    public function getCustomerOrderData($slug)
    {
        try{
                $order                   = $this->order->whereHas('getCustomer')->with('getCustomer')->withSum('orderDetail as t_stiching_price','stitching_amount')
                                                                                    ->withSum('orderDetail as t_extra_amount','extra_amount')
                                                                                    ->firstWhere(['slug'=> $slug]);  
                                                                                 
                $salesman                = $this->user->firstWhere('id' ,$order->added_by); 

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
            }catch(\Throwable $e)
            {
                $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' getCustomerOrderData() function','MFD_Web');
                $notification = [
                    'message'    => 'An error occurred. Please try again later.',
                    'alert-type' => 'error'
                ];
                return redirect()->back()->with($notification);
            }
    }
}
