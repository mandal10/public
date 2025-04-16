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
}
