<?php

namespace App\Http\Controllers\Web\ReportsControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Web\OrderController;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderItemStatus;
use App\Models\Role;
use App\Models\User;
use App\Services\LogServices;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class BillingReportController extends Controller
{
    //
      #Bind LogServices
      protected $logServices;
  
      #Bind orderDetail
      protected $orderDetail;
 
      #Bind order Model
      protected $order;

      #Bind Customer Model
      protected $customer;
 
      #Bind the class Name as controller name
      protected $controller = "BillingReportController";
      
      public function __construct(LogServices $logServices,OrderDetail $orderDetail,Order $order,Customer $customer)
      {
          $this->logServices     = $logServices;
          $this->orderDetail     = $orderDetail;
          $this->order           = $order;
          $this->customer        = $customer;
      }
    public function CreditOutstanding(Request $request)
    {
        try{
            $allCustomer = $this->customer::orderBy('created_at','DESC');
            if($request->ajax())
            {
               $customers =  DataTables::of($allCustomer)->make(true);
               return $customers;
            }
            return view('Admin.Reports.billing.credit-outstanding');
        }catch(\Throwable $e){
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' CreditOutstanding() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    public function CreditOutstandingDetails(Request $request)
    {
        try{
            return view('Admin.Reports.billing.credit-outstanding-details');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' CreditOutstandingDetails() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
}
