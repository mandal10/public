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

class PatternCutterController extends Controller
{
   use StatusTrait;
    
    #Bind the log services
    protected $logServices;
    
    #Bind the Model Order
    protected $order;
    
    #Bind the Model OrderDetail
    protected $orderDetail;
    
    #Bind the ApiMaskedServices 
    protected $apiMaskedServices;
    
    #Bind model OrderItemStatus 
    protected $orderItemStatus;

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices, Order $order, OrderDetail $orderDetail,OrderItemStatus $orderItemStatus, ApiMaskedServices $apiMaskedServices)
    {
        $this->order                = $order;
        $this->logServices          = $logServices;
        $this->orderDetail          = $orderDetail;
        $this->orderItemStatus      = $orderItemStatus;
        $this->apiMaskedServices    = $apiMaskedServices;
    }
    
    /**
     * @method  Get order list from fabric collector 
     * @param page no and per page with search(optional)  list_type(1 for current order and 2 for history order)
     * @return response
     */
    public function index(Request $request)
    {
        try{
            if($request->list_type == 1){
                $orderlQuery = $this->orderItemStatus->select('order_item_statuses.id','order_item_statuses.created_at','order_item_statuses.customer_id','order_item_statuses.item_id','order_item_statuses.order_id','order_item_statuses.pattern_cutter_status','order_item_statuses.trims_status')->whereIn('pattern_cutter_status',[1,2,3])->latest();
            }else{
                $orderlQuery = $this->orderItemStatus->select('order_item_statuses.id','order_item_statuses.created_at','order_item_statuses.customer_id','order_item_statuses.item_id','order_item_statuses.order_id','order_item_statuses.pattern_cutter_status','order_item_statuses.trims_status')->where('pattern_cutter_status',4)->latest();
            }
            
            $search = $request->search ??'';
            if($search){
                $orderlQuery->join('customers','customers.id','=','order_item_statuses.customer_id')->where(function($orderlQuery) use($search){
                        $orderlQuery->where('customers.contact','like',"%{$search}%")
                                    ->orWhere('customers.customer_id','like',"%{$search}%");
                });
            }
            $orderlItemsDetails = $orderlQuery->paginate($request->per_page,['*'],'page',$request->page_no);
            $orderItemDetail = [];
            foreach($orderlItemsDetails as $orderlItemsDetail)
            {
                $orderItemDetail[] = [
                                        'id'                 => $orderlItemsDetail->id ??'',
                                        'order_id'           => $orderlItemsDetail->order_id ??'',
                                        'item_id'            => $orderlItemsDetail->item_id ??'',
                                        'images'             => ($orderlItemsDetail->item->inventory_id) ? json_decode($orderlItemsDetail->item->getInventory->images) : json_decode($orderlItemsDetail->item->fabric_image) ??'',
                                        'item_name'          => ($orderlItemsDetail->item->inventory_id) ? $orderlItemsDetail->item->getGarments->name.' | '. $orderlItemsDetail->item->getInventory->article_no : $orderlItemsDetail->item->getGarments->name ??'',
                                        'customer_no'        => $orderlItemsDetail->customer->customer_id ??'',
                                        'embroidery'         => ($orderlItemsDetail->item->embroidery_amount == 0) ? "No" : "Yes" ??'',
                                        'mfid'               => ($orderlItemsDetail->item->inventory_id) ? $orderlItemsDetail->item->getInventory->mfid : '-' ??'',
                                        'delivery_date'      => $orderlItemsDetail->item->delivery_date ??'',
                                        'order_by'           => ($orderlItemsDetail->item->getOrder->order_add_from == 1)  ? $orderlItemsDetail->item->getUserDetails->name." | Salesman" : $orderlItemsDetail->item->getUserDetails->name." | Measurment" ??'',
                                        'received_status'    => ($orderlItemsDetail->pattern_cutter_status == 2) ?" Received ": "" ??'',
                                    ];
            }
         
            return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Item List Fetched Successfully !!', 
                                        'data'          => $orderItemDetail,
                                    ],$this->success_code);

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Pattern Cutter order item list".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    
}
