<?php

namespace App\Http\Controllers\Web\ReportsControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Web\OrderController;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderItemStatus;
use App\Models\Role;
use App\Models\User;
use App\Services\LogServices;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class DelayedOrdersController extends Controller
{
     #Bind LogServices
     protected $logServices;

     #Bind Role Model
     protected $role;
 
     #Bind Role Model
     protected $user;
 
     #Bind orderDetail
     protected $orderDetail;
 
     #Bind order item status model
     protected $orderItemStatus;

     #Bind order Model
     protected $order;

     #Bind OrderController Class
     protected $orderClass;

     #Bind the class Name as controller name
     protected $controller = "DelayedOrdersController";
     
     public function __construct(LogServices $logServices,Role $role,User $user,OrderDetail $orderDetail,OrderItemStatus $orderItemStatus,Order $order,OrderController $orderClass)
     {
         $this->logServices     = $logServices;
         $this->role            = $role;
         $this->user            = $user;
         $this->orderDetail     = $orderDetail;
         $this->orderItemStatus = $orderItemStatus;
         $this->order           = $order;
         $this->orderClass      = $orderClass;
     }

     /**
      *@method helps to get delayedOrdersList (GET)
      *@param request
      *@return DataTable
      */
     public function DelayedOrder(Request $request)
     {
        try{
           $delayedOrders =  $this->order->whereHas('getCustomer')->with('getCustomer','salesman')->where('delivery_date' ,'<=' ,now())->where('status',0)->orderBy('created_at','DESC');
           if($request->ajax())
           {
               $delayedOrdersData =  DataTables::of($delayedOrders)
               ->addColumn('customer_id',function($row){
                return isset($row->getCustomer) ? $row->getCustomer->customer_id : 'NA';
               })
               ->addColumn('customer_name',function($row){
                return isset($row->getCustomer) ? $row->getCustomer->name : 'NA';
               })
               ->addColumn('salesman_name',function($row){
                return isset($row->salesman) ? $row->salesman->name : 'NA';
               })
               ->editColumn('status',function($row){
                    if($row->status == 0)
                    {
                        return '<p class="panding_status">Pending</p>';
                    }else{
                        return '<p class="paid_status">Delivered</p>';
                    }
               })
               ->addColumn('action',function($row){
                return '<div class="table_view_icon">
                                            <a class="view_icon_table" title="View"
                                                href="'. route('delayed-order-view',['id'=> $row->slug]) .'">
                                                <img src="'. url('/assets/images/view-icon.svg') .'"
                                                    alt="view-icon"></a>
                        </div>';
               })
               ->rawColumns(['customer_id','customer_name','salesman_name','status','action'])
               ->make(true);
               return $delayedOrdersData;
           }
            return view('Admin.Reports.delayedOrder.delayed-order');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in DelayedOrder()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
     }
     
     /**
      *@method helps to get delayedOrdersView (GET)
      *@param orderSlug
      *@return view
      */
     public function DelayedOrderView(Request $request,$orderSlug)
     {
        try{
            $backUrlReferer = $request->header('referer');
            $data           = $this->orderClass->getCustomerOrderData($orderSlug);
            if(!$data)
            {
                $notification = [
                    'message' => "Data not found !!",
                    'alert-type' => "error"
                ];
                return redirect()->back()->with($notification);
            }
            return view('Admin.Reports.delayedOrder.delayed-order-view')->with($data,['backUrlReferer' => $backUrlReferer]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in DelayedOrderView()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
     }
}
