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
use DB;
use App\Models\Customer;
use App\Models\User;
use App\Models\AlterationHistory;
use App\Models\Incentive;
use App\Services\Notification_history;

class TrailController extends Controller
{
    use StatusTrait;
    
    #Bind log services
    protected $logServices;
    
    #Bind Model Order
    protected $order;
    
    #Bind Model User
    protected $user;
    
    #Bind Model Incentive
    protected $incentive;

    #Bind Model Customer
    protected $customer;

    #Bind Model OrderDetail
    protected $orderDetail;
    
    #Bind the ApiMaskedServices 
    protected $apiMaskedServices;
    
    #Bind Model OrderItemStatus 
    protected $orderItemStatus;
    
    #Bind Model SlugServices 
    protected $slugServices;

    #Bind Model AterationHistory 
    protected $alterationHistory;

    #Bind Notification and History Service
    protected $notificationHistoryServices;

    /**
     * @method defining default constructor for controller
     * @param
     * @return
     */
    public function __construct(LogServices $logServices, Order $order, Customer $customer, OrderDetail $orderDetail,OrderItemStatus $orderItemStatus, ApiMaskedServices $apiMaskedServices,SlugServices $slugServices,User $user,AlterationHistory $alterationHistory,Incentive $incentive,Notification_history $notificationHistoryServices)
    {
        $this->user                        = $user;
        $this->order                       = $order;
        $this->customer                    = $customer;
        $this->incentive                   = $incentive;
        $this->logServices                 = $logServices;
        $this->orderDetail                 = $orderDetail;
        $this->slugServices                = $slugServices;
        $this->orderItemStatus             = $orderItemStatus;
        $this->apiMaskedServices           = $apiMaskedServices;
        $this->alterationHistory           = $alterationHistory;
        $this->notificationHistoryServices = $notificationHistoryServices;
    }
    
    /**
     * @method Get All cutsomer list having pending order
     * @param serach
     * @return customer order list
     */
    public function index(Request $request)
    {
        try{
            $getOrdersQuery =DB::table('orders')->select('orders.customer_id')->whereNotNull('orders.customer_id')->where(['orders.status' => 0,'orders.advance_payment_status'=>1])->orderBy('orders.id', 'desc');
                $serachKey = $request->search;
                if($serachKey){
                    $getOrdersQuery->join('customers','customers.id','=','orders.customer_id')->where(function($getOrdersQuery)  use($serachKey){
                          $getOrdersQuery->where('customers.contact','like','%' . $serachKey . '%')
                                        ->orWhere('customers.customer_id','like','%' . $serachKey . '%')
                                        ->orWhere('customers.name','like','%' . $serachKey . '%');
                    });
                }
                $getOrdersQuery = $getOrdersQuery->groupBy('orders.customer_id');
                $getOrders = $getOrdersQuery->paginate($request->per_page,['*'],'page',$request->page_no);
                $customerData = [];
                foreach($getOrders as $orderData){
                    $getCustomerDetails = $this->customer->select('id','name','contact','avtar','customer_id')->whereId($orderData->customer_id)->first();
                    $customerData[] = [
                                            'id'                =>$getCustomerDetails->id ??'',
                                            'name'              =>$getCustomerDetails->name ??'',
                                            'contact'           =>$getCustomerDetails->contact ??'',
                                            'avtar'             =>$getCustomerDetails->avtar ??'',
                                            'customer_id'       =>$getCustomerDetails->customer_id ??'',
                                      ];
                }
                return response()->json([
                                            'status_code'           => $this->success_code,
                                            'status'                => $this->success,
                                            'message'               => 'Customers List.', 
                                            'data'                  => $customerData ??"",
                                            'total'                 => $getOrders->total() ??"",
                                        ],$this->success_code); 
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get all customer order in Trail App -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get customer Order list
     * @param search
     * @return response
     */
    public function customerOrderList($customerId)
    {
        try{

            $getOrderLists =$this->order->where(['customer_id'=>$customerId,'status'=>0])->latest()->get(); 
            $getCustomerDetails = $this->customer->select('id','name','contact','avtar','customer_id','physique_image')->whereId($customerId)->first();
            $customerDetail = [
                                'id'             =>$getCustomerDetails->id ??'',
                                'name'           =>$getCustomerDetails->name ??'',
                                'contact'        =>$getCustomerDetails->contact ??'',
                                'avtar'          =>$getCustomerDetails->avtar ??'',
                                'customer_id'    =>$getCustomerDetails->customer_id ??'',
                                'physique_image' =>json_decode($getCustomerDetails->physique_image) ??'',
                              ];

            $orderList = [];
            foreach($getOrderLists as $getOrderList){
                $totalItems  = $this->orderDetail->where('order_id',$getOrderList->id)->count();
                $leftItem    = $this->orderDetail->where('order_id',$getOrderList->id)->where('status','!=',0)->count();
                $orderList[] = [
                                  'id'            => $getOrderList->id ??"",
                                  'order_no'      => $getOrderList->order_no ??"",
                                  'totalItems'    => $totalItems ?? 0,
                                  'leftItem'      => $leftItem ?? 0,
                                  'deliveryDate'  => $getOrderList->delivery_date ??"",
                                  'bookingDate'   => $getOrderList->created_at ?? '',
                               ];
            }

            return response()->json([
                                        'status_code'           => $this->success_code,
                                        'status'                => $this->success,
                                        'message'               => 'Order List Details !!', 
                                        'data'                  => $orderList ??"",
                                        'customer'              => $customerDetail ??"",
                                    ],$this->success_code); 
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Order List Trail App Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get Order details 
     * @param 
     * @return response
     */
    public function customerOrderDetailsList($orderId)
    {
        try{
            $getOrderDetails =$this->order->whereId($orderId)->first();
            if(!empty($getOrderDetails)){
                $orderItems = $getOrderDetails->orderDetail()->with(['getOrderDetailStatus'])->get();
            
                $getOrderItems = [];
                foreach($orderItems as $orderItem){
                $getOrderItems [] = [
                                        'id'                           => $orderItem->id??'',
                                        'item_name'                    => $orderItem->getGarments->name ??'',
                                        'item_no'                      => $orderItem->item_no ??'',
                                        'mfid'                         => $orderItem->getInventory->mfid??'',
                                        'out_fabric'                   => ($orderItem->inventory_id)? "No" : "Yes" ??'',
                                        'embroidery'                   => ($orderItem->embroidery_amount >0 )?"Yes":"No"??'',
                                        'current_status'               => $this->apiMaskedServices->getOrderStaus($orderItem->getOrderDetailStatus->item_current_status ?? "") ??'',
                                        'delivery_date'                => $orderItem->delivery_date ??'',
                                        'garment_images'               => json_decode($orderItem->garment_photo) ??'',
                                        'fabric_image'                 => ($orderItem->inventory_id)? json_decode($orderItem->getInventory->images) : json_decode($orderItem->fabric_image)??'', #in case of order created from measurement
                                        'request_for_trail'            => ($orderItem->getOrderDetailStatus->inhouse_status == 3)?'1':'0' ??'',
                                    ];
                }
                return response()->json([
                                            'status_code'             => $this->success_code,
                                            'status'                  => $this->success,
                                            'message'                 => 'Order List Details !!', 
                                            'data'                    => $getOrderItems ??"",
                                            'order_no'                => $getOrderDetails->order_no ??"",
                                            'customer_name'           => $getOrderDetails->getCustomer->name ??"",
                                            'customer_id'             => $getOrderDetails->getCustomer->customer_id ??"",
                                            'salesman_name'           => ($getOrderDetails->order_add_from == 1) ? $getOrderDetails->salesman->name : "-" ??"",
                                            'delivery_date'           => $getOrderDetails->delivery_date ?? '',
                                            'order_date'              => Carbon::parse($getOrderDetails->created_at)->format('Y-m-d') ?? '',
                                        ],$this->success_code);
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Order Detail Not Found.', 
                                        ],$this->error_code);
            }
            
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Order details Trail App Function".$e->getMessage()); 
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
     * @return response
     */
    public function itemTrialRequest(Request $request)
    {
        try{
            $getOrderQuery = $this->orderItemStatus->select('order_item_statuses.id','order_item_statuses.created_at','order_item_statuses.customer_id','order_item_statuses.item_id','order_item_statuses.order_id','order_item_statuses.item_current_status')->where('trail_status','!=',0)->latest();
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
                                        'item_name'          => $orderlItemsDetail->item->getGarments->name ??'',
                                        'item_no'            => $orderlItemsDetail->item->item_no ??'',
                                        'customer_no'        => $orderlItemsDetail->customer->customer_id ??'',
                                        'mfid'               => ($orderlItemsDetail->item->inventory_id) ? $orderlItemsDetail->item->getInventory->mfid : '-' ??'',
                                        'garment_photo'      => json_decode($orderlItemsDetail->item->garment_photo) ?? "",
                                        'garment_video'      => json_decode($orderlItemsDetail->item->garment_video) ?? "",
                                        'garment_audio'      => json_decode($orderlItemsDetail->item->garment_audio) ?? "",
                                        'current_status'     => $this->apiMaskedServices->getOrderStaus($orderlItemsDetail->item_current_status)?? "",
                                        'pattern_cutter_name'=> $orderlItemsDetail->item->getUserpatternCutterDetail->name ??'',
                                        'tailor_name'        => $orderlItemsDetail->item->getTailor->name ??'',
                                    ];
                #Create notification and History of those items which are requested from trial to Inhouse
                $this->notificationHistoryServices->requestedByTrail($orderlItemsDetail->order_id,$orderlItemsDetail->item_id);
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
            $this->logServices->createErrorLog("Get order item from inhouse requested for trail -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get trail Confirm item From inhouse
     * @param search
     * @return response
     */
    public function getConfirmItemFromInhouse(Request $request)
    {
        try{
            $getOrderQuery = $this->orderItemStatus->select('order_item_statuses.customer_id')->whereNotNull('order_item_statuses.customer_id')->whereIn('trail_status',[1,2,3])->latest();
            $search = $request->search;
            if($search){
                $getOrderQuery->join('customers','customers.id','=','order_item_statuses.customer_id')->where(function($getOrderQuery) use($search){
                    $getOrderQuery->where('customers.name','like',"%{$search}%")
                                  ->orWhere('customers.customer_id','like',"%{$search}%")
                                  ->orWhere('customers.contact','like',"%{$search}%");
                });
            }
            $getOrderQuery = $getOrderQuery->groupBy('order_item_statuses.customer_id');
            $orderDetails = $getOrderQuery->paginate($request->per_page,['*'],'page',$request->page_no);
            $orderItemDetail = [];
            foreach($orderDetails as $orderlItemsDetail)
            {
                
                $orderItemDetail[] = [
                                        'id'          => $orderlItemsDetail->customer_id ??'',
                                        'customer_id' => $orderlItemsDetail->customer->customer_id ??'',
                                        'name'        => $orderlItemsDetail->customer->name ??'',
                                        'avtar'       => $orderlItemsDetail->customer->avtar ??'',
                                     ];
            }
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Trail Request List.', 
                                        'data'               => $orderItemDetail,
                                        'total_customer'     => $orderDetails->total(),
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get order item confirm from inhouse requested for trail -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get item received for trail from inhouse
     * @param
     * @return item order wise
     */
    public function getItemReceivedForTrailFromInhouse($customerId)
    {
        try{
            $getOrderLists = $this->orderItemStatus->select('order_id','id')->where('customer_id',$customerId)->whereIn('trail_status',[1,2,3])->groupBy('order_id')->get();
            
            $customerOrderList = [];
            if(count($getOrderLists)){

                $orderDetails = [];
                foreach($getOrderLists as $getOrderList){
                    #Get Order detail
                    $getOrderDetails = $this->order->whereId($getOrderList->order_id)->first();

                    #Get total delivered Items
                    $totalDeliveredItems = $this->orderItemStatus->where(['order_id'=>$getOrderList->order_id,'billing_status'=>2,'item_current_status'=>0])->count();
                    
                    #Get garment details
                    $getGarmentDetails = $this->orderDetail->select(DB::Raw('Count(id) as total_garment'),'garment_type')->where('order_id',$getOrderList->order_id)->groupBy('garment_type')->get();
                    
                    $garmentDetails = [];
                    if(count($getGarmentDetails)){

                        foreach($getGarmentDetails as $getGarment){
                            $garmentDetails[] = [
                                                    'name'  =>$getGarment->getGarments->name ??'Garment Name' ,
                                                    'total' =>$getGarment->total_garment ?? 0,
                                                ];
                        }
                    }

                    if(!empty($getOrderDetails)){
                        $orderDetails = [
                                            'id'            => $getOrderDetails->id ??'',
                                            'order_no'      => $getOrderDetails->order_no ??'',
                                            'total_item'    => $getOrderDetails->total_item ??'',
                                            'item_left'     => $getOrderDetails->total_item - $totalDeliveredItems ?? 0,
                                            'salesman'      => ($getOrderDetails->order_add_from == 1) ? $getOrderDetails->salesman->name : "-" ??"",
                                            'delivery_date' => $getOrderDetails->delivery_date ??'',
                                            'order_date'    => Carbon::parse($getOrderDetails->created_at)->format('Y-m-d')??'',
                                            'garment'       => $garmentDetails
                                        ];
                    }

                    #Get order item status details
                    $orderDetailStatus = $this->orderItemStatus->where('order_id',$getOrderList->order_id)->whereIn('trail_status',[1,2,3])->get();
                    $orderItemDetail = [];
                    foreach($orderDetailStatus as $orderDetailStatusDetail){
                        $aproveStatus = [
                                            1 => 'Request to Inhouse',
                                            2 => 'Approved by Inhouse',
                                            3 => 'Received',
                                        ]; 


                        $orderItemDetail[] = [
                                               'id'                 =>  $orderDetailStatusDetail->id ??'',
                                               'item_name'          => $orderDetailStatusDetail->item->getGarments->name ??'',
                                               'tailor_name'        => $orderDetailStatusDetail->item->getTailor->name ??'',
                                               'mfid'               => ($orderDetailStatusDetail->item->inventory_id) ? $orderDetailStatusDetail->item->getInventory->mfid : '-' ??'',
                                               'garment_photo'      => json_decode($orderDetailStatusDetail->item->garment_photo) ?? "",
                                               'garment_video'      => json_decode($orderDetailStatusDetail->item->garment_video) ?? "",
                                               'fabric_image'       => ($orderDetailStatusDetail->item->inventory_id)? json_decode($orderDetailStatusDetail->item->getInventory->images):json_decode($orderDetailStatusDetail->item->fabric_image) ?? "",
                                               'received_status'    =>  $aproveStatus[$orderDetailStatusDetail->trail_status]  ?? "",
                                               'item_no'            => $orderDetailStatusDetail->item->item_no ??'',
                                               'qc_audio'           => $orderDetailStatusDetail->item->qc_audio ??'',
                                               'qc_images'          => json_decode($orderDetailStatusDetail->item->qc_images) ??'',
                                               'pattern_cutter_name'=> $orderDetailStatusDetail->item->getUserpatternCutterDetail->name ??'',
                                             ];
                    }

                    $orderItemDetail;
                    $customerOrderList[] = ['order_detail'=>$orderDetails,'item_details'=>$orderItemDetail];
                }

            }
            
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Item received for trail.', 
                                        'data'               => $customerOrderList,
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get item received for trail from inhouse function -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    } 
    
    /**
     * @method Receive item from inhouse in trail
     * @param item Qr Code
     * @return
     */
    public function receivedItemSentFromInhouseForTrail($itemQrCode)
    {
        try{
           #$getItemDetails = $this->orderItemStatus->where(['item_qr'=>$itemQrCode,'trail_status'=>2])->first();
            $getItemDetails = $this->orderItemStatus->where(['item_qr'=>$itemQrCode])->first();
            if(!empty($getItemDetails)){
                if($getItemDetails->trail_status == 2){
                    $getItemDetails->update([
                                            'inhouse_status'      =>6,
                                            'trail_status'        =>3,
                                            'item_current_status' =>9,
                                            'trail_received_date' =>$this->apiMaskedServices->getCurrentDate() ??'',
                                        ]);
                    
                    #Create notification and history when trial recieves confirm items by inhouse
                    $this->notificationHistoryServices->receivedByTrail($getItemDetails->order_id,$getItemDetails->item_id);

                    return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Item received successfully.', 
                                        ],$this->success_code);
                }elseif($getItemDetails->trail_status > 2){
                    return response()->json([
                                                'status_code'        => $this->success_code,
                                                'status'             => $this->success,
                                                'message'            => 'Item already received.', 
                                            ],$this->success_code);
                }else{
                    return response()->json([
                                                'status_code'  => $this->error_code,
                                                'status'       => $this->error,
                                                'message'      => 'Item is not approved from inhouse.', 
                                            ],$this->error_code);
                }
                
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Item details not found.', 
                                        ],$this->error_code);
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Receive item from inhouse in trail function -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get item detail for delivery on scan qr from trail
     * @param item Qr Code
     * @return item details 
     */
    public function scanItemQrToGetDetailForDeliveryFromTrail($itemQrCode)
    {
        try{
            #$getItemDetails = $this->orderItemStatus->where(['item_qr'=>$itemQrCode,'trail_status'=>3])->first();
            $getItemDetails = $this->orderItemStatus->where(['item_qr'=>$itemQrCode])->first();
            if(!empty($getItemDetails)){
         
                if($getItemDetails->trail_status == 3){
                    $orderItemDetail =  [
                                            'id'                 =>  $getItemDetails->id ??'',
                                            'item_name'          => $getItemDetails->item->getGarments->name ??'',
                                            'tailor_name'        => $getItemDetails->item->getTailor->name ??'',
                                            'mfid'               => ($getItemDetails->item->inventory_id) ? $getItemDetails->item->getInventory->mfid : '-' ??'',
                                            'garment_photo'      => json_decode($getItemDetails->item->garment_photo) ?? "",
                                            'garment_video'      => json_decode($getItemDetails->item->garment_video) ?? "",
                                            'fabric_image'       => ($getItemDetails->item->inventory_id)? json_decode($getItemDetails->item->getInventory->images) : json_decode($getItemDetails->item->fabric_image) ?? "",
                                            'delivery_date'      => $getItemDetails->item->delivery_date ?? "",
                                            #'received_status'    => ($getItemDetails->trail_status == 2) ? 1 :0 ?? "",
                                            'item_no'            => $getItemDetails->item->item_no ??'',
                                        ];
                    return response()->json([
                                                'status_code'        => $this->success_code,
                                                'status'             => $this->success,
                                                'message'            => 'Item detail fetched successfully.', 
                                                'data'               => $orderItemDetail,
                                            ],$this->success_code);
                }elseif($getItemDetails->trail_status > 3){
                    if($getItemDetails->trail_status == 4){
                        return response()->json([
                                                    'status_code'        => $this->success_code,
                                                    'status'             => $this->success,
                                                    'message'            => 'Order item is sent for alteration.', 
                                                ],$this->success_code);
                    }elseif($getItemDetails->trail_status == 5){
                        return response()->json([
                                                    'status_code'        => $this->success_code,
                                                    'status'             => $this->success,
                                                    'message'            => 'Order item is received form alteration.', 
                                                ],$this->success_code);
                    }elseif($getItemDetails->trail_status == 6){
                        return response()->json([
                                                    'status_code'        => $this->success_code,
                                                    'status'             => $this->success,
                                                    'message'            => 'Order item is requested for delivery.', 
                                                ],$this->success_code);
                    }elseif($getItemDetails->trail_status == 7){
                        return response()->json([
                                                    'status_code'        => $this->success_code,
                                                    'status'             => $this->success,
                                                    'message'            => 'Order item is sent for delivery', 
                                                ],$this->success_code);
                    }
                    
                }else{
                    return response()->json([
                                                'status_code'  => $this->error_code,
                                                'status'       => $this->error,
                                                'message'      => 'Item is not received for trail from inhouse.', 
                                            ],$this->error_code);
                }
                
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Item details not found.', 
                                        ],$this->error_code);
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get item detail for delivery on scan qr from trail function -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /** 
     * @method Send item for delivery from trail App 
     * @param item id
     * @return response
     */
    public function sendItemForDeliveryFromTrail($itemStatusId)
    {
        try{
            #trail_status 3 means received from inhouse and 5 for received from alteration
            $getItemDetails = $this->orderItemStatus->whereId($itemStatusId)->whereIn('trail_status',[3,5])->first();
            if(!empty($getItemDetails)){
                $getItemDetails->update(['trail_status' => 6,'delivery_status' => 4,'delivery_assign_date' => $this->apiMaskedServices->getCurrentDate() ??'']);
                
                #create notification and history when trail assigns item for delivery
                $this->notificationHistoryServices->assignForDeliveryByTrail($getItemDetails->order_id,$getItemDetails->item_id);
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Item requested for delivery successfully.', 
                                        ],$this->success_code);                        
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Item is not available for delivery.', 
                                        ],$this->error_code);
            }

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Send item for delivery function -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get item list send for delivery from trail
     * @param pagination ,search,etc
     * @return 
     */
    public function getItemListSendForDelivery(Request $request)
    {
        try{
            $getItemSendForDeliveryQuery = $this->orderItemStatus->select('order_item_statuses.id','order_item_statuses.created_at','order_item_statuses.customer_id','order_item_statuses.item_id')->whereIn('trail_status',[6])->latest();
                $serachKey = $request->search;
                if($serachKey){
                    $getItemSendForDeliveryQuery->join('customers','customers.id','=','order_item_statuses.customer_id')->where(function($getItemSendForDeliveryQuery)  use($serachKey){
                          $getItemSendForDeliveryQuery->where('customers.contact','like','%' . $serachKey . '%')
                                        ->orWhere('customers.customer_id','like','%' . $serachKey . '%')
                                        ->orWhere('customers.name','like','%' . $serachKey . '%');
                    });
                }
                $getItemSendForDeliveryQuery = $getItemSendForDeliveryQuery->paginate($request->per_page ?? 10,['*'],'page',$request->page_no ?? 1);

            $orderItemDetail = [];
            foreach($getItemSendForDeliveryQuery as $getItemSendForDelivery){
                $orderItemDetail[] = [
                                        'id'                 =>  $getItemSendForDelivery->id ??'',
                                        'item_name'          =>  $getItemSendForDelivery->item->getGarments->name ??'',
                                        'tailor_name'        => $getItemSendForDelivery->item->getTailor->name ??'',
                                        'mfid'               => ($getItemSendForDelivery->item->inventory_id) ? $getItemSendForDelivery->item->getInventory->mfid : '-' ??'',
                                        'garment_photo'      => json_decode($getItemSendForDelivery->item->garment_photo) ?? "",
                                        'garment_video'      => json_decode($getItemSendForDelivery->item->garment_video) ?? "",
                                        'fabric_image'       => ($getItemSendForDelivery->item->inventory_id)?json_decode($getItemSendForDelivery->item->getInventory->images):json_decode($getItemSendForDelivery->item->fabric_image) ?? "",
                                        'received_status'    => ($getItemSendForDelivery->trail_status == 7) ? 1 :0 ?? "",
                                        'item_no'            => $getItemSendForDelivery->item->item_no ??'',
                                     ];
            }
           
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Delivery item list.', 
                                        'data'               => $orderItemDetail,
                                    ],$this->success_code);                        
            
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get item send for delivery from trail function -".$e->getMessage().'---'.$e->getLine()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Pull back item send for delivery from trail if not received 
     * @param item status id
     * @return 
     */
    public function pullBackFromDelivery($itemStatusId)
    {
        try{
            $getItemDetails = $this->orderItemStatus->whereId($itemStatusId)->where('trail_status',6)->first();
            if(!empty($getItemDetails)){
                    $getItemDetails->update(['trail_status' => 3,'delivery_status' => 0]);
                    return response()->json([
                                                'status_code'        => $this->success_code,
                                                'status'             => $this->success,
                                                'message'            => 'Item pull back successfully.', 
                                            ],$this->success_code);                        
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Item can not pull back.', 
                                        ],$this->error_code);
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Pull back item from delivery in trail function -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get Alteration list
     * @param 
     * @return return response
     */
    public function getAlterationList(Request $request)
    {
        try{
                $altrationItemsQuery = $this->orderItemStatus->with(['ordersdetail','item'])->whereIn('trail_status',[4,5])->latest();
                // $altrationItemsQuery = $this->orderDetail->with(['getOrder', 'getGarments', 'getInventory', 'getAltrationAssignTo','getOrderDetailStatus'])
                //                                          ->whereNotNull('altration_assign_to')
                //                                          ->orderBy('alteration_assign_date', 'asc');
                //                                          #->latest();

                $serachKey = $request->search;
                if ($serachKey) {   
                    $altrationItemsQuery->whereHas('ordersdetail.customer', function($query) use ($serachKey) {
                        $query->where('contact', 'like', '%' . $serachKey . '%')
                            ->orWhere('customer_id', 'like', '%' . $serachKey . '%')
                            ->orWhere('name', 'like', '%' . $serachKey . '%');
                    });
                }

                $altrationItems = $altrationItemsQuery->paginate($request->per_page ?? 10, ['*'], 'page', $request->page_no ?? 1);

                $altrationList = $altrationItems->map(function($altrationItem) {
                    return [
                                'id'                   => $altrationItem->item->id ?? '',
                                'item_status_id'       => $altrationItem->id ?? '',
                                'order_no'             => $altrationItem->ordersdetail->order_no ?? '',
                                'item_name'            => $altrationItem->item->getGarments->name ??'',
                                'alteration_assign_to' => $altrationItem->item->getAltrationAssignTo->name ?? '',
                                'customer_name'        => $altrationItem->ordersdetail->customer->name.' | '.$altrationItem->ordersdetail->customer->customer_id ?? '',
                                'received_status'      => ($altrationItem->trail_status == 5)? "1" :"0" ??'',
                                'item_no'              => $altrationItem->item->item_no ??'',
                                'delivery_date'        => $altrationItem->item->delivery_date ??'',
                                'receiving_date'       => $altrationItem->item->booking_date ??'',
                                'salesman_name'       => $altrationItem->salesman->name ??'',
                                'fabric_image'       => ($altrationItem->item->inventory_id)?json_decode($altrationItem->item->getInventory->images):json_decode($altrationItem->item->fabric_image) ?? "",
                                'garment_image'       => json_decode($altrationItem->item->garment_photo) ?? "",
                            ];      
                });
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Altration List Fetched Successfully.', 
                                            'data'               => $altrationList,
                                        ],$this->success_code);                        
            
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get altration list in trail function -".$e->getMessage().''.$e->getLine()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get Item detail for altration
     * @param item qr code
     * @return response
     */
    public function getAltrationDetail($ItemQrCode)
    {
        try{
            $getItemDetails = $this->orderItemStatus->where('item_qr',$ItemQrCode)->first();
                if(!empty($getItemDetails)){
                    if($getItemDetails->trail_status == 3){
                        $orderDetails =  [
                                            'id'                 =>  $getItemDetails->id ??'',
                                            'item_id'            =>  $getItemDetails->item_id ??'',
                                            'customer_no'        =>  $getItemDetails->customer->customer_id ??'',
                                            'item_name'          => $getItemDetails->item->getGarments->name ??'',
                                            'garment_photo'      => json_decode($getItemDetails->item->garment_photo) ?? "",
                                            'garment_video'      => json_decode($getItemDetails->item->garment_video) ?? "",
                                            'fabric_image'       => json_decode($getItemDetails->item->fabric_image) ?? "",
                                            'item_no'            => $getItemDetails->item->item_no ??'',
                                            'order_no'           => $getItemDetails->ordersdetail->order_no ??'',
                                        ];
                        $getAlterMan = $this->user->where('role_id',11)->get();
                        $altermanData = [];
                        if(count($getAlterMan)){
                            $altermanData = $getAlterMan->map(function($alterMan){
                                $getAlterDetails = $this->orderDetail->where('altration_assign_to',$alterMan->id)->get();

                                return [
                                        'id'     => $alterMan->id ??'',   
                                        'name'   => $alterMan->name ??'',
                                        'count'  => count($getAlterDetails) ??'', 
                                       ];
                            });
                        }
                        
                        return response()->json([
                                                    'status_code'        => $this->success_code,
                                                    'status'             => $this->success,
                                                    'message'            => 'Item  Details Fetched Successfully.', 
                                                    'data'               => $orderDetails,
                                                    'alter_man_list'     => $altermanData,
                                                    'customer_name'      => $getItemDetails->customer->name ??'',
                                                    'customer_no'        => $getItemDetails->customer->customer_id ??'',
                                                    'type'               => 1, #type 1 means show detail page on first scan
                                                ],$this->success_code);
                    }else if($getItemDetails->trail_status == 4){
                        
                        #received from alteration when factory head set alter amount
                        if($getItemDetails->item->altration_amount > 0){

                            #If trail status is 4 then received it from trail on scan qr
                            $getItemDetails->update(['trail_status' => 5]);
                            
                            #Credit alterman amount.
                            $incentiveDetails = [
                                                    'slug'                  => $this->slugServices->smallSlug() ??'',
                                                    'type'                  => 3 ??'', #Alteration
                                                    'order_type'            => 1 ??'', #Noraml Order
                                                    'beneficiary_id'        => $getItemDetails->item->altration_assign_to ??'',
                                                    'order_id'              => $getItemDetails->item->order_id ??'',
                                                    'order_detail_id'       => $getItemDetails->item->id ??'',
                                                    'comment'               => "Alteration fee" ??'',
                                                    'transaction_type'      => 1 ??'', #Credit
                                                    'status'                => 1 ??'', #Pending
                                                    'amount'                => $getItemDetails->item->altration_amount ?? 0, 
                                                    'added_by'              => $getItemDetails->item->altration_assign_by ??'',
                                                ];
                            $this->incentive->create($incentiveDetails);

                            #Update received date from alterman 
                            $this->orderDetail->whereId($getItemDetails->item_id)->update(['received_from_alteration'=>Carbon::now()]);
                            
                            #Update Alter man Total Balance
                            $getAltermanDetails = $this->user->whereId($getItemDetails->item->altration_assign_to)->first();
                            $totalAltermanBalance = $getAltermanDetails->balance + $getItemDetails->item->altration_amount ??"";
                            $getAltermanDetails->update(['balance'=>$totalAltermanBalance]);
                            
                            return response()->json([
                                                        'status_code'        => $this->success_code,
                                                        'status'             => $this->success,
                                                        'message'            => 'Item Received From Alteration.', 
                                                        'type'               => 2, #type 2 means show alteration list page on 2 scan
                                                    ],$this->success_code);
                        }else{
                            return response()->json([
                                                        'status_code'        => $this->success_code,
                                                        'status'             => $this->success,
                                                        'message'            => 'Please set alteration fee.', 
                                                        'type'               => 2, #type 2 means show alteration list page on 2 scan
                                                    ],$this->success_code);
                        }
                        
                    }elseif($getItemDetails->trail_status < 3){
                        return response()->json([
                                                    'status_code'        => $this->success_code,
                                                    'status'             => $this->success,
                                                    'message'            => 'Item is not received from inhouse.', 
                                                    'type'               => 2, #type 2 means show alteration list page on 2 scan
                                                ],$this->success_code);
                    }else{
                        return response()->json([
                                                    'status_code'        => $this->success_code,
                                                    'status'             => $this->success,
                                                    'message'            => 'Item sent for delivery.', 
                                                    'type'               => 2, #type 2 means show alteration list page on 2 scan
                                                ],$this->success_code);
                    }
                                            
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Item Not Found.', 
                                            'type'         => 2, #type 2 means show alteration list page on 2 scan
                                        ],$this->error_code);
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get item detail for altration in trail function -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Assign item for alteration
     * @param alter nam id and item id
     * @return
     */
    public function assignForAltration(Request $request)
    {
        try{
            $getOrderDetail = $this->orderDetail->whereId($request->item_id)->first();
            if(!empty($getOrderDetail)){
                if($request->alterman_id){
                    $getOrderDetail->update([
                                                'altration_assign_to'           => $request->alterman_id ??'',
                                                'altration_assign_by'           => $this->apiMaskedServices->userId() ??'',
                                                'alteration_assign_date'        => Carbon::now()->format('Y-m-d') ??'',
                                                'receiving_from_alteration_date'=> $request->receiving_from_alteration ??'',
                                                'receive_status_from_alteration'=> 0 ??'',
                                                'alteration_audio'              => $request->alteration_audio ??Null,
                                                'alteration_images'             => $request->alteration_images ??Null,
                                            ]);
                    #Set trail status send to 4 for alteration 
                    $this->orderItemStatus->where(['order_id'=>$getOrderDetail->order_id,'item_id'=>$getOrderDetail->id])->update(['trail_status'=>4]);
                    
                    #Create Alteration history
                    $this->alterationHistory->create([
                                                        'alterman_id'                    => $request->alterman_id ??'',
                                                        'order_id'                       => $getOrderDetail->order_id ??'',
                                                        'item_id'                        => $getOrderDetail->id ??'',
                                                        'customer_id'                    => $getOrderDetail->getOrder->customer_id ??'',
                                                        'description'                    => "Assign For Alteration" ??'',
                                                        'altration_amount'               => 0 ??'',
                                                        'alteration_assign_date'         => Carbon::now()->format('Y-m-d') ??'',
                                                        'receiving_from_alteration_date' => $request->receiving_from_alteration ??'',
                                                        'alteration_images'              => $request->alteration_audio ?? Null,
                                                        'alteration_audio'               => $request->alteration_audio ?? Null,
                                                     ]);
                    
                    #create notification and history when trial assigns item to alter man
                    $this->notificationHistoryServices->assignAltermandByTrail($getOrderDetail->order_id,$getOrderDetail->id);

                    return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Item assign for alteration.', 
                                        ],$this->success_code);
                }else{
                    return response()->json([
                                                'status_code'  => $this->error_code,
                                                'status'       => $this->error,
                                                'message'      => 'Please select alter man.', 
                                            ],$this->error_code);
                }
                
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Item Detail Not Found.', 
                                        ],$this->error_code);
            }

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Assign item for alteration in trail function -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get alter man list
     * @param 
     * @return list
     */
    public function getAlterManList()
    {
        try{
            $getAlterMan = $this->user->where('role_id',11)->get();
            if(count($getAlterMan)){
                $altermanData = $getAlterMan->map(function($alterMan){
                    return [
                            'id'     => $alterMan->id ??'',   
                            'name'   => $alterMan->name ??'',
                           ];
                });
                
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Alter man list.',
                                            'data'               => $altermanData, 
                                        ],$this->success_code);
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'No Alter man Found.', 
                                        ],$this->error_code);
            }
            

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Alter man List in trail function -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Pullback in Alteration(1 for Reassign alteration or 2 for send for delivery)
     * @param alterman Id and staus
     * @return response
     */
    public function pullBackFromAlteration(Request $request)
    { 
        try{
            if($request->status == 2){
                #$getItemDetails = $this->orderItemStatus->where('item_id',$itemStatusId)->where('trail_status',4)->first();
                $getItemDetails = $this->orderItemStatus->where('item_id',$request->item_id)->first();
                if(!empty($getItemDetails)){
                        $getItemDetails->update(['trail_status' => 6,'delivery_status' => 4]);
                        return response()->json([
                                                    'status_code'        => $this->success_code,
                                                    'status'             => $this->success,
                                                    'message'            => 'Item requested for delivery successfully.', 
                                                ],$this->success_code);                        
                }else{
                    return response()->json([
                                                'status_code'  => $this->error_code,
                                                'status'       => $this->error,
                                                'message'      => 'Item is not available for delivery.', 
                                            ],$this->error_code);
                }
            }else{
                $getOrderDetail = $this->orderDetail->whereId($request->item_id)->first();
                if(!empty($getOrderDetail)){
                    #Update alerman for alteration
                    $this->orderDetail->whereId($request->item_id)->update([
                                                                                'altration_assign_to'           => $request->alterman_id ??'',
                                                                                'altration_assign_by'           => $this->apiMaskedServices->userId() ??'',
                                                                                'alteration_assign_date'        => Carbon::now()->format('Y-m-d') ??'',
                                                                                'receive_status_from_alteration'=> 0 ??'',
                                                                            ]);
                    
                    #Create Alteration history on reassign alterman
                    $this->alterationHistory->create([
                                                        'alterman_id'                    => $request->alterman_id ??'',
                                                        'order_id'                       => $getOrderDetail->order_id ??'',
                                                        'item_id'                        => $getOrderDetail->id ??'',
                                                        'customer_id'                    => $getOrderDetail->getOrder->customer_id ??'',
                                                        'description'                    => "Re-assign For Alteration" ??'',
                                                        'altration_amount'               => 0 ??'',
                                                        'alteration_assign_date'         => Carbon::now()->format('Y-m-d') ??'',
                                                        'receiving_from_alteration_date' => $getOrderDetail->receiving_from_alteration_date ??'',
                                                        'added_by'                       => $this->apiMaskedServices->userId() ??'',
                                                    ]);

                    return response()->json([
                                                'status_code'        => $this->success_code,
                                                'status'             => $this->success,
                                                'message'            => 'Item reassign for alter successfully.', 
                                            ],$this->success_code);  
                }else{
                    return response()->json([
                                                'status_code'  => $this->error_code,
                                                'status'       => $this->error,
                                                'message'      => 'Alter man not available.', 
                                            ],$this->error_code);
                }
        
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Pull back from alteration in trail function -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    
    /**
     * @method Send Request to inhouse for trail from trail app
     * @param item id
     * @return success response
     */
    public function SendRequestForTrail($item_id)
    {
        try{
            $getItemDetails = $this->orderItemStatus->where('item_id',$item_id)->first();
                if(!empty($getItemDetails)){
                        $getItemDetails->update(['inhouse_status' => 4,'trail_status' => 1,'trail_request_date' => $this->apiMaskedServices->getCurrentDate() ??'']);
                        return response()->json([
                                                    'status_code'        => $this->success_code,
                                                    'status'             => $this->success,
                                                    'message'            => 'Requested For Trail Successfully.', 
                                                ],$this->success_code);                        
                }else{
                    return response()->json([
                                                'status_code'  => $this->error_code,
                                                'status'       => $this->error,
                                                'message'      => 'Item is not available Trail.', 
                                            ],$this->error_code);
                }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Send request to inhouse for trail from trail app -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
} 
