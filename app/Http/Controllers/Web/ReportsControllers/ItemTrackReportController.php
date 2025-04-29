<?php

namespace App\Http\Controllers\Web\ReportsControllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderHistory;
use Illuminate\Http\Request;
use App\Services\LogServices;
use Yajra\DataTables\Facades\DataTables;

class ItemTrackReportController extends Controller
{
    //
     #Bind LogServices
     protected $logServices;

     #Bind Order Model
     protected $order;

     #Bind order detail
     protected $orderDetail;

     #Bind order history
     protected $orderHistory;

     #Name of Controller
     protected $controller = "ItemTrackReportController";
 
     public function __construct(LogServices $logServices,Order $order,OrderDetail $orderDetail,OrderHistory $orderHistory)
     {
         $this->logServices  = $logServices;
         $this->order        = $order;
         $this->orderDetail  = $orderDetail;
         $this->orderHistory = $orderHistory;
     }

    /**
     * @method helps to show all orders (GET)
     * @param request
     * @return DataTable
     */
    public function ItemTrackReport(Request $request)
    {
        try{
            $searchValue = $request->input('search.value');    
            $allOrders =  $this->order->whereHas('getCustomer')->with('getCustomer','getPayments','orderDetail','salesman')
                                               ->withSum('getPayments as t_paid_amount' ,'paid_amount')->orderBy('created_at','DESC');

        
            if(isset($request->toDate) && isset($request->fromDate))
            {
                $allOrders = $allOrders->whereDate('created_at','>=',$request->fromDate)
                                           ->whereDate('created_at','<=',$request->toDate);
            }
            if($request->ajax())
            {
               $orders =  DataTables::of($allOrders)
                                    ->editColumn('order_no',function($row){
                                        return " #" . $row->order_no;
                                    })
                                    ->addColumn('customer_id',function($row){
                                        return isset($row->getCustomer) ? $row->getCustomer->customer_id : 'NA';
                                    })
                                    ->addColumn('customer_name',function($row){
                                        return isset($row->getCustomer) ? $row->getCustomer->name : 'NA';
                                    })
                                    ->addColumn('contact',function($row){
                                        return isset($row->getCustomer) ? $row->getCustomer->contact : 'NA';
                                    })
                                    ->editColumn('advance_payment',function($row){
                                        return isset($row->advance_payment) ? $row->advance_payment : '---';
                                    }) 
                                    ->addColumn('t_paid_amount',function($row){
                                        return isset($row->t_paid_amount) ? $row->t_paid_amount : '---';
                                    }) 
                                    ->addColumn('due_amount',function($row){
                                        return isset($row->t_paid_amount) && isset($row->total_payment)? ($row->total_payment - $row->t_paid_amount) ?? 0 : $row->total_payment ?? 0;
                                    }) 
                                    ->editColumn('status',function($row){
                                        return $row->status == 0 ? '<p class="panding_status">Pending</p>' : '<p class="paid_status">Delivered</p>';
                                    }) 
                                    ->addColumn('total_garments',function($row){
                                        return isset($row->orderDetail) ? sizeof($row->orderDetail) : '--';
                                    }) 
                                    ->addColumn('order_added_by',function($row){
                                        return isset($row->salesman) ? $row->salesman->name : '--';
                                    }) 
                                    ->addColumn('order_added_from',function($row){
                                        return $row->order_add_from == 1 ? 'Salesman' : 'Measurement';
                                    }) 
                                    ->addColumn('action',function($row)
                                    {
                                        return '<div class="table_view_icon">
                                                            <a class="view_icon_table" title="View"
                                                                href="'. route('item-track-report-order-details',$row->slug) .'">
                                                                <img src="'. url('/assets/images/view-icon.svg') .'"
                                                                    alt="view-icon">
                                                            </a>
                                                        </div>';
                                    })
                                    ->filterColumn('customer_name', function($query, $keyword) {
                                        $query->whereHas('customer', function($query) use ($keyword) {
                                            $query->whereRaw("name like ?", ["%{$keyword}%"]);
                                        });
                                    })
                                    ->filterColumn('order_added_from', function($query, $keyword) {
                                        switch(strtolower($keyword))
                                        {
                                            case "salesman" :
                                                $query->where("order_add_from",1);
                                                break;

                                            case "measurement" :
                                                $query->where("order_add_from",2);
                                                break;
                                        }
                                    })
                                    ->filterColumn('status', function($query, $keyword) {
                                        switch(strtolower($keyword))
                                        {
                                            case "pending" :
                                                $query->where("status",0);
                                                break;

                                            case "delivered" :
                                                $query->where("status",1);
                                                break;
                                        }
                                    })
                                 ->rawColumns(['customer_id','customer_name','contact','t_paid_amount','order_no','advance_payment','due_amount','status','order_added_by','order_added_from','action'])
                                  ->make(true);
               return $orders;
            }           
            return view('Admin.Reports.itemTrack.item-track-report');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' ItemTrackReport() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
     /**
     * @method helps to show all items if a orders (GET)
     * @param request
     * @return DataTable
     */
    public function ItemTrackReportOrderDetails($orderSlug,Request $request)
    {
        try{
            $searchValue = $request->input('search.value');
            // dd($searchValue);
            $order = $this->order->firstWhere('slug',$orderSlug);
            if(!$order)
            {
                $notification = [
                    'alert-type' => "error",
                    'message'    => "Order not found!!"
                ];
                return redirect()->back()->with($notification);
            }
            $allItems = $this->orderDetail->with('getGarments','getInventory','getOrderDetailStatus')->where('order_id',$order->id);
            if($request->ajax())
            {
                $itemsInfo = DataTables::of($allItems)
                                ->editColumn('garment_name',function($row){
                                    return isset($row->getGarments) ? $row->getGarments->name : '---';
                                })
                                ->editColumn('fabric_id',function($row){
                                    return isset($row->getInventory) ? $row->getInventory->article_no : '---';
                                })
                                ->addColumn('item_status',function($row){
                                    $arrayOfStatus = [
                                        '1'     => 'Advance Bill Completed',
                                        '2'     => 'Inventory',
                                        '3'     => 'Fabric Collector',
                                        '4'     => 'Pattern Cutter',
                                        '5'     => 'Trims',
                                        '6'     => 'Factory Head',
                                        '7'     => 'Quality Check',
                                        '8'     => 'Inhouse',
                                        '9'     => 'Trial',
                                        '10'    => 'Alteration',
                                        '11'    => 'Delivery',
                                        '12'    => 'Billing Pending',
                                        '13'    => 'Billing Completed',
                                        '15'    => 'Order Initiated Salesman Created the Order',
                                        '0'     => 'Delivered'
                                    ];
                                    return isset($row->getOrderDetailStatus) && isset($arrayOfStatus[$row->getOrderDetailStatus->item_current_status]) ? '<p class="delivery">'.$arrayOfStatus[$row->getOrderDetailStatus->item_current_status] .'</p>': '---';
                                })
                                ->addColumn('order_date',function($row){
                                    return  date('d-m-Y',strtotime($row->created_at));
                                })
                                ->editColumn('delivery_date',function($row){
                                    return $row->delivery_date ?? '---';
                                })
                                ->addColumn('action',function($row){
                                    return       '<div class="table_view_icon">
                                                            <a class="view_icon_table" title="View"
                                                                href="'. route('item-track-report-history',$row->slug) .'">
                                                                <img src="'. url('/assets/images/view-icon.svg') .'"
                                                                    alt="view-icon">
                                                            </a>
                                                    </div>';
                                })
                                ->filterColumn('item_status', function($query, $keyword) {
                                    switch(strtolower($keyword))
                                    {
                                        case "delivered"         : $this->searchStatus($query,0) ;break;
                                        case "advance"           : $this->searchStatus($query,1) ;break;
                                        case "inventory"         : $this->searchStatus($query,2) ;break;
                                        case "fabric collector"  : $this->searchStatus($query,3) ;break;
                                        case "pattern cutter"    : $this->searchStatus($query,4) ;break;
                                        case "trims"             : $this->searchStatus($query,5) ;break;
                                        case "factory head"      : $this->searchStatus($query,6) ;break;
                                        case "quality check"     : $this->searchStatus($query,7) ;break;
                                        case "inhouse"           : $this->searchStatus($query,8) ;break;
                                        case "trial"             : $this->searchStatus($query,9) ;break;
                                        case "alteration"        : $this->searchStatus($query,10) ;break;
                                        case "delivery"          : $this->searchStatus($query,11) ;break;
                                        case "billing pending"   : $this->searchStatus($query,12) ;break;
                                        case "billing completed" : $this->searchStatus($query,13) ;break;
                                        case "order"             : $this->searchStatus($query,15) ;break;
                                    }
                                })
                                ->rawColumns(['garment_name','fabric_id','order_date','fabric_id','garment_name','delivery_date','action','item_status'])
                               ->make(true);
                return $itemsInfo;
            }
            return view('Admin.Reports.itemTrack.item-track-report-order-details')->with(['order' => $order]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' ItemTrackReportOrderDetails() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

    public function searchStatus($query,$statusCode)
    {
        $query->whereHas('getOrderDetailStatus', function($query) use ($statusCode){
            $query->where("item_current_status",$statusCode);
        });
    }
    /**
     * @method helps to show item history (GET)
     * @param request
     * @return DataTable
     */
    public function ItemTrackReportHistory(Request $request,$itemSlug)
    {
        try{
            $backUrlReferer  = $request->header('referer');
            $itemDetail = $this->orderDetail->with(['itemHistory' => function($query){
                $query->orderBy('created_at','DESC');
            },'getGarments','getOrderDetailStatus','getInventory'])->firstWhere('slug',$itemSlug);
            $arrayOfStatus = [
                                        '1'     => 'Advance Bill Completed',
                                        '2'     => 'Inventory',
                                        '3'     => 'Fabric Collector',
                                        '4'     => 'Pattern Cutter',
                                        '5'     => 'Trims',
                                        '6'     => 'Factory Head',
                                        '7'     => 'Quality Check',
                                        '8'     => 'Inhouse',
                                        '9'     => 'Trial',
                                        '10'    => 'Alteration',
                                        '11'    => 'Delivery',
                                        '12'    => 'Billing Pending',
                                        '13'    => 'Billing Completed',
                                        '15'    => 'Order Initiated Salesman Created the Order',
                                        '0'     => 'Delivered'
            ];
            $currentStatus = isset($itemDetail->getOrderDetailStatus) && isset($arrayOfStatus[$itemDetail->getOrderDetailStatus->item_current_status]) ? $arrayOfStatus[$itemDetail->getOrderDetailStatus->item_current_status] : '---';
            if(!$itemDetail)
            {
                $notification = [
                    'alert-type' => "error",
                    'message'    => "Item not found!!"
                ];
                return redirect()->back()->with($notification);
            }
            return view('Admin.Reports.itemTrack.item-track-report-history')->with(['item' => $itemDetail,'backUrlReferer' => $backUrlReferer ?? "#",'currentStatus' => $currentStatus]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' ItemTrackReportHistory() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
}
