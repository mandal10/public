<?php

namespace App\Http\Controllers\Web\ReportsControllers;

use App\Http\Controllers\Controller;
use App\Models\Garments;
use App\Models\OrderDetail;
use App\Models\OrderItemStatus;
use Illuminate\Http\Request;
use App\Services\LogServices;
use App\Trait\StatusTrait;
use Yajra\DataTables\Facades\DataTables;

class GarmentReportController extends Controller
{
    use StatusTrait;

    # Bind LogServices
    protected $logServices;

    #Bind GarmentModel 
    protected $garment;

    #Bind OrderDetail Model
    protected $orderDetail;

    #Bind Order Item Status
    protected $orderItemStatus;

    #Bind Controller name
    protected $controller = "GarmentReportController";

    public function __construct(LogServices $logServices,Garments $garment,OrderDetail $orderDetail,OrderItemStatus $orderItemStatus)
    {
        $this->logServices      = $logServices;
        $this->garment          = $garment;
        $this->orderDetail      = $orderDetail;
        $this->orderItemStatus  = $orderItemStatus;
    }

    /**
     * @method helps to get reports of garments (GET)
     * @param request
     * @return datatable
     */
    public function ReportGarment(Request $request)
    {
        try{
            $garments = $this->garment->with('itemDetail:created_at,status,garment_type,slug,order_id,id,total_amount');
            if($request->ajax())
            {
                $itemData = DataTables::of($garments)
                ->addColumn('total_garment',function($row){
                    return isset($row->itemDetail) ? $row->itemDetail->count() : 0;
                })
                ->addColumn('inhouse',function($row){
                    if($row->itemDetail)
                    {
                        $itemStatusData = $this->itemStatusData($row->itemDetail);
                        $inhouseCount  = isset($itemStatusData) ? $itemStatusData->where('item_current_status',8)->count() : 0;
                    }
                    return $inhouseCount ?? 0;
                })
                ->addColumn('delivered',function($row){
                    if($row->itemDetail)
                    {
                        $itemStatusData = $this->itemStatusData($row->itemDetail);
                        $deliveredCount  = isset($itemStatusData) ? $itemStatusData->where('item_current_status',0)->count() : 0;
                    }
                    return $deliveredCount ?? 0;
                })
                ->addColumn('amount',function($row){
                    return isset($row->itemDetail) ? " ₹".number_format($row->itemDetail->sum('total_amount')) : 0;
                })
                ->rawColumns(['total_garment','inhouse','delivered','amount'])
                ->make('true');
                return $itemData;
            }
            return view('Admin.Reports.garment.report-garment');
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in ReportGarment()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }
    }

    /**
     * @method helps to get related order item status data
     */
    public function itemStatusData($data)
    {
        $idsArray = $data->pluck('id')->toArray();
        $itemStatusData = isset($idsArray) ? $this->orderItemStatus->whereIn('item_id',$idsArray)->get() : [];
        return $itemStatusData;
    }

    /**
     * @method helps to get garment in  process report
     * @param request
     * @return datatable
     */
    public function garmentInProcess(Request $request)
    {
        try{
           $allItems =  $this->orderItemStatus->with('ordersdetail.getCustomer','item','ordersdetail','item.getGarments')->whereBetween('item_current_status',[1,7]);
           if(isset($request->fromDate) && isset($request->toDate))
           {
                $allItems = $allItems->whereHas('item',function($query) use($request){
                                                    $query->whereDate('delivery_date','>=',$request->fromDate)
                                                        ->whereDate('delivery_date','<=',$request->toDate);
                                                });
           }
        //    dd($allItems->first());
           if($request->ajax())
           {
               $allItemsAre =  DataTables::of($allItems)
                                ->addColumn('delivery_date',function($row){
                                    return isset($row->item) ? date('d-m-Y',strtotime($row->item->delivery_date)) : '---';
                                })
                                ->addColumn('customerId',function($row){
                                    return isset($row->ordersdetail->getCustomer) ? $row->ordersdetail->getCustomer->customer_id : '---';
                                })
                                ->addColumn('order_no',function($row){
                                    return isset($row->ordersdetail) ? $row->ordersdetail->order_no : '---';
                                })
                                ->addColumn('customer_name',function($row){
                                    return isset($row->ordersdetail->getCustomer) ? $row->ordersdetail->getCustomer->name : '---';
                                })
                                ->addColumn('garment_name',function($row){
                                    return isset($row->item->getGarments) ? $row->item->getGarments->name : '---';
                                })
                                ->editColumn('current_status',function($row){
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
                                        '15'    => 'Order Initiated',
                                        '0'     => 'Delivered'
                                    ];
                                    return isset($row->item_current_status) && isset($arrayOfStatus[$row->item_current_status]) ? '<p class="delivery">'.$arrayOfStatus[$row->item_current_status].'</p>'  : '---';
                                })
                                ->filterColumn('current_status', function($query, $keyword) {
                                    switch(strtolower($keyword))
                                    {
                                        case "delivered"         : $this->searchStatus($query,0) ;break;
                                        case "advance"           : $this->searchStatus($query,1) ;break;
                                        case "inventory"         : $this->searchStatus($query,2) ;break;
                                        case "fabric"            : $this->searchStatus($query,3) ;break;
                                        case "pattern"           : $this->searchStatus($query,4) ;break;
                                        case "trims"             : $this->searchStatus($query,5) ;break;
                                        case "factory"           : $this->searchStatus($query,6) ;break;
                                        case "quality"           : $this->searchStatus($query,7) ;break;
                                        case "inhouse"           : $this->searchStatus($query,8) ;break;
                                        case "trial"             : $this->searchStatus($query,9) ;break;
                                        case "alteration"        : $this->searchStatus($query,10) ;break;
                                        case "delivery"          : $this->searchStatus($query,11) ;break;
                                        case "billing pending"   : $this->searchStatus($query,12) ;break;
                                        case "billing completed" : $this->searchStatus($query,13) ;break;
                                        case "order"             : $this->searchStatus($query,15) ;break;
                                    }
                                })
                                ->rawColumns(['delivery_date','customerId','order_no','customer_name','garment_name','current_status'])
                                ->make(true);
               return $allItemsAre;
           }
          return view('Admin.Reports.garment.garment-in-process');
        }
        catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller . ' in garmentInProcess()','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
         return redirect()->back()->with($notification);
        }

    }
    public function searchStatus($query,$statusCode)
    {
            $query->where("item_current_status",$statusCode);
    }
}
