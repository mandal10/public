<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Measurment;
use App\Models\MeasurmentDetail;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use App\Services\LogServices;
use App\Services\UploadImage;
use App\Trait\StatusTrait;
use Illuminate\Http\Request;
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

    # Bind measurement Model
    protected $measurement;

    public function __construct(Customer $customer,LogServices $logServices,UploadImage $upload,OrderDetail $orderDetail,MeasurmentDetail $measurementDetails,Order $order,Measurment $measurement,User $user)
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
            $order = $this->order->with('getCustomer')->where('status',$orderStatus);
            if ($request->ajax()) {
                $order = DataTables::of($order) 
                    ->addColumn('customer_name',function($row){
                        return $row->getCustomer->name;
                    })
                    ->addColumn('customer_contact',function($row){
                        return $row->getCustomer->contact;
                    })
                    ->addColumn('due_amount',function($row){
                        $dueAmount = $row->total_payment - $row->advance_payment;
                        return $dueAmount;
                    })
                    ->addColumn('action',function($row){
                        if($row->status == 1)
                        {
                        return  '<div class="table_view_icon">
                                    <a class="view_icon_table" href="' . route('complete-order-view') . '">
                                        <img src="' . url('/assets/images/view-icon.svg') .'" alt="view-icon"></a>
                                    <a class="view_icon_table" href="' . route('complete-order-edit') . '">
                                        <img src="'.url('/assets/images/edit-icon.svg').'" alt="edit-icon"></a>
                                    <button onclick="callDeleteModal(\''.$row->slug.'\')" class="deleteIcon">
                                        <img src="'. url('/assets/images/delete.png') .'" alt="edit-icon"></button>
                               </div>';
                        }else{
                            return  '<div class="table_view_icon">
                                        <a class="view_icon_table"
                                            href="'. route('running-order-view') .'">
                                            <img src="'. url('/assets/images/view-icon.svg') .'"
                                                alt="view-icon"></a>
                                        <a href="'. route('running-order-edit') .'">
                                            <img src="'. url('/assets/images/edit-icon.svg') .'"
                                                alt="edit-icon"></a>
                                    </div>';
                        }
                    })
                    ->rawColumns(['due_amount','action','customer_contact','customer_name'])
                    ->make(true);
                return $order;
            }
            return view('Admin.Orders.orders');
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
     * @method helps to get running order view page
     * @param
     * @return 
     */
    public function RunningOrdersView()
    {
        try{
            return view('Admin.Orders.running-orders-view');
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
     * @method helps to get running order edit  page
     * @param
     * @return 
     */
    public function RunningOrdersEdit()
    {
        try{
            return view('Admin.Orders.running-orders-edit');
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
     * @method helps to get complete order view  page
     * @param
     * @return 
     */
    public function CompleteOrdersView()
    {
        try{
            return view('Admin.Orders.complete-order-view');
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
     * @method helps to get complete order edit  page
     * @param
     * @return 
     */
    public function CompleteOrdersEdit()
    {
        try{
            return view('Admin.Orders.complete-order-edit');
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
     * @method helps to delete order 
     * @param
     * @return 
     */
    public function deleteOrder(Request $request)
    {
        dd($request->all());
    }
}
