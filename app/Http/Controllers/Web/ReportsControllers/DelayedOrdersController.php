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
     public function DelayedOrder()
     {
        try{
            return view('Admin.Reports.delayed-order');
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
     public function DelayedOrderView()
     {
        try{
            return view('Admin.Reports.delayed-order-view');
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
