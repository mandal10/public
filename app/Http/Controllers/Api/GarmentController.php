<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use App\Models\Garments;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderItemStatus;
use App\Models\GarmentPreparationTime;

class GarmentController extends Controller
{
    use StatusTrait;
    
    #Bind the log services
    protected $logServices;

    #Bind the Model SlugServices
    protected $slugServices;
    
    #Bind the Model OrderItemStatus
    protected $orderItemStatus;
    
    #Bind the Model order
    protected $order;
    
    #Bind the Model OrderDetail
    protected $orderDetail;

    #Bind the Model Garments
    protected $garments;

    #Bind the Model GarmentPreparationTime
    protected $garmentPreparationTime;
    
    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices, SlugServices $slugServices, Garments $garments,GarmentPreparationTime $garmentPreparationTime,OrderItemStatus $orderItemStatus,Order $order,OrderDetail $orderDetail)
    {
        $this->order                     = $order;
        $this->garments                  = $garments;
        $this->orderDetail               = $orderDetail;
        $this->slugServices              = $slugServices;
        $this->logServices               = $logServices;
        $this->orderItemStatus           = $orderItemStatus;
        $this->garmentPreparationTime    = $garmentPreparationTime;
    }
    
    /**
     * @method Get Garment List
     * @param
     * @return Garment list
     */
    public function index()
    {
        try{
            $garmentDetails = $this->garments->select('id','name','image','tailor_stiching_price','customer_stiching_price')->where('status',1)->get();
            
            $garmentDataDetail = [];
            foreach($garmentDetails as $garmentDetail)
            {
              $garmentDataDetail[] = [
                                        'id'                         => $garmentDetail->id ??'',
                                        'name'                       => $garmentDetail->name ??'',
                                        'tailor_stiching_price'      => $garmentDetail->tailor_stiching_price ??'',
                                        'customer_stiching_price'    => $garmentDetail->customer_stiching_price ??'',
                                        'image'                      => $garmentDetail->image ??'',
                                     ];
            }
            return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Garment List Fetched Successfully !!', 
                                        'data'          => $garmentDataDetail,
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Garment List Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get Garment with Preparation Time 
     * @param
     * @return List
     */
    public function getGarmentWithPreparationTime(Request $request)
    {
        try{
            $garmentDetails = $this->garments->join('garment_preparation_times','garment_preparation_times.garment_id','=','garments.id')
                                   ->select('garments.id','garments.name','garments.image','garments.tailor_stiching_price','garments.customer_stiching_price','garment_preparation_times.till_booked_date')
                                   ->where('garments.status',1)->latest('garments.created_at');

            if($request->search){
                $searchKey = $request->search;
                $garmentDetails->where(function($garmentDetails)  use($searchKey){
                    $garmentDetails->where('garments.name','like','%' . $searchKey . '%');
              });
            }  
            $garmentDetails = $garmentDetails->paginate($request->per_page,['*'],'page',$request->page_no);

            if(count($garmentDetails)){
                $data = [];
                foreach($garmentDetails as $garmentDetail){
                    $orderDetails = $this->orderDetail->join('order_item_statuses','order_item_statuses.item_id','=','order_details.id')
                                                      ->where('order_details.garment_type',$garmentDetail->id)
                                                      ->where('order_item_statuses.factory_head_status','<',6)
                                                      ->whereDate('order_item_statuses.created_at', '<', $garmentDetail->till_booked_date)
                                                      ->get();
                    $data[] = [
                               'id'                      => $garmentDetail->id ??'',
                               'name'                    => $garmentDetail->name ??'',
                               'image'                   => $garmentDetail->image ??'',
                               'tailor_stiching_price'   => $garmentDetail->tailor_stiching_price ??'',
                               'customer_stiching_price' => $garmentDetail->customer_stiching_price ??'',
                               'till_booked_date'        => $garmentDetail->till_booked_date ??'',
                               'pending_order'           => count($orderDetails) ??'',
                              ];
                }
                return response()->json([
                                            'status_code'   => $this->success_code,
                                            'status'        => $this->success,
                                            'message'       => 'Garment List with Preparation Time.', 
                                            'data'          => $data,
                                        ],$this->success_code);
            }else{
                return response()->json([
                                            'status_code'   => $this->error_code,
                                            'status'        => $this->error,
                                            'message'       => 'No Data Found.', 
                                            'data'          => $garmentDataDetail,
                                        ],$this->error_code);
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Garment with Preparation Time List Function".$e->getMessage().'-'.$e->getLine()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
}
