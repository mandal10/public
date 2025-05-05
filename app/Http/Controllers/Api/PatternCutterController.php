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
use App\Models\Measurment;
use App\Models\MeasurmentDetail;
use App\Services\Notification_history;

class PatternCutterController extends Controller
{
   use StatusTrait;
    
    #Bind the log services
    protected $logServices;
    
    #Bind the Model Order
    protected $order;
    
    #Bind Model measurment
    protected $measurment;
    
    #Bind Model MeasurmentDetail
    protected $measurmentDetail;

    #Bind the Model OrderDetail
    protected $orderDetail;

    #Bind the ApiMaskedServices 
    protected $apiMaskedServices;
    
    #Bind model OrderItemStatus 
    protected $orderItemStatus;
    
    #Bind notificationHistory Services
    protected $notificationHistory;

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices, Order $order, OrderDetail $orderDetail,OrderItemStatus $orderItemStatus, ApiMaskedServices $apiMaskedServices,Measurment $measurment,MeasurmentDetail $measurmentDetail,Notification_history $notificationHistory)
    {
        $this->order                = $order;
        $this->logServices          = $logServices;
        $this->orderDetail          = $orderDetail;
        $this->measurment           = $measurment;
        $this->measurmentDetail     = $measurmentDetail;
        $this->orderItemStatus      = $orderItemStatus;
        $this->apiMaskedServices    = $apiMaskedServices;
        $this->notificationHistory  = $notificationHistory;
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
                $orderlQuery = $this->orderItemStatus->select('order_item_statuses.id','order_item_statuses.created_at','order_item_statuses.customer_id','order_item_statuses.item_id','order_item_statuses.order_id','order_item_statuses.pattern_cutter_status','order_item_statuses.trims_status')->join('order_details','order_details.id','=','order_item_statuses.item_id')->where('order_details.pattern_cutter_assign_to',$this->apiMaskedServices->userId())->whereIn('order_item_statuses.pattern_cutter_status',[1,2,3])->orderBy('order_details.delivery_date','asc');
            }else{
                $orderlQuery = $this->orderItemStatus->select('order_item_statuses.id','order_item_statuses.created_at','order_item_statuses.customer_id','order_item_statuses.item_id','order_item_statuses.order_id','order_item_statuses.pattern_cutter_status','order_item_statuses.trims_status')->join('order_details','order_details.id','=','order_item_statuses.item_id')->where('order_details.pattern_cutter_assign_to',$this->apiMaskedServices->userId())->where('order_item_statuses.pattern_cutter_status',4)->orderBy('order_details.delivery_date','asc');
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
                                        'item_no'            => $orderlItemsDetail->item->item_no ??'',
                                        'images'             => ($orderlItemsDetail->item->inventory_id) ? json_decode($orderlItemsDetail->item->getInventory->images) : json_decode($orderlItemsDetail->item->fabric_image) ??'',
                                        'item_name'          => ($orderlItemsDetail->item->inventory_id) ? $orderlItemsDetail->item->getGarments->name: $orderlItemsDetail->item->getGarments->name ??'',
                                        'customer_no'        => $orderlItemsDetail->customer->customer_id ??'',
                                        'embroidery'         => ($orderlItemsDetail->item->embroidery_amount == 0) ? "No" : "Yes" ??'',
                                        'mfid'               => ($orderlItemsDetail->item->inventory_id) ? $orderlItemsDetail->item->getInventory->mfid : '-' ??'',
                                        'delivery_date'      => $orderlItemsDetail->item->delivery_date ??'',
                                        'salesman_name'      => ($orderlItemsDetail->item->getOrder->order_add_from == 1)  ? $orderlItemsDetail->item->getUserDetails->name : '-' ??'',
                                        'order_by'           => ($orderlItemsDetail->item->getOrder->order_add_from == 1)  ? $orderlItemsDetail->item->getUserDetails->name." | Salesman" : $orderlItemsDetail->item->getUserDetails->name." | Measurment" ??'',
                                        'received_status'    => ($orderlItemsDetail->pattern_cutter_status == 2 || $orderlItemsDetail->pattern_cutter_status == 3) ?"Received": "" ??'',
                                        
                                    ];
            }
         
            return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Item List Fetched Successfully.', 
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
    
    /**
     * @method Update item receive to pattern Cutter
     * @param  order item status id
     * @return response
     */
    public function updateReceivedStatus($orderItemStatusQrCode)
    {
        try{
            $getOrderItemStatus = $this->orderItemStatus->select('order_item_statuses.id','order_item_statuses.item_id','order_item_statuses.order_id','order_item_statuses.customer_id','order_item_statuses.pattern_cutter_status','order_details.pattern_cutter_assign_to')->join('order_details','order_details.id','=','order_item_statuses.item_id')->where(['order_item_statuses.item_qr'=>$orderItemStatusQrCode,'order_details.pattern_cutter_assign_to'=>$this->apiMaskedServices->userId()])->first();
            
            
            if($getOrderItemStatus){
                if($getOrderItemStatus->pattern_cutter_status == 4){
                    return response()->json([
                                                'status_code'   => $this->error_code,
                                                'status'        => $this->error,
                                                'type'          => 1,
                                                'message'       => 'Item Already Received By Trims.', 
                                            ],$this->error_code);
                }else if($getOrderItemStatus->pattern_cutter_status == 1){
                    $updateDetails = [
                                        'fabric_collector_status'      =>4 ??'',
                                        'pattern_cutter_status'        =>2 ??'',
                                        'item_current_status'          =>4 ??'',
                                        'pattern_cutter_received_date' => $this->apiMaskedServices->getCurrentDate() ??'',
                                    ];
                    $this->orderItemStatus->whereId($getOrderItemStatus->id)->update($updateDetails);
                    $this->orderDetail->whereId($getOrderItemStatus->item_id)->update(['status'=>4]);
                    
                    #Create notification for fabric collector item received
                    $this->notificationHistory->receivedByPatternCutter($getOrderItemStatus->order_id,$getOrderItemStatus->item_id);

                    return response()->json([
                                                'status_code'   => $this->success_code,
                                                'status'        => $this->success,
                                                'type'          => 1,
                                                'message'       => 'Item Received Successfully.', 
                                            ],$this->success_code);

                }else{

                    $generalInformation = [
                                                'id'                => $getOrderItemStatus->id ??"",
                                                'avtar'             => $getOrderItemStatus->customer->avtar ??"",
                                                'salesman_name'     => $getOrderItemStatus->item->getUserDetails->name ?? "",
                                                'salesman_contact'  => $getOrderItemStatus->item->getUserDetails->contact ?? "",
                                                'customer_no'       => $getOrderItemStatus->customer->customer_id ??"",
                                                'customer_name'     => $getOrderItemStatus->customer->name ??"",
                                                'physique_image'    => $getOrderItemStatus->customer->physique_image ??"",
                                            ];

                        $garmentInformation = [
                                                'article_no'      => $getOrderItemStatus->item->getInventory->article_no  ??"",
                                                'delivery_date'   => $getOrderItemStatus->item->delivery_date ?? "",
                                                'quality'         => $getOrderItemStatus->item->quality ?? "",
                                                'garment_photo'   => json_decode($getOrderItemStatus->item->garment_photo) ?? "",
                                                'garment_video'   => json_decode($getOrderItemStatus->item->garment_video) ?? "",
                                                'garment_audio'   => json_decode($getOrderItemStatus->item->garment_audio) ?? "",
                                                'fabric_image'    => ($getOrderItemStatus->ordersdetail->order_add_from == 2 ) ? json_decode($getOrderItemStatus->item->fabric_image): json_decode($getOrderItemStatus->item->getInventory->images) ?? "",
                                              ];

                        $measurmentBodyType = $this->measurment->select('file')->where(['customer_id'=>$getOrderItemStatus->customer_id,'value'=>1])->first();
                        $measurmentShoulder = $this->measurment->select('file')->where(['customer_id'=>$getOrderItemStatus->customer_id,'value'=>2])->first();
                        $measurmentImages = $this->measurment->select('file')->where(['customer_id'=>$getOrderItemStatus->customer_id,'value'=>3])->get();
                        $measurmentAudio = $this->measurment->select('file')->where(['customer_id'=>$getOrderItemStatus->customer_id,'value'=>4])->get();

                        $measurmentLengthDetails = $this->measurmentDetail->select('key','value')->where([
                                                                                                           'customer_id'      =>$getOrderItemStatus->customer_id,
                                                                                                           'measurement_type' =>1,
                                                                                                           'key'              =>$getOrderItemStatus->item->getGarments->name ??''
                                                                                                        ])->get();
                        $measurmentUpperBody = $this->measurmentDetail->select('key','value')->where(['customer_id'=>$getOrderItemStatus->customer_id,'measurement_type'=>2])->get();
                        $measurmentLowerBody = $this->measurmentDetail->select('key','value')->where(['customer_id'=>$getOrderItemStatus->customer_id,'measurement_type'=>3])->get();

                        $measurmentInformation = [
                                                    'length'       => $measurmentLengthDetails ??"",
                                                    'upper_body'   => $measurmentUpperBody ?? "",
                                                    'lower_body'   => $measurmentLowerBody ?? "",
                                                    'body_type'    => $measurmentBodyType ??"",
                                                    'shoulder'     => $measurmentShoulder ??"",
                                                    'audio'        => $measurmentAudio ??"",
                                                    'images'       => $measurmentImages ??"",
                                                    
                                                 ];
                        return response()->json([
                                                    'status_code'        => $this->success_code,
                                                    'status'             => $this->success,
                                                    'message'            => 'Order Item Detail Fetched Successfully.', 
                                                    'type'               => 2,
                                                    'generalInformation' => $generalInformation,
                                                    'garmentInformation' => $garmentInformation,
                                                    'measurmentInformation'=>$measurmentInformation
                                                ],$this->success_code);
                }

                
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Invalid QR Code.', 
                                        ],$this->error_code);
            }

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Update status i.e order item received to  Pattern Cutter -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method send Item To Trims From Pattern Cutter
     * @param order Item Status Id
     * @return response
     */
    public function assignItemToTrimsFromPatternCutter($orderItemStatusId)
    {
        try{
            $getOrderItemStatus = $this->orderItemStatus->whereId($orderItemStatusId)->first();
            if($getOrderItemStatus){
                $updateDetails = [
                                   'pattern_cutter_status'   =>3 ??'',
                                   'trims_status'            =>1 ??'',
                                   'trims_assign_date'       => $this->apiMaskedServices->getCurrentDate() ??'',
                                 ];
                $getOrderItemStatus->update($updateDetails);
                
                #Create notification to trim assign by pattern cutter
                $this->notificationHistory->assignToTrim($getOrderItemStatus->order_id,$getOrderItemStatus->item_id);

                return response()->json([
                                            'status_code'   => $this->success_code,
                                            'status'        => $this->success,
                                            'message'       => 'Item Assign For Trim Successfully.', 
                                            'mfid'          => ($getOrderItemStatus->item->inventory_id) ? $getOrderItemStatus->item->getInventory->mfid :"-"??'', 
                                        ],$this->success_code);
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'No Data Found.', 
                                        ],$this->error_code);
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Send Item To Trims From Pattern Cutter -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        } 
    }
    
    /**
     * @method Get Order item status detaisl(customer, slaesman, order)
     * @param order Item Status Id
     * @return response
     */
    public function getOrderItemStatusDetails($orderItemStatusQrCode)
    {
        try{
            $getOrderItemStatus = $this->orderItemStatus->where('item_qr',$orderItemStatusQrCode)->first();
            if($getOrderItemStatus){
                $generalInformation = [
                                        'id'                => $getOrderItemStatus->id ??"",
                                        'avtar'             => $getOrderItemStatus->customer->avtar ??"",
                                        'salesman_name'     => $getOrderItemStatus->item->getUserDetails->name ?? "",
                                        'salesman_contact'  => $getOrderItemStatus->item->getUserDetails->contact ?? "",
                                        'customer_no'       => $getOrderItemStatus->customer->customer_id ??"",
                                        'customer_name'     => $getOrderItemStatus->customer->name ??"",
                                        'physique_image'    => $getOrderItemStatus->customer->physique_image ??"",
                                      ];

                $garmentInformation = [
                                        'article_no'      => $getOrderItemStatus->item->getInventory->article_no  ??"",
                                        'delivery_date'   => $getOrderItemStatus->item->delivery_date ?? "",
                                        'quality'         => $getOrderItemStatus->item->quality ?? "",
                                        'garment_photo'   => json_decode($getOrderItemStatus->item->garment_photo) ?? "",
                                        'garment_video'   => json_decode($getOrderItemStatus->item->garment_video) ?? "",
                                        'garment_audio'   => json_decode($getOrderItemStatus->item->garment_audio) ?? "",
                                        'fabric_image'    => json_decode($getOrderItemStatus->item->fabric_image) ?? "",
                                      ];

                $measurmentBodyType = $this->measurment->select('file')->where(['customer_id'=>$getOrderItemStatus->customer_id,'value'=>1])->first();
                $measurmentShoulder = $this->measurment->select('file')->where(['customer_id'=>$getOrderItemStatus->customer_id,'value'=>2])->first();
                $measurmentImages = $this->measurment->select('file')->where(['customer_id'=>$getOrderItemStatus->customer_id,'value'=>3])->get();
                $measurmentAudio = $this->measurment->select('file')->where(['customer_id'=>$getOrderItemStatus->customer_id,'value'=>4])->get();

                $measurmentLengthDetails = $this->measurmentDetail->select('key','value')->where(['customer_id'=>$getOrderItemStatus->customer_id,'measurement_type'=>1,'key'=>$getOrderItemStatus->item->getGarments->name ??''])->get();
                $measurmentUpperBody = $this->measurmentDetail->select('key','value')->where(['customer_id'=>$getOrderItemStatus->customer_id,'measurement_type'=>2])->get();
                $measurmentLowerBody = $this->measurmentDetail->select('key','value')->where(['customer_id'=>$getOrderItemStatus->customer_id,'measurement_type'=>3])->get();

                $measurmentInformation = [
                                            'length'       => $measurmentLengthDetails ??"",
                                            'upper_body'   => $measurmentUpperBody ?? "",
                                            'lower_body'   => $measurmentLowerBody ?? "",
                                            'body_type'    => $measurmentBodyType ??"",
                                            'shoulder'     => $measurmentShoulder ??"",
                                            'audio'        => $measurmentAudio ??"",
                                            'images'       => $measurmentImages ??"",
                                            
                                        ];
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Order Item Detail Fetched Successfully.', 
                                            'generalInformation' => $generalInformation,
                                            'garmentInformation' => $garmentInformation,
                                            'measurmentInformation'=>$measurmentInformation
                                        ],$this->success_code);
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Invalid QR Code', 
                                        ],$this->error_code);
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Send Item To Trims From Pattern Cutter -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        } 
    }

}
