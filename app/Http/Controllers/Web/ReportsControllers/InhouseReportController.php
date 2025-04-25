<?php

namespace App\Http\Controllers\Web\ReportsControllers;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Web\OrderController;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\OrderDetail;
use App\Models\OrderItemStatus;
use App\Models\Role;
use App\Models\User;
use App\Services\LogServices;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class InhouseReportController extends Controller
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
     protected $controller = "InhouseReportController";
     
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
     * @method helps to get the inhouse reports
     */
    public function Inhouse()
    {
        try{
            return view('Admin.Reports.inhouse.inhouse');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in Inhouse()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to get the detail page of non expiry delivery (GET)
     * @param orderSlug
     * @return view
     */
    public function InhouseNonExpiryView(Request $request,$orderSlug)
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
            return view('Admin.Reports.inhouse.inhouse-non-expiry-view')->with($data,['backUrlReferer' => $backUrlReferer]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in Inhouse()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error',
            ];
         return redirect()->back()->with($notification);
        }
    }
     /**
     * @method helps to get the detail page of expiry delivery (GET)
     * @param orderSlug
     * @return view
     */
    public function InhouseExpiryView($orderSlug,Request $request)
    {
        try{
            $backUrlReferer = $request->header('referer');
            $data = $this->orderClass->getCustomerOrderData($orderSlug);
            if(!$data)
            {
                $notification = [
                    'message' => "Data not found !!",
                    'alert-type' => "error"
                ];
                return redirect()->back()->with($notification);
            }
            return view('Admin.Reports.inhouse.inhouse-expiry-view')->with($data,['backUrlReferer' => $backUrlReferer]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in Inhouse()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }
       /**
     * @method helps to render partial view of expiery and non expiry tab (GET)
     * @param request
     * @return view
     */
    public function renderPartialView(Request $request)
    {
        try{
            if($request->id == "expiry")
            {
                $table_view = view('Admin.Reports.inhouse.partialExpiryView')->render();
                return response()->json(['status' => true, 'id' => 'expiry', 'table_view' => $table_view]);
            }
            else{
                $table_view = view('Admin.Reports.inhouse.partialNonExpiryView')->render();
                return response()->json(['status' => true, 'id' => 'non_expiry', 'table_view' => $table_view]);
            }
        } catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in renderPartialView()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to fetch non expiry orders (GET)
     * @param request
     * @return dataTable 
     */
    public function renderNonExpiry(Request $request)
    {
        try{
            $nonExpireOrders =   $nonExpireOrders = $this->order->with('getCustomer:id,customer_id,name,contact','salesman','getPayments')
                                    ->withSum('getPayments as t_paid_amount', 'paid_amount')
                                        ->whereHas('orderDetail', function($q1) {
                                            $q1->nonExpiryItems();
                                    })
                                        ->with(['orderDetail' => function($q) {
                                            $q->nonExpiryItems();
                                    }])
                                        ->withCount(['orderDetail as orderDetailCount' => function ($q) {
                                            $q->nonExpiryItems();
                                    }])
                                   ->where('status', 0)
                                   ->havingRaw('total_item = orderDetailCount');

            if(isset($request->fromDate) && isset($request->toDate))
            {
                $nonExpireOrders = $nonExpireOrders->whereDate('delivery_date','>=',$request->fromDate)
                                                ->whereDate('delivery_date','<=',$request->toDate);
            }

            if($request->ajax())
            {
               $nonExpireOrder =  DataTables::of($nonExpireOrders)
               ->addColumn('customer_id',function($row){
                    return isset($row->getCustomer) ? $row->getCustomer->customer_id : 'NA';
                 })
                 ->addColumn('customer_name',function($row){
                    return isset($row->getCustomer) ? $row->getCustomer->name : 'NA';
                 })
                 ->addColumn('customer_contact',function($row){
                    return isset($row->getCustomer) ? $row->getCustomer->contact : 'NA';
                 })
                 ->editColumn('created_at',function($row){
                    return date('d-m-Y',strtotime($row->created_at));
                 })
                 ->editColumn('delivery_date',function($row){
                    return date('d-m-Y',strtotime($row->delivery_date));
                 })
                 ->addColumn('added_by',function($row){
                    return isset($row->salesman) ? $row->salesman->name : 'NA';
                 })
                 ->addColumn('paid_amount',function($row){
                    return $row->t_paid_amount ?? 0;
                 })
                 ->addColumn('due_amount',function($row){
                    return ($row->total_payment - $row->t_paid_amount) ?? 0;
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
                    return ' <div class="table_view_icon">
                                <a class="view_icon_table" title="View"
                                    href="'. route('inhouse-non-expiry-view',['id' => $row->slug]) .'">
                                    <img src="'. url('/assets/images/view-icon.svg') .'"
                                        alt="view-icon">
                                </a>
                            </div>';
                 })
                 ->rawColumns(['customer_id','delivery_date','customer_name','customer_contact','created_at','added_by','paid_amount','due_amount','action','status'])
                   ->make('true');
               return $nonExpireOrder;
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). ' In.'.$this->controller . ' in renderNonExpiry()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
           return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to fetch expiry orders (GET)
     * @param request
     * @return dataTable 
     */
    public function renderExpiry(Request $request)
    {
        try{
          $expireOrders = $this->order->with('getCustomer:id,customer_id,name,contact','salesman','getPayments')
            ->withSum('getPayments as t_paid_amount', 'paid_amount')
                ->whereHas('orderDetail', function($q1) {
                    $q1->expiryItems();
            })
                ->with(['orderDetail' => function($q) {
                    $q->expiryItems();
            }])
           ->where('status', 0);
           if(isset($request->fromDate) && isset($request->toDate))
           {
               $expireOrders = $expireOrders->whereDate('delivery_date','>=',$request->fromDate)
                                                ->whereDate('delivery_date','<=',$request->toDate);
           }
              
           if($request->ajax())
           {
              $ExpireOrder =  DataTables::of($expireOrders)
              ->addColumn('customer_id',function($row){
                   return isset($row->getCustomer) ? $row->getCustomer->customer_id : 'NA';
                })
                ->addColumn('customer_name',function($row){
                   return isset($row->getCustomer) ? $row->getCustomer->name : 'NA';
                })
                ->addColumn('customer_contact',function($row){
                   return isset($row->getCustomer) ? $row->getCustomer->contact : 'NA';
                })
                ->editColumn('created_at',function($row){
                   return date('d-m-Y',strtotime($row->created_at));
                })
                ->editColumn('delivery_date',function($row){
                   return date('d-m-Y',strtotime($row->delivery_date));
                })
                ->addColumn('added_by',function($row){
                   return isset($row->salesman) ? $row->salesman->name : 'NA';
                })
                ->addColumn('paid_amount',function($row){
                   return $row->t_paid_amount ?? 0;
                })
                ->addColumn('due_amount',function($row){
                   return ($row->total_payment - $row->t_paid_amount) ?? 0;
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
                   return ' <div class="table_view_icon">
                                <a class="view_icon_table" title="View"
                                    href="'. route('inhouse-expiry-view',['id' => $row->slug]) .'">
                                    <img src="'. url('/assets/images/view-icon.svg') .'"
                                        alt="view-icon">
                                </a>
                            </div>';
                })
                ->rawColumns(['customer_id','delivery_date','customer_name','customer_contact','created_at','added_by','paid_amount','due_amount','action','status'])
                  ->make('true');
              return $ExpireOrder;
           }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). ' In.'.$this->controller . ' in renderExpiry()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
           return redirect()->back()->with($notification);
        }
    }
}
