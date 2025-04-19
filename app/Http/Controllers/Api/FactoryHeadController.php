<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use App\Models\Order;
use App\Models\Tailor;
use App\Models\OrderDetail;
use App\Models\OrderItemStatus;
use App\Services\ApiMaskedServices;
use Carbon\Carbon;
use App\Http\Requests\Api\AssignTailorRequest;
use App\Models\Incentive;
use App\Models\User;
use App\Models\Measurment;
use App\Models\MeasurmentDetail;
use DB;
use App\Models\AlterationHistory;
use App\Http\Requests\Api\AddAdvanceAltermanPayment;
use App\Services\Notification_history;

class FactoryHeadController extends Controller
{
    use StatusTrait;
    
    #Bind the log services
    protected $logServices;
    
    #Bind the Model Order
    protected $order;
    
    #Bind the Model User
    protected $user;

    #Bind the Model Tailor
    protected $tailor;
    
    #Bind the Model OrderDetail
    protected $orderDetail;
    
    #Bind Model Incentive
    protected $incentive;
    
    #Bind the ApiMaskedServices 
    protected $apiMaskedServices;
    
    #Bind model OrderItemStatus 
    protected $orderItemStatus;
    
    #Bind model SlugServices 
    protected $slugServices;
    
    #Bind Model measurment
    protected $measurment;
    
    #Bind Model MeasurmentDetail
    protected $measurmentDetail;
    
    #Bind Model AterationHistory 
    protected $alterationHistory;

    #Bind notification and history services
    protected $notificationHistoryServices;

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices, Order $order,Tailor $tailor, OrderDetail $orderDetail,OrderItemStatus $orderItemStatus, ApiMaskedServices $apiMaskedServices,Incentive $incentive,SlugServices $slugServices,Measurment $measurment,MeasurmentDetail $measurmentDetail,AlterationHistory $alterationHistory,User $user,Notification_history $notificationHistoryServices)
    {
        $this->user                        = $user;
        $this->order                       = $order;
        $this->tailor                      = $tailor;
        $this->logServices                 = $logServices;
        $this->incentive                   = $incentive;
        $this->orderDetail                 = $orderDetail;
        $this->measurment                  = $measurment;
        $this->slugServices                = $slugServices;
        $this->orderItemStatus             = $orderItemStatus;
        $this->measurmentDetail            = $measurmentDetail;
        $this->apiMaskedServices           = $apiMaskedServices;
        $this->alterationHistory           = $alterationHistory;
        $this->notificationHistoryServices = $notificationHistoryServices;
    }
    
    /**
     * @method Get All Order Created From Inventory and Measurment after billing and measurment
     * @param Page no and per page with search(optional) , list_type(1 for current order and 2 for history order)
     * @return response
     */
    public function index(Request $request)
    {
        try{
            // $getOrderQuery = $this->orderDetail->select('orders.id','orders.order_no','orders.measurment_status','orders.order_add_from','orders.advance_payment_status','order_details.order_id','order_details.garment_type','orders.customer_id','order_details.inventory_id','order_details.created_at','order_details.artical_no','order_details.mfid','order_details.id as order_item_id','order_details.embroidery_amount','order_details.delivery_date','order_details.added_by','order_details.status','order_item_statuses.item_id','order_item_statuses.item_current_status')
            //                                             ->join('orders','orders.id','=','order_details.order_id')
            //                                             ->join('order_item_statuses','order_item_statuses.item_id','=','order_details.id')
            //                                             ->with(['getOrder','getGarments','getUserDetails'])->where(['orders.measurment_status'=>1,'orders.advance_payment_status'=>1])
            //                                             ->latest();
            $getOrderQuery = $this->orderItemStatus->select('order_item_statuses.id','order_item_statuses.created_at','order_item_statuses.customer_id','order_item_statuses.item_id','order_item_statuses.order_id','order_item_statuses.factory_head_status','order_item_statuses.quality_status','order_item_statuses.item_current_status','order_details.created_at as order_detail_created_at')->join('order_details','order_details.id','=','order_item_statuses.item_id')->where('order_item_statuses.factory_head_status',1)->latest();

            $search = $request->search;
            if($search){
                $getOrderQuery->join('customers','customers.id','=','order_item_statuses.customer_id')->where(function($getOrderQuery) use($search){
                    $getOrderQuery->where('customers.name','like',"%{$search}%")
                                  ->orWhere('customers.customer_id','like',"%{$search}%")
                                  ->orWhere('customers.contact','like',"%{$search}%");
                });
            }  

            $startDate = $request->from;
            $endDate = $request->to;
            if(!empty($startDate) && !empty($endDate)){
                $getOrderQuery->where(function($getOrderQuery) use ($startDate,$endDate){
                    $getOrderQuery->whereDate('order_details.delivery_date', '>=', $startDate)
                                        ->whereDate('order_details.delivery_date', '<=', $endDate);
                });
            }

            $orderDetails = $getOrderQuery->paginate($request->per_page,['*'],'page',$request->page_no);
            $orderItemDetail = [];
            foreach($orderDetails as $orderlItemsDetail)
            {
                $orderItemDetail[] = [
                                        'id'                 => $orderlItemsDetail->id ??'',
                                        'order_id'           => $orderlItemsDetail->order_id ??'',
                                        'order_no'           => $orderlItemsDetail->item->getOrder->order_no ??'',
                                        //'images'           => ($orderlItemsDetail->inventory_id) ? json_decode($orderlItemsDetail->getInventory->images) : json_decode($orderlItemsDetail->fabric_image) ??'',
                                        'item_name'          =>  $orderlItemsDetail->item->getGarments->name ??'',
                                        'customer_no'        => $orderlItemsDetail->customer->customer_id ??'',
                                        'embroidery'         => ($orderlItemsDetail->item->embroidery_amount == 0) ? "No" : "Yes" ??'',
                                        'mfid'               => ($orderlItemsDetail->item->inventory_id) ? $orderlItemsDetail->item->getInventory->mfid : '-' ??'',
                                        'delivery_date'      => $orderlItemsDetail->item->delivery_date ??'',
                                        'order_by'           => ($orderlItemsDetail->item->getOrder->order_add_from == 1)  ? $orderlItemsDetail->item->getUserDetails->name." | Salesman" : $orderlItemsDetail->item->getUserDetails->name." | Measurment" ??'',
                                        'salesman_contact'   => $orderlItemsDetail->item->getUserDetails->contact ??'',
                                        'current_status'     => $this->apiMaskedServices->getOrderStaus($orderlItemsDetail->item_current_status) ??'',
                                        'article_id'         => ($orderlItemsDetail->item->inventory_id) ? $orderlItemsDetail->item->getInventory->article_no : '-' ??'',
                                        'booking_date'       => $orderlItemsDetail->created_at ??'',
                                        'item_no'            => $orderlItemsDetail->item->item_no ??'',
                                    ];
            }
            return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Order List Fetched Successfully.', 
                                        'data'          => $orderItemDetail,
                                    ],$this->success_code);

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get All Order Created From Inventory and Measurment after billing and measurment -".$e->getMessage().''.$e->getLine()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method  Get order list from  Trims 
     * @param page no and per page with search(optional)  list_type(1 for current order and 2 for history order)
     * @return response
     */
    public function getOrderFromTrim(Request $request)
    {
        try{
            
            if($request->list_type == 1){
                $orderlQuery = $this->orderItemStatus->select('order_item_statuses.id','order_item_statuses.created_at','order_item_statuses.customer_id','order_item_statuses.item_id','order_item_statuses.order_id','order_item_statuses.factory_head_status','order_item_statuses.quality_status','order_item_statuses.item_current_status','order_details.created_at as order_detail_created_at')->join('order_details','order_details.id','=','order_item_statuses.item_id')->whereIn('order_item_statuses.factory_head_status',[2,3])->latest();
            }else{
                $orderlQuery = $this->orderItemStatus->select('order_item_statuses.id','order_item_statuses.created_at','order_item_statuses.customer_id','order_item_statuses.item_id','order_item_statuses.order_id','order_item_statuses.factory_head_status','order_item_statuses.quality_status','order_item_statuses.item_current_status','order_details.created_at as order_detail_created_at')->join('order_details','order_details.id','=','order_item_statuses.item_id')->where('order_item_statuses.factory_head_status',4)->latest();
            }
            
            $search = $request->search ??'';
            if($search){
                $orderlQuery->join('customers','customers.id','=','order_item_statuses.customer_id')->where(function($orderlQuery) use($search){
                        $orderlQuery->where('customers.contact','like',"%{$search}%")
                                    ->orWhere('customers.customer_id','like',"%{$search}%")
                                    ->orWhere('customers.name','like',"%{$search}%");
                });
            }

            $startDate = $request->from;
            $endDate = $request->to;
            if(!empty($startDate) && !empty($endDate)){
                $orderlQuery->where(function($orderlQuery) use ($startDate,$endDate){
                    $orderlQuery->whereDate('order_details.created_at', '>=', $startDate)
                                        ->whereDate('order_details.created_at', '<=', $endDate);
                });
            }

            $orderlItemsDetails = $orderlQuery->paginate($request->per_page,['*'],'page',$request->page_no);
            $orderItemDetail = [];
            foreach($orderlItemsDetails as $orderlItemsDetail)
            {
                $orderItemDetail[] = [
                                        'id'                 => $orderlItemsDetail->id ??'',
                                        'order_id'           => $orderlItemsDetail->order_id ??'',
                                        'order_no'           => $orderlItemsDetail->item->getOrder->order_no ??'',
                                        'item_id'            => $orderlItemsDetail->item_id ??'',
                                        'images'             => ($orderlItemsDetail->item->inventory_id) ? json_decode($orderlItemsDetail->item->getInventory->images) : json_decode($orderlItemsDetail->item->fabric_image) ??'',
                                        'item_name'          => $orderlItemsDetail->item->getGarments->name ??'',
                                        'customer_no'        => $orderlItemsDetail->customer->customer_id ??'',
                                        'embroidery'         => ($orderlItemsDetail->item->embroidery_amount == 0) ? "No" : "Yes" ??'',
                                        'mfid'               => ($orderlItemsDetail->item->inventory_id) ? $orderlItemsDetail->item->getInventory->mfid : '-' ??'',
                                        'delivery_date'      => $orderlItemsDetail->item->delivery_date ??'',
                                        'order_by'           => ($orderlItemsDetail->item->getOrder->order_add_from == 1)  ? $orderlItemsDetail->item->getUserDetails->name." | Salesman" : $orderlItemsDetail->item->getUserDetails->name." | Measurment" ??'',
                                        'salesman_contact'   => $orderlItemsDetail->item->getUserDetails->contact ??'',
                                        'received_status'    => ($orderlItemsDetail->factory_head_status == 3) ? " Received ": "" ??'',
                                        'current_status'     =>  $this->apiMaskedServices->getOrderStaus($orderlItemsDetail->item_current_status) ?? 'Factory Head',
                                        'pattern_cutter'     =>  $orderlItemsDetail->item->getUserpatternCutterDetail->name ?? '-',
                                        'garment_images'     => json_decode($orderlItemsDetail->item->garment_photo) ??'',
                                        'article_id'         => ($orderlItemsDetail->item->inventory_id) ? $orderlItemsDetail->item->getInventory->article_no : '-' ??'',
                                        'booking_date'       => $orderlItemsDetail->created_at ??'',
                                        'item_no'            => $orderlItemsDetail->item->item_no ??'',
                                    ]; 
            }
            
            return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Item List Fetched Successfully.', 
                                        'data'          => $orderItemDetail,
                                    ],$this->success_code);

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Factory Head Order Item List".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Update item received to Factory Head 
     * @param  order item status id
     * @return response
     */
    public function updateReceivedStatus($orderItemStatusQrCode)
    {
        try{
            $getOrderItemStatus = $this->orderItemStatus->where('item_qr',$orderItemStatusQrCode)->first();
            if($getOrderItemStatus){
                if($getOrderItemStatus->factory_head_status == 2){
                    $updateDetails = [
                                        'trims_status'            =>4 ??'',
                                        'factory_head_status'     =>3 ??'',
                                        'item_current_status'     =>6 ??'',
                                     ];
                    $getOrderItemStatus->update($updateDetails);
                    $this->orderDetail->whereId($getOrderItemStatus->item_id)->update(['status'=>6]);
                                    
                    #Create notification and history when item received from trims
                    $this->notificationHistoryServices->receivedByFactoryHead($getOrderItemStatus->order_id,$getOrderItemStatus->item_id);

                    return response()->json([
                                                'status_code'   => $this->success_code,
                                                'status'        => $this->success,
                                                'type'          => 1,
                                                'message'       => 'Item Received Successfully.', 
                                            ],$this->success_code);
                }else{
                    
                    if($getOrderItemStatus->factory_head_status == 3){
                        $getOrderItem = $this->orderDetail->whereId($getOrderItemStatus->item_id)->first();
                        if(!empty($getOrderItem)){
                            $itemData = [
                                            'id'                      => $getOrderItem->id ??'',
                                            'customer_id'             => $getOrderItem->getOrder->customer->customer_id ??'',
                                            'customer_name'           => $getOrderItem->getOrder->customer->name ??'',
                                            'customer_no'             => $getOrderItem->getOrder->customer->contact ??'',
                                            'salesman_name'           => $getOrderItem->getUserDetails->name ??'',
                                            'salesman_contact'        => $getOrderItem->getUserDetails->contact ??'',
                                            'article_stiching_amount' => $getOrderItem->stitching_amount ??'',
                                            'extra_amount'            => $getOrderItem->extra_amount ??'',
                                            'tailor_stiching_amount'  => $getOrderItem->getGarments->tailor_stiching_price ??'',
                                            'pattern_cutter'          => $getOrderItem->getUserpatternCutterDetail->name ?? '-',
                                            'item_name'               => $getOrderItem->getGarments->name ?? '',
                                            'item_no'                 => $getOrderItem->item_no ??'',
                                        ];

                            $garmentDetail =[
                                            'images'                  => ($getOrderItem->inventory_id)? json_decode($getOrderItem->getInventory->images) : json_decode($getOrderItem->fabric_image) ??'',
                                            'button_no'               => $getOrderItem->buttons ?? 0,
                                            'good_quality'            => $getOrderItem->good_quality ??'',
                                            'kacha_quality'           => $getOrderItem->kacha_quality ??'',
                                            'garment_images'          => json_decode($getOrderItem->garment_photo) ??'',
                                            'garment_video'           => json_decode($getOrderItem->garment_video) ??'',
                                            'garment_audio'           => json_decode($getOrderItem->garment_audio) ??'',
                                            ];
                            $getTailors = $this->tailor->select('id','name','extra_amount','machine_no')->where('status',1)->get();
                            return response()->json([
                                                        'status_code'   => $this->success_code,
                                                        'status'        => $this->success,
                                                        'message'       => 'Detail Fetched Successfully.', 
                                                        'type'          => 2,
                                                        'data'          => $itemData,
                                                        'garmentDetail' => $garmentDetail,
                                                        'tailorsList'   => $getTailors
                                                    ],$this->success_code);

                        }else{
                            return response()->json([
                                                        'status_code'   => $this->success_code,
                                                        'status'        => $this->success,
                                                        'message'       => 'No Data Found.', 
                                                    ],$this->success_code); 
                        }
                    }else{
                        return response()->json([
                                                    'status_code'   => $this->error_code,
                                                    'status'        => $this->error,
                                                    'message'       => 'Item already sent to tailor or QC.', 
                                                ],$this->error_code); 
                    }

                }
                
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'No Data Found.', 
                                        ],$this->error_code);
            }

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Update status i.e order item received to  Factory Head -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get Order Item Details
     * @param order Item Id
     * @return response
     */
    public function getItemDetails($orderItemId)
    {  
        try{
            $getOrderItem = $this->orderDetail->whereId($orderItemId)->first();
            if(!empty($getOrderItem)){
                $itemData = [
                                'id'                      => $getOrderItem->id ??'',
                                'customer_name'           => $getOrderItem->getOrder->customer->name ??'',
                                'customer_no'             => $getOrderItem->getOrder->customer->contact ??'',
                                'salesman_name'           => $getOrderItem->getUserDetails->name ??'',
                                'salesman_contact'        => $getOrderItem->getUserDetails->contact ??'',
                                'article_stiching_amount' => $getOrderItem->stitching_amount ??'',
                                'extra_amount'            => $getOrderItem->extra_amount ??'',
                                'tailor_stitching_amount' => $getOrderItem->getGarments->tailor_stiching_price ??'',
                            ];

                $garmentDetail =[
                                  'images'                  => ($getOrderItem->inventory_id)? json_decode($getOrderItem->getInventory->images) : json_decode($getOrderItem->fabric_image) ??'',
                                  'button_no'               => $getOrderItem->buttons ?? 0,
                                  'quality'                 => $getOrderItem->quality ??'',
                                  'garment_images'          => json_decode($getOrderItem->garment_photo) ??'',
                                  'garment_video'           => json_decode($getOrderItem->garment_video) ??'',
                                  'garment_audio'           => json_decode($getOrderItem->garment_audio) ??'',
                                ];
                $getTailors = $this->tailor->select('id','name','extra_amount')->where('status',1)->get();
                return response()->json([
                                            'status_code'   => $this->success_code,
                                            'status'        => $this->success,
                                            'message'       => 'Detail Fetched Successfully.', 
                                            'data'          => $itemData,
                                            'garmentDetail' => $garmentDetail,
                                            'tailorsList'   => $getTailors
                                        ],$this->success_code);

            }else{
                return response()->json([
                                            'status_code'   => $this->success_code,
                                            'status'        => $this->success,
                                            'message'       => 'No Data Found.', 
                                        ],$this->success_code); 
            }

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get order item details on Factory Head -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    
    /**
     * @method Assign tailor tor order item 
     * @param orderItemId, tailorId
     * @return response
     */
    public function assignTailorToItem(AssignTailorRequest $request)
    {  
        try{
            $getOrderItem = $this->orderDetail->whereId($request->item_id)->first();
            if(!empty($getOrderItem)){
                $itemData = [
                               'assign_to_tailor_date'      => Carbon::now()->format('Y-m-d')??'',
                               'receiving_date_from_tailor' => $request->receiving_date ??'',
                               'tailor_amount'              => $request->extra_amount ??'',
                               'assign_to'                  => $request->tailor_id ??'',
                               'assign_by'                  => $this->apiMaskedServices->userId() ??'',
                            ];
                $getOrderItem->update($itemData);

                #Update factory head status to asign tailor
                $this->orderItemStatus->where('item_id',$request->item_id)->update(['factory_head_status'=>4]);

                #create orderHistory when factory Head assigns item to tailor
                $this->notificationHistoryServices->factoryHeadAssignItemsToTailor($getOrderItem->order_id,$getOrderItem->id);

                return response()->json([
                                           'status_code'    => $this->success_code,
                                           'status'         => $this->success,
                                           'message'        => 'Tailor Assign Successfully.', 
                                           'tailor_name'    => $request->tailor_name ??"",
                                           'article_name'   => $getOrderItem->getGarments->name ??'',
                                           'receiving_date' => $request->receiving_date ??'',
                                        
                                        ],$this->success_code);
            }else{
                return response()->json([
                                            'status_code'    => $this->success_code,
                                            'status'         => $this->success,
                                            'message'       => 'No Data Found.', 
                                        ],$this->success_code); 
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Assign tailor to item in Factory Head App -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get tailor List with order assign count
     * @param
     * @return
     */
    public function getTailorListFactoryHead(Request $request)
    {
        try{
            // $tailorLists = $this->tailor->select('tailors.id','tailors.name','tailors.contact','tailors.machine_no','tailors.balance','tailors.avtar','order_details.artical_no','order_details.item_no')->join('order_details','order_details.assign_to','=','tailors.id')->latest('tailors.created_at');
                
            //     $search = $request->search ??'';
            //     if($search){
            //         $tailorLists->where(function($tailorLists) use($search){
            //                 $tailorLists->where('tailors.name','like',"%{$search}%")
            //                             ->orWhere('tailors.contact','like',"%{$search}%")
            //                             ->orWhere('tailors.machine_no','like',"%{$search}%")
            //                             ->orWhere('order_details.item_no','like',"%{$search}%")
            //                             ->orWhere('order_details.artical_no','like',"%{$search}%");
            //         });
            //     }
            //     $tailorLists = $tailorLists->paginate($request->per_page,['*'],'page',$request->page_no);

            //     $tailorData = [];
            //     foreach($tailorLists as $tailorList){
            //         $tailorAssignItemCount = $this->orderDetail->join('order_item_statuses','order_item_statuses.item_id','=','order_details.id')
            //                                                     ->where('order_details.assign_to',$tailorList->id)
            //                                                     ->orWhere('order_details.item_no','like',"%{$search}%")
            //                                                     ->orWhere('order_details.artical_no','like',"%{$search}%")
            //                                                     ->whereIn('order_item_statuses.factory_head_status',[4,5])
            //                                                     ->count();
            //         $tailorData[] = [
            //                             'id'        => $tailorList->id ??'',
            //                             'name'      => $tailorList->name ??'',
            //                             'contact'   => $tailorList->contact ??'',
            //                             'machine_no'=> $tailorList->machine_no ??'',
            //                             'balance'   => $tailorList->balance ??'',
            //                             'avtar'     => $tailorList->avtar ??'',
            //                             'orderCount'=> $tailorAssignItemCount ??'',
            //                         ];
            //     }

            $getTailorList = $this->tailor->select('tailors.id','tailors.name','tailors.contact','tailors.machine_no','tailors.balance','tailors.avtar','order_details.artical_no','order_details.item_no',\DB::raw('COUNT(order_details.assign_to) as total_order'))->join('order_details','order_details.assign_to','=','tailors.id')->groupBy('order_details.assign_to')->latest('tailors.created_at');
            
            $search = $request->search ??'';
            if($search){
                $getTailorList->where(function($getTailorList) use($search){
                        $getTailorList->where('tailors.name','like',"%{$search}%")
                                    ->orWhere('tailors.contact','like',"%{$search}%")
                                    ->orWhere('tailors.machine_no','like',"%{$search}%")
                                    ->orWhere('order_details.item_no','like',"%{$search}%")
                                    ->orWhere('order_details.artical_no','like',"%{$search}%");
                });
            }
            $getTailorList = $getTailorList->paginate($request->per_page,['*'],'page',$request->page_no);

            $tailorData = [];
            foreach($getTailorList as $tailorList){
                $tailorData[] = [
                                    'id'        => $tailorList->id ??'',
                                    'name'      => $tailorList->name ??'',
                                    'contact'   => $tailorList->contact ??'',
                                    'machine_no'=> $tailorList->machine_no ??'',
                                    'balance'   => $tailorList->balance ??'',
                                    'avtar'     => $tailorList->avtar ??'',
                                    'orderCount'=> $tailorList->total_order ??'',
                                ];
            }

            return response()->json([
                                        'status_code'    => $this->success_code,
                                        'status'         => $this->success,
                                        'message'        => 'Tailor List Fetched Successfully.', 
                                        'tailors'        => $tailorData ??"",
                                        'totalTailors'   => count($getTailorList)
                                    ],$this->success_code);

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get all tailor with assign item count in Factory Head App -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        } 
    }

    /**
     * @method Get all orders sent to tailors
     * @param  pagination, filter
     * @return response
     */
    public function getTailorOrder(Request $request)
    {
        try{
            $getOrderSendToTailors = $this->orderItemStatus->select('order_item_statuses.id','order_item_statuses.created_at','order_item_statuses.customer_id','order_item_statuses.item_id','order_item_statuses.order_id','order_item_statuses.factory_head_status','order_details.assign_to')->join('order_details','order_details.id','=','order_item_statuses.item_id')->where('assign_to',$request->tailor_id)->whereIn('factory_head_status',[4,5])->latest();
            $search = $request->search ??'';
            if($search){
                $getOrderSendToTailors->join('customers','customers.id','=','order_item_statuses.customer_id')->where(function($getOrderSendToTailors) use($search){
                        $getOrderSendToTailors->where('customers.contact','like',"%{$search}%")
                                    ->orWhere('customers.customer_id','like',"%{$search}%")
                                    ->orWhere('customers.name','like',"%{$search}%");
                });
            }
            $getOrderSendToTailors = $getOrderSendToTailors->paginate($request->per_page,['*'],'page',$request->page_no);
            $orderItemDetail = [];
            foreach($getOrderSendToTailors as $getOrderSendToTailor)
            {
                $orderItemDetail[] = [
                                        'item_status_id'        => $getOrderSendToTailor->id ??'',
                                        'item_id'               => $getOrderSendToTailor->item_id ??'',
                                        'order_id'              => $getOrderSendToTailor->order_id ??'',
                                        'customer_no'           => $getOrderSendToTailor->customer->customer_id ??'',
                                        'salesman_contact'      => $getOrderSendToTailor->item->getUserDetails->contact ??'',
                                        'order_by'              => ($getOrderSendToTailor->item->getOrder->order_add_from == 1)  ? $getOrderSendToTailor->item->getUserDetails->name." | Salesman" : $getOrderSendToTailor->item->getUserDetails->name." | Measurment" ??'',
                                        'item_name'             => $getOrderSendToTailor->item->getGarments->name ??'',
                                        'order_no'              => $getOrderSendToTailor->ordersdetail->order_no ??'',
                                        'embroidery'            => ($getOrderSendToTailor->item->embroidery_amount == 0) ? "No" : "Yes" ??'',
                                        'mfid'                  => ($getOrderSendToTailor->item->inventory_id) ? $getOrderSendToTailor->item->getInventory->mfid : '-' ??'',
                                        'tailor_name'           => $getOrderSendToTailor->item->getTailor->name ??'',
                                        'tailor_receiving_date' => $getOrderSendToTailor->item->receiving_date_from_tailor ??'',
                                        'delivery_date'         => $getOrderSendToTailor->item->delivery_date ??'',
                                        'order_receiving_date'  => Carbon::parse($getOrderSendToTailor->created_at)->format('Y-m-d') ??'',
                                        'garment_images'        => json_decode($getOrderSendToTailor->item->garment_photo) ??'',
                                        'audio'                 => json_decode($getOrderSendToTailor->item->garment_audio) ??'',
                                        'receive_status'        => ($getOrderSendToTailor->factory_head_status == 5) ? 1 : 0 ??'', #1 means received and 0 means not received from tailor
                                        'item_no'               => $getOrderSendToTailor->item->item_no ??'',
                                    ]; 
            }
         
            return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Item List Fetched Successfully.', 
                                        'data'          => $orderItemDetail,
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get all assign to tailor in Factory Head App -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        } 
    }
    

    /**
     * @method Received item from tailor scan item qr
     * @param  item qr code
     * @return response
     */
    public function receivedItemFromTailor($itemQrCode,$type)
    {
        try{
            DB::beginTransaction();
            $getOrderItemStatus = $this->orderItemStatus->where('item_qr',$itemQrCode)->first();
            if($getOrderItemStatus){
                
                if($type == 1){
                    if($getOrderItemStatus->factory_head_status == 4){  
                        $updateDetails = [
                                            'factory_head_status' => 5 ??'', #order received from tailor 5
                                            #'quality_status'      => 1 ??'', #order send to qc 1
                                            'item_current_status' => 6 ??'', #current status factory head 6
                                         ];
                        $getOrderItemStatus->update($updateDetails);

                        $getOrderItemDetail = $this->orderDetail->whereId($getOrderItemStatus->item_id)->first();
                        
                        
                        $tailor_amount = round($getOrderItemDetail->getGarments->tailor_stiching_price,2) ?? 0;
                        $tailor_extra_amount = round($getOrderItemDetail->getTailor->extra_amount,2) ?? 0;
                        $article_extra_amount = round($getOrderItemDetail->tailor_amount,2) ?? 0;
                        $total_amount = $tailor_amount + $tailor_extra_amount + $article_extra_amount ?? 0;

                        #Credit tailor incentive and extra , fixed amount
                        $incentiveDetails = [
                                                'slug'                  => $this->slugServices->smallSlug() ??'',
                                                'type'                  => 1 ??'', #Salesman
                                                'order_type'            => 1 ??'', #Noraml Order
                                                'beneficiary_id'        => $getOrderItemDetail->assign_to ??'',
                                                'order_id'              => $getOrderItemDetail->order_id ??'',
                                                'order_detail_id'       => $getOrderItemDetail->id ??'',
                                                'comment'               => "Tailoring fee" ??'',
                                                'transaction_type'      => 1 ??'', #Credit
                                                #'status'                => 0 ??'', #Pending
                                                'tailor_amount'         => $tailor_amount ??'', 
                                                'tailor_extra_amount'   => $tailor_extra_amount ??'', 
                                                'tailor_article_amount' => $article_extra_amount ??'', 
                                                'amount'                => $total_amount ?? 0, 
                                                'added_by'              => $this->apiMaskedServices->userId() ?? 1,
                                            ];
                        $this->incentive->create($incentiveDetails);
                        
                        #Update tailor final balance
                        $getTailorDetails = $this->tailor->whereId($getOrderItemDetail->assign_to)->first();
                        $currentBalance = $getTailorDetails->balance + $total_amount ?? 0;
                        $getTailorDetails->update(['balance'=>$currentBalance]);
                        
                        #Item Received by Factory Head
                        $getOrderItemDetail->update(['status'=>6,'received_from_tailor'=>Carbon::now()]);

                        DB::commit();

                        #create orderHistory when item received from tailor
                        $this->notificationHistoryServices->factoryHeadRecievedItemsFromTailor($getOrderItemDetail->order_id,$getOrderItemDetail->id);

                        return response()->json([
                                                    'status_code'   => $this->success_code,
                                                    'status'        => $this->success,
                                                    'type'          => 1,
                                                    'message'       => 'Item Received Successfully.', 
                                                ],$this->success_code);
                    }else{
                        return response()->json([
                                                    'status_code'  => $this->error_code,
                                                    'status'       => $this->error,
                                                    'message'      => 'Item Already Received.', 
                                                ],$this->error_code);
                    }
                }else{
                    if($getOrderItemStatus->factory_head_status == 10){  
                        $updateDetails = [
                                            'factory_head_status' => 11 ??'', #order re received from tailor 5
                                            'item_current_status' => 6 ??'', #current status factory head 6
                                        ];
                        $getOrderItemStatus->update($updateDetails);

                        $this->orderDetail->whereId($getOrderItemStatus->item_id)->update(['status'=>6]);

                        return response()->json([
                                                    'status_code'   => $this->success_code,
                                                    'status'        => $this->success,
                                                    'type'          => 1,
                                                    'message'       => 'Item Received Successfully.', 
                                                ],$this->success_code);
                    }else{
                        return response()->json([
                                                    'status_code'  => $this->error_code,
                                                    'status'       => $this->error,
                                                    'message'      => 'Item Already Received.', 
                                                ],$this->error_code);
                    }
                }
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Invalid QR Code.', 
                                        ],$this->error_code);
            }
            
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Receive item from tailor in Factory Head App -".$e->getMessage()); 
            DB::rollBack();
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        } 
    }
    
    /**
     * @method Reassign item to tailor
     * @param  tailor id and order item id
     * @return response
     */
    public function reassignToTailor(Request $request)
    {
        try{
            $getOrderItem = $this->orderDetail->whereId($request->item_id)->first();
            if(!empty($getOrderItem)){
                $itemData = [
                               'assign_to_tailor_date'      => Carbon::now()->format('Y-m-d')??'',
                               'receiving_date_from_tailor' => $request->receiving_date ??'',
                               'tailor_amount'              => $request->extra_amount ??'',
                               'assign_to'                  => $request->tailor_id ??'',
                               'assign_by'                  => $this->apiMaskedServices->userId() ??'',
                            ];
                $getOrderItem->update($itemData);

                #Update factory head status to reaasign tailor
                $this->orderItemStatus->where('item_id',$request->item_id)->update([
                                                                                     'factory_head_status' => 10
                                                                                   ]);

                return response()->json([
                                           'status_code'    => $this->success_code,
                                           'status'         => $this->success,
                                           'message'        => 'Tailor Reassign Successfully.', 
                                           'tailor_name'    => $request->tailor_name ??"",
                                           'article_name'   => $getOrderItem->getGarments->name ??'',
                                           'receiving_date' => $request->receiving_date ??'',
                                        
                                        ],$this->success_code);
            }else{
                return response()->json([
                                            'status_code'    => $this->success_code,
                                            'status'         => $this->success,
                                            'message'       => 'No Data Found.', 
                                        ],$this->success_code); 
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Reassign tailor in Factory Head App -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        } 
    }
    
    /**
     * @method Assign item to Quality Check
     * @param  type 1 for assign item to qc first time and 2 for again assign after re-received from tailor
     * @return response
     */
    public function assignItemToQualityCheck($type)
    {
        try{
                if($type == 1){
                    # Create notification and history when item assigned to qc 
                     $allOrders = $this->orderItemStatus->where('factory_head_status',5)->get();

                     if(isset($allOrders) && sizeof($allOrders) > 0){
                         foreach($allOrders as $order){
                             $this->notificationHistoryServices->assignToQualityCheck($order->order_id,$order->item_id);
                         }
                     }
                    #Update item status send request to qc from factory head(Assign all received item from tailor assign to Qc)
                    $this->orderItemStatus->where('factory_head_status',5)->update([
                                                                                            'factory_head_status' => 6 ??'',
                                                                                            'quality_status'      => 1 ??'',
                                                                                    ]);

                    return response()->json([
                                                'status_code'    => $this->success_code,
                                                'status'         => $this->success,
                                                'message'        => 'Quality Check Assign Successfully.', 
                                            ],$this->success_code);
                }else{
                    #Update item status send request to qc from factory head(Assign all re-received item from tailor re-assign to Qc)
                    $this->orderItemStatus->where('factory_head_status',11)->update([
                                                                                        'factory_head_status' => 12 ??'',
                                                                                        'quality_status'      => 7 ??'',
                                                                                    ]);

                    return response()->json([
                                                'status_code'    => $this->success_code,
                                                'status'         => $this->success,
                                                'message'        => 'Quality Check Re-assign Successfully.', 
                                            ],$this->success_code);
                }
                
            
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Assign all received item from tailor assign to Qc in Factory Head App -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        } 
    }
    
    /**
     * @method Get Assign item to Quality Check
     * @param 
     * @return response
     */
    public function getAssignItemToQualityCheck(Request $request)
    {
        try{
                
            $getOrderSendToQualityChecks = $this->orderItemStatus->select('order_item_statuses.id','order_item_statuses.created_at','order_item_statuses.customer_id','order_item_statuses.item_id','order_item_statuses.order_id','order_item_statuses.quality_status','order_item_statuses.item_current_status')->whereIn('factory_head_status',[6,7,12,13])->latest();
            $search = $request->search ??'';
            if($search){
                $getOrderSendToQualityChecks->join('customers','customers.id','=','order_item_statuses.customer_id')->where(function($getOrderSendToQualityChecks) use($search){
                        $getOrderSendToQualityChecks->where('customers.contact','like',"%{$search}%")
                                    ->orWhere('customers.customer_id','like',"%{$search}%")
                                    ->orWhere('customers.name','like',"%{$search}%");
                });
            }
            
            $getOrderSendToQualityChecks = $getOrderSendToQualityChecks->paginate($request->per_page,['*'],'page',$request->page_no);
            $orderItemDetail = [];
            foreach($getOrderSendToQualityChecks as $getOrderSendToTailor)
            {
                $orderItemDetail[] = [
                                        'item_status_id'        => $getOrderSendToTailor->id ??'',
                                        'item_id'               => $getOrderSendToTailor->item_id ??'',
                                        'order_id'              => $getOrderSendToTailor->order_id ??'',
                                        'customer_no'           => $getOrderSendToTailor->customer->customer_id ??'',
                                        'salesman_contact'      => $getOrderSendToTailor->item->getUserDetails->contact ??'',
                                        'order_by'              => ($getOrderSendToTailor->ordersdetail->order_add_from == 1)  ? $getOrderSendToTailor->item->getUserDetails->name." | Salesman" : $getOrderSendToTailor->item->getUserDetails->name." | Measurment" ??'',
                                        'item_name'             => $getOrderSendToTailor->item->getGarments->name ??'',
                                        'order_no'              => $getOrderSendToTailor->ordersdetail->order_no ??'',
                                        'delivery_date'         => $getOrderSendToTailor->item->delivery_date ??'',
                                        'order_receiving_date'  => Carbon::parse($getOrderSendToTailor->created_at)->format('Y-m-d') ??'',
                                        'garment_images'        => json_decode($getOrderSendToTailor->item->garment_photo) ??'',
                                        'audio'                 => json_decode($getOrderSendToTailor->item->garment_audio) ??'',
                                        'receive_status'        => ($getOrderSendToTailor->quality_status == 7 || $getOrderSendToTailor->quality_status == 13) ? 1 : 0 ??'', #1 means qc received and 0 means qc not received from Factory Head
                                        'current_status'        =>  $this->apiMaskedServices->getOrderStaus($getOrderSendToTailor->item_current_status) ??'Quality Check',
                                        'item_no'               => $getOrderSendToTailor->item->item_no ??'',
                                    ]; 
            }
         
            return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Item Fetched Successfully.', 
                                        'data'          => $orderItemDetail,
                                    ],$this->success_code);
            
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get All Assign item to Qc in Factory Head App -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        } 
    }
    
    /**
     * @method Get Assign item to Quality Check
     * @param 
     * @return response
     */
    public function getItemReturnFromQualityCheck(Request $request)
    {
        try{
            $getOrderSendToQualityChecks = $this->orderItemStatus->select('order_item_statuses.id','order_item_statuses.created_at','order_item_statuses.customer_id','order_item_statuses.item_id','order_item_statuses.order_id','order_item_statuses.factory_head_status','order_item_statuses.item_current_status')->whereIn('factory_head_status',[8,9])->latest();
            $search = $request->search ??'';
            if($search){
                $getOrderSendToQualityChecks->join('customers','customers.id','=','order_item_statuses.customer_id')->where(function($getOrderSendToQualityChecks) use($search){
                        $getOrderSendToQualityChecks->where('customers.contact','like',"%{$search}%")
                                    ->orWhere('customers.customer_id','like',"%{$search}%")
                                    ->orWhere('customers.name','like',"%{$search}%");
                });
            }
            
            $getOrderSendToQualityChecks = $getOrderSendToQualityChecks->paginate($request->per_page,['*'],'page',$request->page_no);
            $orderItemDetail = [];
            foreach($getOrderSendToQualityChecks as $getOrderSendToTailor)
            {
                $orderItemDetail[] = [
                                        'item_status_id'        => $getOrderSendToTailor->id ??'',
                                        'item_id'               => $getOrderSendToTailor->item_id ??'',
                                        'order_id'              => $getOrderSendToTailor->order_id ??'',
                                        'customer_no'           => $getOrderSendToTailor->customer->customer_id ??'',
                                        'salesman_contact'      => $getOrderSendToTailor->item->getUserDetails->contact ??'',
                                        'order_by'              => ($getOrderSendToTailor->item->getOrder->order_add_from == 1)  ? $getOrderSendToTailor->item->getUserDetails->name." | Salesman" : $getOrderSendToTailor->item->getUserDetails->name." | Measurment" ??'',
                                        'item_name'             => $getOrderSendToTailor->item->getGarments->name ??'',
                                        'order_no'              => $getOrderSendToTailor->ordersdetail->order_no ??'',
                                        'delivery_date'         => $getOrderSendToTailor->item->delivery_date ??'',
                                        'order_receiving_date'  => Carbon::parse($getOrderSendToTailor->created_at)->format('Y-m-d') ??'',
                                        'garment_images'        => json_decode($getOrderSendToTailor->item->garment_photo) ??'',
                                        'audio'                 => json_decode($getOrderSendToTailor->item->garment_audio) ??'',
                                        'receive_status'        => ($getOrderSendToTailor->factory_head_status == 9) ? 1 : 0 ??'', #1 means Factory head received and 0 means Fh not received from qc
                                        'current_status'        =>  $this->apiMaskedServices->getOrderStaus($getOrderSendToTailor->item_current_status)?? '',
                                        'item_no'               => $getOrderSendToTailor->item->item_no ??'',
                                    ]; 
            }
         
            return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Item Fetched Successfully.', 
                                        'data'          => $orderItemDetail,
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get item return from Qc in Factory Head App -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        } 
    }
    
    /**
     * @method Get tailor Reassign item by factory headand returned from Quality Check
     * @param 
     * @return response
     */
    public function getItemReassignToTailorReturnFromQualityCheck(Request $request)
    {
        try{
            $getOrderSendToQualityChecks = $this->orderItemStatus->select('order_item_statuses.id','order_item_statuses.created_at','order_item_statuses.customer_id','order_item_statuses.item_id','order_item_statuses.order_id','order_item_statuses.quality_status','order_item_statuses.item_current_status')->whereIn('factory_head_status',[10,11])->latest();
            $search = $request->search ??'';
            if($search){
                $getOrderSendToQualityChecks->join('customers','customers.id','=','order_item_statuses.customer_id')->where(function($getOrderSendToQualityChecks) use($search){
                        $getOrderSendToQualityChecks->where('customers.contact','like',"%{$search}%")
                                    ->orWhere('customers.customer_id','like',"%{$search}%")
                                    ->orWhere('customers.name','like',"%{$search}%");
                });
            }
            
            $getOrderSendToQualityChecks = $getOrderSendToQualityChecks->paginate($request->per_page,['*'],'page',$request->page_no);
            $orderItemDetail = [];
            foreach($getOrderSendToQualityChecks as $getOrderSendToTailor)
            {
                $orderItemDetail[] = [
                                        'item_status_id'        => $getOrderSendToTailor->id ??'',
                                        'item_id'               => $getOrderSendToTailor->item_id ??'',
                                        'order_id'              => $getOrderSendToTailor->order_id ??'',
                                        'customer_no'           => $getOrderSendToTailor->customer->customer_id ??'',
                                        'salesman_contact'      => $getOrderSendToTailor->item->getUserDetails->contact ??'',
                                        'order_by'              => ($getOrderSendToTailor->item->getOrder->order_add_from == 1)  ? $getOrderSendToTailor->item->getUserDetails->name." | Salesman" : $getOrderSendToTailor->item->getUserDetails->name." | Measurment" ??'',
                                        'item_name'             => $getOrderSendToTailor->item->getGarments->name ??'',
                                        'order_no'              => $getOrderSendToTailor->ordersdetail->order_no ??'',
                                        'delivery_date'         => $getOrderSendToTailor->item->delivery_date ??'',
                                        'order_receiving_date'  => Carbon::parse($getOrderSendToTailor->created_at)->format('Y-m-d') ??'',
                                        'garment_images'        => json_decode($getOrderSendToTailor->item->garment_photo) ??'',
                                        'audio'                 => json_decode($getOrderSendToTailor->item->garment_audio) ??'',
                                        'receive_status'        => ($getOrderSendToTailor->quality_status == 11) ? 1 : 0 ??'', #1 means Factory head received and 0 means Fh not received from qc
                                        'current_status'        =>  $this->apiMaskedServices->getOrderStaus($getOrderSendToTailor->item_current_status)?? '',
                                        'item_no'               => $getOrderSendToTailor->item->item_no ??'',
                                    ]; 
            }
         
            return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Item Fetched Successfully.', 
                                        'data'          => $orderItemDetail,
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get reassign to tailor item and return from Qc in Factory Head App -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        } 
    }
    
    /**
     * @method Receive return item from  Quality Check
     * @param QRcode
     * @return response
     */
    public function receivedReassignItemFromQc($itemQrCode)
    {
        try{
            $getOrderItemStatus = $this->orderItemStatus->where('item_qr',$itemQrCode)->first();
            if($getOrderItemStatus){
            
                if($getOrderItemStatus->factory_head_status == 8){  
                    $updateDetails = [
                                        'factory_head_status' => 9 ??'', #order received from tailor 5
                                        'quality_status'      => 5 ??'', #order send to qc 1
                                        'item_current_status' => 6 ??'', #current status factory head 6
                                     ];
                    $getOrderItemStatus->update($updateDetails);

                    $this->orderDetail->whereId($getOrderItemStatus->item_id)->update(['status'=>6]);

                    return response()->json([
                                                'status_code'   => $this->success_code,
                                                'status'        => $this->success,
                                                'type'          => 1,
                                                'message'       => 'Item Received Successfully.', 
                                            ],$this->success_code);
                }else{
                    return response()->json([
                                                'status_code'  => $this->error_code,
                                                'status'       => $this->error,
                                                'message'      => 'Item Already Received.', 
                                            ],$this->error_code);
                }
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Invalid QR Code.', 
                                        ],$this->error_code);
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Receive return item from  Quality Check in Factory Head App -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        } 
    }
    
    /**
     * @method Get item Detail assign for alteration
     * @param
     * @return alteration list
     */
    public function getAlterationDetails($itemDetailId)
    {
        try{
            $getItemDetails = $this->orderDetail->with(['getOrder', 'getGarments', 'getInventory', 'getAltrationAssignTo'])
                                        ->whereId($itemDetailId)
                                        ->first();
            if(!empty($getItemDetails)){
                $alterationDetails =  [
                                        'id'                 => $getItemDetails->id ??'',
                                        'order_no'           => $getItemDetails->getOrder->order_no ??'',
                                        'customer_no'        => $getItemDetails->getOrder->getCustomer->customer_id ??'',
                                        'article_name'       => $getItemDetails->getGarments->name ??'',
                                        'article_no'         => ($getItemDetails->inventory_id) ? $getItemDetails->getInventory->article_no : '-' ??'',
                                        'garment_photo'      => json_decode($getItemDetails->garment_photo) ?? "",
                                        'garment_video'      => json_decode($getItemDetails->garment_video) ?? "",
                                        'fabric_image'       => json_decode($getItemDetails->fabric_image) ?? "",
                                        'alteration_image'   => json_decode($getItemDetails->alteration_images) ?? "",
                                        'alteration_audio'   => json_decode($getItemDetails->alteration_audio) ?? "",
                                        'trial_audio'        => json_decode($getItemDetails->trial_audio) ?? "",
                                        'trail_image'        => json_decode($getItemDetails->trial_images) ?? "",
                                        'item_no'            => $getItemDetails->item_no ??'',
                                    ];

                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Item Detail Fetched.', 
                                            'data'               => $alterationDetails,
                                        ],$this->success_code); 
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Item Not Found.', 
                                        ],$this->error_code);
            }    
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get item Detail assign for alteration in Factory Head App -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        } 
    }
    
    /**
     * @method  View alterationh details
     * @param  order details id
     * @return alration details
     */
    public function viewAlterationDetails($itemDetailId)
    {
        try{
            $getItemDetails = $this->orderDetail->with(['getOrder', 'getGarments', 'getInventory', 'getAltrationAssignTo'])
                                                ->whereId($itemDetailId)
                                                ->first();
            if(!empty($getItemDetails)){
                $alterationDetails =  [
                                        'id'                 => $getItemDetails->id ??'',
                                        'order_no'           => $getItemDetails->getOrder->order_no ??'',
                                        'customer_no'        => $getItemDetails->getOrder->getCustomer->customer_id ??'',
                                        'customer_name'      => $getItemDetails->getOrder->getCustomer->name ??'',
                                        'salesman_no'        => $getItemDetails->getOrder->salesman->contact ??'',
                                        'salesman_name'      => $getItemDetails->getOrder->salesman->name ??'',
                                        'item_name'          => $getItemDetails->getGarments->name ??'',
                                        'garment_photo'      => json_decode($getItemDetails->garment_photo) ?? "",
                                        'garment_video'      => json_decode($getItemDetails->garment_video) ?? "",
                                        'garment_audio'      => json_decode($getItemDetails->garment_audio) ?? "",
                                        'fabric_image'       => json_decode($getItemDetails->fabric_image) ?? "",
                                        'alteration_image'   => json_decode($getItemDetails->alteration_images) ?? "",
                                        'alteration_audio'   => json_decode($getItemDetails->alteration_audio) ?? "",
                                        #'trial_audio'        => json_decode($getItemDetails->trial_audio) ?? "",
                                        #'trail_image'        => json_decode($getItemDetails->trial_images) ?? "",
                                        'tailor_name'        => $getItemDetails->getTailor->name ?? "",
                                        'out_fabric'         => ($getItemDetails->inventory_id) ? "Yes" : "No" ?? "",
                                        'delivery_date'      => $getItemDetails->delivery_date ?? "",
                                        'item_no'            => $getItemDetails->item_no ??'',
                                      ];
                $measurmentInformation;
                if(!empty($getItemDetails->getOrder->customer_id)){
                    $measurmentBodyType = $this->measurment->select('file')->where([
                         'customer_id'=>$getItemDetails->getOrder->customer_id,'value'=>1])->first();
                    $measurmentShoulder = $this->measurment->select('file')->where(['customer_id'=>$getItemDetails->getOrder->customer_id,'value'=>2])->first();
                    $measurmentLengthDetails = $this->measurmentDetail->select('key','value')->where([
                                                                                                        'customer_id'      =>$getItemDetails->getOrder->customer_id,
                                                                                                        'measurement_type' =>1,
                                                                                                        'key'              =>$getOrderItemStatus->item->getGarments->name ??''
                                                                                                    ])->get();
                    $measurmentUpperBody = $this->measurmentDetail->select('key','value')->where([
                                                                                                    'customer_id'=>$getItemDetails->getOrder->customer_id,
                                                                                                    'measurement_type'=>2
                                                                                                  ])->get();
                    $measurmentLowerBody = $this->measurmentDetail->select('key','value')->where([
                                                                                                    'customer_id'=>$getItemDetails->getOrder->customer_id,
                                                                                                    'measurement_type'=>3
                                                                                                  ])->get();

                    $measurmentInformation = [
                                                'length'       => $measurmentLengthDetails ??"",
                                                'upper_body'   => $measurmentUpperBody ?? "",
                                                'lower_body'   => $measurmentLowerBody ?? "",
                                                'body_type'    => $measurmentBodyType ??"",
                                                'shoulder'     => $measurmentShoulder ??"",
                                             ];
                }
                
                return response()->json([
                                            'status_code'           => $this->success_code,
                                            'status'                => $this->success,
                                            'message'               => 'Item Detail Fetched.', 
                                            'data'                  => $alterationDetails,
                                            'measurmentInformation' =>$measurmentInformation
                                        ],$this->success_code); 
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Alteration Detail Not Found.', 
                                        ],$this->error_code);
            }     
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("View alteration details in Factory Head App -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Set alteration price
     * @param price and itemDetailId
     * @return response
     */
    public function setAlterationPrice(Request $request)
    {
        try{
            $getItemDetails = $this->orderDetail->whereId($request->itemDetailId)->first();
            if(!empty($getItemDetails)){
                $getItemDetails->update(['altration_amount'=>$request->amount]);

                #Update alteration history
                $this->alterationHistory->where([
                                                  'item_id'=>$getItemDetails->id,
                                                  'order_id'=>$getItemDetails->order_id,
                                                  'alterman_id'=>$getItemDetails->altration_assign_to
                                                ])->update([
                                                             'altration_amount'=>$request->amount ?? 0,
                                                            ]);
                #create notification and history when factory head set price for alteration man
                $this->notificationHistoryServices->priceSetByFactoryHead($getItemDetails->id,$getItemDetails->order_id);

                return response()->json([
                                            'status_code'  => $this->success_code,
                                            'status'       => $this->success,
                                            'message'      => 'Amount added successfully.', 
                                        ],$this->success_code); 
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Order Detail Not Found.', 
                                        ],$this->error_code);
            }
            
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Set alteration price in Factory Head App -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get Alterman transaction List
     * @param
     * @return alterman list
     */
    public function getAltermanList(Request $request)
    {
        
            try{
                #Role id 11 for alteration user
                $getAltermanListQuery = $this->user->select('id','name','contact','avtar','balance')->where('role_id',11)->latest();
                $serachKey = $request->search;
                if($serachKey){
                    $getAltermanListQuery->where(function($getAltermanListQuery) use ($serachKey){
                        $getAltermanListQuery->where('name','like',"%{$serachKey}%");
                    });
                }
                $altermanDetails = $getAltermanListQuery->paginate($request->per_page,['*'],'page',$request->page_no);
                $altermanDetailList = [];
                foreach($altermanDetails as $altermanDetail)
                {
                $altermanDetailList[] = [
                                            'id'                         => $altermanDetail->id ??'',
                                            'name'                       => $altermanDetail->name ??'',
                                            'contact'                    => $altermanDetail->contact ??'',
                                            'avtar'                      => $altermanDetail->avtar ??'',
                                            'balance'                    => $altermanDetail->balance ??'',
                                        ];
                }
                return response()->json([
                                            'status_code'   => $this->success_code,
                                            'status'        => $this->success,
                                            'message'       => 'Balance Fetched Successfully !!', 
                                            'data'          => $altermanDetailList,
                                        ],$this->success_code);

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get alteraman list in transaction Factory Head App -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get Tailor transaction list
     * @param tailor id
     * @return Transaction details
     */
    public function getAltermanTransactionList(Request $request)
    {
        try{
            $getTransactionsQuery = $this->incentive->select('incentives.id','incentives.comment','incentives.order_detail_id','incentives.amount','incentives.transaction_type','incentives.created_at')->where(['type'=>3,'beneficiary_id'=>$request->alterman_id])->latest();
            $startDate = $request->from;
            $endDate = $request->to;
            if(!empty($startDate) && !empty($endDate)){
                $getTransactionsQuery->where(function($getTransactionsQuery) use ($startDate,$endDate){
                    #$getTransactionsQuery->whereBetween('incentives.created_at',[$startDate, $endDate]);
                    $getTransactionsQuery->whereDate('incentives.created_at', '>=', $startDate)
                                        ->whereDate('incentives.created_at', '<=', $endDate);
                });
            }
            $transactioType = $request->transaction_type;
            if(!empty($transactioType)){
                $getTransactionsQuery->where(function($getTransactionsQuery) use ($transactioType){
                    $getTransactionsQuery->where('transaction_type',$transactioType);
                });
            }
            
            $garment = $request->garment;
            if(!empty($garment)){
                $getTransactionsQuery->join('order_details','order_details.id','=','incentives.order_detail_id')->where(function($getTransactionsQuery) use ($garment){
                    $getTransactionsQuery->where('order_details.garment_type',$garment);
                });
            }
             
            $transactionDetails = $getTransactionsQuery->paginate($request->per_page,['*'],'page',$request->page_no);
            $tailorTransactionList = [];
            foreach($transactionDetails as $transactionDetail)
            {
              $tailorTransactionList[] = [
                                            'id'                => $transactionDetail->id ??'',
                                            'comment'           => $transactionDetail->comment ??'',
                                            'garment'           => ($transactionDetail->order_detail_id)?$transactionDetail->getOrderItemDetails->getGarments->name : '-' ??'',
                                            'item_id'           => ($transactionDetail->order_detail_id)?$transactionDetail->getOrderItemDetails->id : '-' ??'',
                                            'amount'            => $transactionDetail->amount ??'',
                                            'transaction_type'  => $transactionDetail->transaction_type  ??'',
                                            'date'              => $transactionDetail->created_at ??'', #Carbon::parse($transactionDetail->created_at)->format('Y-m-d') ??'',
                                         ];
            }

            $altermanDetails = $this->user->select('id','balance')->whereId($request->alterman_id)->first();

            return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Transaction Fetched Successfully.', 
                                        'data'          => $tailorTransactionList ??'',
                                        'total_amount'  => $altermanDetails->balance ?? 0,
                                    ],$this->success_code);

   

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Tailor Transaction List -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Add Tailor Advance payment 
     * @param   alterman_id 
     * @return response
     */
    public function addAdvancePaymentForAlterman(AddAdvanceAltermanPayment $request)
    {
        try{

            $altermanDetails = $this->user->select('id','balance')->whereId($request->alterman_id)->first();
            if(!empty($altermanDetails)){

                $tailorAdvancePayment = [
                                            'slug'            => $this->slugServices->smallSlug() ??'',
                                            'type'            => 3 ??'', #Alterman
                                            'order_type'      => 1 ??'', #Normal Order
                                            'beneficiary_id'  => $request->alterman_id ??'',
                                            'comment'         => $request->remark ??'Advance',
                                            'transaction_type'=> 2 ??'', #Debit
                                            'status'          => 1 ??'', #Pending   
                                            'amount'          => $request->advance_amount ??'',
                                            'added_by'        => $this->apiMaskedServices->userId() ?? 1,
                                        ];
                $this->incentive->create($tailorAdvancePayment);

                #Calculate tailor balance
                $balance = $altermanDetails->balance - $request->advance_amount ?? 0;

                #Update Tailor total Balance
                $altermanDetails->update(['balance'=>$balance]);
                return response()->json([
                                            'status_code'   => $this->success_code,
                                            'status'        => $this->success,
                                            'message'       => 'Payment Added Successfully.', 
                                        ],$this->success_code);

            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Alterman Detail Not Found.', 
                                        ],$this->error_code);
            }

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Add Advance Payment For Alterman -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get item order with Garment count between item received by Factory head and until assign to any tailor
     * @param
     * @return garment count
     */
    public function getGramentListByOrder(Request $request)
    {
        try{
            $getItemByGarment = $this->orderItemStatus->selectRaw('order_details.garment_type, COUNT(*) as item_count,garments.name as garment_name,garments.image as image,order_details.delivery_date')->join('order_details','order_details.id','=','order_item_statuses.item_id')->join('garments','garments.id','=','order_details.garment_type')->where('order_item_statuses.factory_head_status',3)->whereNull('order_details.assign_to')->groupBy('order_details.garment_type');
            // if(count($getItemByGarment)){

                    $startDate = $request->from;
                    $endDate = $request->to;
                    if(!empty($startDate) && !empty($endDate)){
                        $getItemByGarment->where(function($getItemByGarment) use ($startDate,$endDate){
                            $getItemByGarment->whereDate('order_details.delivery_date', '>=', $startDate)
                                                ->whereDate('order_details.delivery_date', '<=', $endDate);
                        });
                    }

                    $getItemByGarment = $getItemByGarment->paginate($request->per_page,['*'],'page',$request->page_no);
                    
                    $garmentData = [];
                    foreach($getItemByGarment as $getOrderItem){
                      
                       $garmentData[] = [
                                            'image'       => $getOrderItem->image ??'',
                                            'garment_name'=> $getOrderItem->garment_name ??'',
                                            'count'       => $getOrderItem->item_count??'',
                                        ];
                    }

                   return response()->json([
                                                'status_code'   => $this->success_code,
                                                'status'        => $this->success,
                                                'message'       => 'List Fetched Successfully.', 
                                                'data'          => $garmentData
                                            ],$this->success_code);
            // }else{
            //     return response()->json([
            //                                 'status_code'  => $this->error_code,
            //                                 'status'       => $this->error,
            //                                 'message'      => 'No Data Found.', 
            //                             ],$this->error_code);
            // }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get item order with Garment count between item received by Factory head and until assign to any tailor -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get item order with Garment count untill received by factory head
     * @param
     * @return garment count
     */
    public function getFactoryHeadAllGramentListByOrder(Request $request)
    {
        try{
            $getItemByGarment = $this->orderItemStatus->selectRaw('order_details.garment_type, COUNT(*) as item_count,garments.name as garment_name,garments.image as image,order_details.delivery_date,garments.id')->join('order_details','order_details.id','=','order_item_statuses.item_id')->join('garments','garments.id','=','order_details.garment_type')->where('order_item_statuses.factory_head_status','<=','3')->whereNull('order_details.assign_to')->groupBy('order_details.garment_type');
        
                    $startDate = $request->from;
                    $endDate = $request->to;
                    if(!empty($startDate) && !empty($endDate)){
                        $getItemByGarment->where(function($getItemByGarment) use ($startDate,$endDate){
                            $getItemByGarment->whereDate('order_details.delivery_date', '>=', $startDate)
                                                ->whereDate('order_details.delivery_date', '<=', $endDate);
                        });
                    }

                    $getItemByGarment = $getItemByGarment->paginate($request->per_page,['*'],'page',$request->page_no);
                    
                    $garmentData = [];
                    foreach($getItemByGarment as $getOrderItem){
                      
                       $garmentData[] = [
                                            'id'          => $getOrderItem->id ??'',
                                            'image'       => $getOrderItem->image ??'',
                                            'garment_name'=> $getOrderItem->garment_name ??'',
                                            'count'       => $getOrderItem->item_count??'',
                                        ];
                    }

                   return response()->json([
                                                'status_code'   => $this->success_code,
                                                'status'        => $this->success,
                                                'message'       => 'List Fetched Successfully.', 
                                                'data'          => $garmentData
                                            ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get item order with Garment count between item received by Factory head and until assign to any tailor -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get item by garment Type
     * @param 
     * @return
     */
    public function getOrderItemByGramentType(Request $request)
    {
        try{
            $getOrderQuery = $this->orderDetail->select('order_details.*','order_item_statuses.*')->join('order_item_statuses','order_item_statuses.item_id','=','order_details.id')->where('order_details.garment_type',$request->garment_id)->where('order_item_statuses.factory_head_status','<=','3')->latest('order_details.created_at');
            
            $search = $request->search; 
            if($search){
                $getOrderQuery->join('customers','customers.id','=','order_item_statuses.customer_id')->where(function($getOrderQuery) use($search){
                    $getOrderQuery->where('customers.name','like',"%{$search}%")
                                  ->orWhere('customers.customer_id','like',"%{$search}%")
                                  ->orWhere('customers.contact','like',"%{$search}%");
                });
            }  
            
            $startDate = $request->from;
            $endDate = $request->to;
            if(!empty($startDate) && !empty($endDate)){
                $getOrderQuery->where(function($getOrderQuery) use ($startDate,$endDate){
                    $getOrderQuery->whereDate('order_details.delivery_date', '>=', $startDate)
                                        ->whereDate('order_details.delivery_date', '<=', $endDate);
                });
            }

            $orderDetails = $getOrderQuery->paginate($request->per_page,['*'],'page',$request->page_no);
            $orderItemDetail = [];
            foreach($orderDetails as $orderItemsDetail)
            {
                $orderItemDetail[] = [   
                                        'id'                 => $orderItemsDetail->getOrderDetailStatus->id ??'',
                                        'order_id'           => $orderItemsDetail->order_id ??'',
                                        'order_no'           => $orderItemsDetail->getOrder->order_no ??'',
                                        'item_name'          => $orderItemsDetail->getGarments->name ??'',
                                        'customer_no'        => $orderItemsDetail->getOrder->getCustomer->customer_id ??'',
                                        'embroidery'         => ($orderItemsDetail->embroidery_amount == 0) ? "No" : "Yes" ??'',
                                        'mfid'               => ($orderItemsDetail->inventory_id) ? $orderItemsDetail->getInventory->mfid : '-' ??'',
                                        'delivery_date'      => $orderItemsDetail->delivery_date ??'',
                                        'order_by'           => ($orderItemsDetail->getOrder->order_add_from == 1)  ? $orderItemsDetail->getUserDetails->name." | Salesman" : $orderItemsDetail->getUserDetails->name." | Measurment" ??'',
                                        'salesman_contact'   => $orderItemsDetail->getUserDetails->contact ??'',
                                        'current_status'     => $this->apiMaskedServices->getOrderStaus($orderItemsDetail->getOrderDetailStatus->item_current_status) ??'',
                                        'article_id'         => ($orderItemsDetail->inventory_id) ? $orderItemsDetail->getInventory->article_no : '-' ??'',
                                        'booking_date'       => $orderItemsDetail->booking_date ??'',
                                        'item_no'            => $orderItemsDetail->item_no ??'',
                                     ];
            }
            return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Order Item Fetched Successfully.', 
                                        'data'          => $orderItemDetail,
                                    ],$this->success_code); 
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get order item by Garment type in factory head all orders -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

}  
