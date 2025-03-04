<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderItemStatus;
use App\Services\ApiMaskedServices;
use Carbon\Carbon;

class TrailController extends Controller
{
    use StatusTrait;
    
    #Bind log services
    protected $logServices;
    
    #Bind Model Order
    protected $order;
    
    #Bind Model OrderDetail
    protected $orderDetail;
    
    #Bind the ApiMaskedServices 
    protected $apiMaskedServices;
    
    #Bind Model OrderItemStatus 
    protected $orderItemStatus;
    
    #Bind Model SlugServices 
    protected $slugServices;

    /**
     * @method defining default constructor for controller
     * @param
     * @return
     */
    public function __construct(LogServices $logServices, Order $order, OrderDetail $orderDetail,OrderItemStatus $orderItemStatus, ApiMaskedServices $apiMaskedServices,SlugServices $slugServices)
    {
        $this->order                = $order;
        $this->logServices          = $logServices;
        $this->orderDetail          = $orderDetail;
        $this->slugServices         = $slugServices;
        $this->orderItemStatus      = $orderItemStatus;
        $this->apiMaskedServices    = $apiMaskedServices;
    }
    
    /**
     * @method
     * @param
     * @return
     */
    public function index(Request $request)
    {
        try{
           //$this->orderItemStatus->where()->
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get order item from inhouse in trail -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get Order requested for trail
     * @param search
     * @return reqponse
     */
    public function itemTrialRequest(Request $request)
    {
        try{
            $getOrderQuery = $this->orderItemStatus->select('order_item_statuses.id','order_item_statuses.created_at','order_item_statuses.customer_id','order_item_statuses.item_id')->where('inhouse_status',4)->latest();
            $search = $request->search;
            if($search){
                $getOrderQuery->join('customers','customers.id','=','order_item_statuses.customer_id')->where(function($getOrderQuery) use($search){
                    $getOrderQuery->where('customers.name','like',"%{$search}%")
                                  ->orWhere('customers.customer_id','like',"%{$search}%")
                                  ->orWhere('customers.contact','like',"%{$search}%");
                });
            }  
            $orderDetails = $getOrderQuery->paginate($request->per_page,['*'],'page',$request->page_no);
            $orderItemDetail = [];
            foreach($orderDetails as $orderlItemsDetail)
            {
                $orderItemDetail[] = [
                                        'id'                 => $orderlItemsDetail->id ??'',
                                        'order_id'           => $orderlItemsDetail->order_id ??'',
                                        'item_name'          => ($orderlItemsDetail->item->inventory_id) ? $orderlItemsDetail->item->getGarments->name.' | '. $orderlItemsDetail->item->getInventory->article_no : $orderlItemsDetail->item->getGarments->name ??'',
                                        'customer_no'        => $orderlItemsDetail->customer->customer_id ??'',
                                        'mfid'               => ($orderlItemsDetail->item->inventory_id) ? $orderlItemsDetail->item->getInventory->mfid : '-' ??'',
                                        'garment_photo'      => json_decode($orderlItemsDetail->item->garment_photo) ?? "",
                                        'garment_video'      => json_decode($orderlItemsDetail->item->garment_video) ?? "",
                                        'garment_audio'      => json_decode($orderlItemsDetail->item->garment_audio) ?? "",
                                    ];
            }
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Trail Request List.', 
                                        'data'               => $orderItemDetail,
                                        'total_punch'        => $orderDetails->total(),
                                        'total_received'     => $this->orderItemStatus->where('trail_status',3)->count(),
                                    ],$this->success_code);


        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get order item from inhouse quested for trail -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
}
