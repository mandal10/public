<?php 
namespace App\Services;

use Illuminate\Support\Facades\Auth;
use App\Models\Notification;
use App\Models\OrderHistory;
use App\Models\User;
use App\Services\LogServices;
use App\Models\Order;
use App\Models\OrderDetail;
use Carbon\Carbon;

class Notification_history{
  
    /**
     * @method Get User Details By  Id
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function getUserDetailsById($userId)
    {
        try{
            $getUserId = User::select('id','name')->whereId($userId)->first();
            if(!empty($getUserId)){
                return $getUserId;
            }else{
                LogServices::createErrorLog("Get User Details by Id Not Found In Notification & History"); 
            }
        }catch(\Throwable $e){
            LogServices::createErrorLog("Get User Details By Id In Notification History"); 
        } 
    }

    /**
     * @method Get User Details By Role Id
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function getUserDetails($roleId)
    {
        try{
            $getUserId = User::select('id','name')->where('role_id',$roleId)->first();
            if(!empty($getUserId)){
                return $getUserId;
            }else{
                LogServices::createErrorLog("Get User Details Not Found In Notification & History"); 
            }
        }catch(\Throwable $e){
            LogServices::createErrorLog("Get User Details In Notification History"); 
        } 
    }

    /**
     * @method Get order detail
     * @param order id 
     * @return response 
     */
    public static function getOrderDetails($orderId)
    {
        try{
            $getOrderDetails = Order::select('id','order_no','order_add_from','artical_no','added_by')->whereId($orderId)->first();
            if(!empty($getOrderDetails)){
                return $getOrderDetails;
            }else{
                LogServices::createErrorLog("Order Details Not Found In Notification & History"); 
            }
        }catch(\Throwable $e){
            LogServices::createErrorLog("Get Order Details In Notification History"); 
        } 
    }

    /**
     * @method Get order Item detail
     * @param order item id 
     * @return response 
     */
    public static function getOrderItemDetails($orderItemId)
    {
        try{
            $getOrderDetails = OrderDetail::select('id','order_id','artical_no','mfid','pattern_cutter_assign_to')->whereId($orderItemId)->first();
            if(!empty($getOrderDetails)){
                return $getOrderDetails;
            }else{
                LogServices::createErrorLog("Order Item Details Not Found In Notification & History"); 
            }
        }catch(\Throwable $e){
            LogServices::createErrorLog("Get Item Order Details In Notification History"); 
        } 
    }



    /**
     * @method order created and advance payment done
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function ordercreated($orderId)
    {
        try{
            $getOrderDetails = OrderDetail::where('order_id',$orderId)->get();
            if(count($getOrderDetails)){
                foreach($getOrderDetails as $getOrderDetail){
                    
                    #Create Order Notification For Inventory
                    Notification::create([
                                            'type'            => 2 ??"",
                                            'order_id'        => $orderId ??"",
                                            'order_item_id'   => $getOrderDetail->id ??"",
                                            'assign_to'       => self::getUserDetails(4)->id ??"", #Inventory Id
                                            'assign_by'       => Auth::guard('api')->user()->id,
                                            'description'     => "Payment Received For Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                        ]);

                    #Create Order Notification For Salesman
                    Notification::create([
                                            'type'            => 2 ??"",
                                            'order_id'        => $orderId ??"",
                                            'order_item_id'   => $orderItemId ??"",
                                            'assign_to'       => self::getUserDetails($getOrderDetails->added_by)->id ??"", #salesman Id
                                            'assign_by'       => Auth::guard('api')->user()->id,
                                            'description'     => "Payment Received For Order No Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                        ]);

                    #Create Order Notification For Factory Head
                    Notification::create([
                                            'type'            => 2 ??"",
                                            'order_id'        => $orderId ??"",
                                            'order_item_id'   => $orderItemId ??"",
                                            'assign_to'       => self::getUserDetails(5)->id ??"", #Factory Head Id
                                            'assign_by'       => Auth::guard('api')->user()->id,
                                            'description'     => "Payment Received For Order No Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                        ]);
                }
            }
            

        }catch(\Throwable $e){
            LogServices::createErrorLog("Create order notification and history".$e->getMessage()); 
        } 
    } 
    
    /**
     * @method On Generate qr by inventory send notification to Fabric collector
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function sendNotificationToFabricCollector($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification For Salesman
                Notification::create([
                                        'type'            => 2 ??"",
                                        'order_id'        => $orderId ??"",
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getUserDetails(4)->id ??"", #Fabric Colector Id
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Qr Code Generated By Inventory Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);

                OrderHistory::create([
                                    'order_id'      => $orderId ?? '',
                                    'item_id'       => $orderItemId ?? '',
                                    'user_id'       => Auth::guard('api')->user()->id,
                                    'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                    'description'   => 'Order Recieved By Inventory at '. Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    'assign_by'     => Auth::guard('api')->user()->id,
                ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Qr Code Generated by inventory send notification to Fabric collector"); 
        } 
    }

    /**
     * @method On Item Received By Fabric collector Send Notification To Inventory
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function receivedByFabricCollector($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification For Inventory
                Notification::create([
                                        'type'            => 2 ??"",
                                        'order_id'        => $orderId ??"",
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getUserDetails(15)->id ??"", #Inventory Id
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Item Received By Fabric Collector(".self::getUserDetails(15)->name.") Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Qr Code Generated by inventory send notification to Fabric collector"); 
        } 
    }

    /**
     * @method On Item Assign to Pattern Cutter by Fabric collector Send Notification To Pattern Cutter
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function assignToPatternCutter($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification For Pattern Cutter
                Notification::create([
                                        'type'            => 2 ??"",
                                        'order_id'        => $orderId ??"",
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getOrderItemDetails($orderItemId)->pattern_cutter_assign_to ??"",
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Item Assign to Pattern Cuter(".self::getUserDetailsById(self::getOrderItemDetails($orderItemId)->pattern_cutter_assign_to)->name.") Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Assign To Pattern Cuter"); 
        } 
    }
    
    /**
     * @method Item Received By Pattern Cutter Send Notification To Fabric Collector
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function receivedByPatternCutter($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification For Fabric
                Notification::create([
                                        'type'            => 2 ??"",
                                        'order_id'        => $orderId ??"",
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getUserDetails(4)->id ??"", #Fabric Colector Id
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Item Received By Pattern Cuter(".self::getUserDetailsById(self::getOrderItemDetails($orderItemId)->pattern_cutter_assign_to)->name.") Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Received By Pattern Cuter"); 
        } 
    }

    /**
     * @method Item Assign To Trim By Pattern Cutter Send Notification To Trim
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function assignToTrim($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification For Order
                Notification::create([
                                        'type'            => 2 ??"",
                                        'order_id'        => $orderId ??"",
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getUserDetails(9)->id ??"", #Trim Id
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Item Assign By (".self::getUserDetailsById(self::getOrderItemDetails($orderItemId)->pattern_cutter_assign_to)->name.") Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Assign To Trim By Pattern Cuter"); 
        } 
    }

    /**
     * @method Item Received By Pattern Cutter Send Notification To Fabric Collector
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function receivedByTrim($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification Pattern Cutter
                Notification::create([
                                        'type'            => 2 ??"",
                                        'order_id'        => $orderId ??"",
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getOrderItemDetails($orderItemId)->pattern_cutter_assign_to ??"", #Pattern Cutter Id
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Item Received By Trim(".self::getUserDetails(9)->name.") Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Received By Trim"); 
        } 
    }
    
    /**
     * @method Item Assign To Factory Head By Trim Send Notification To Factory Head
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function assignToFactoryHead($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification For Factory Head
                Notification::create([
                                        'type'            => 2 ??"",
                                        'order_id'        => $orderId ??"",
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getUserDetails(6)->id ??"", #Factory Head Id
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Item Assign By (".self::getUserDetails(9)->name.") Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Assign To Factory Head By Trim"); 
        } 
    }

    /**
     * @method Item Received By Factory Head Send Notification To Trim
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function receivedByFactoryHead($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification Trim
                Notification::create([
                                        'type'            => 2 ??"",
                                        'order_id'        => $orderId ??"",
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getUserDetails(9)->id ??"", #Trim Id
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Item Received By Factory Head(".self::getUserDetails(6)->name.") Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Received By Factory Head"); 
        } 
    }
    
    /**
     * @method Item Assign To Quality Check By Factory Head Send Notification To QC
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function assignToQualityCheck($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification For QC
                Notification::create([
                                        'type'            => 2 ??"",
                                        'order_id'        => $orderId ??"",
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getUserDetails(16)->id ??"", #qc Id
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Item Assign By (".self::getUserDetails(6)->name.") Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Assign To QC By Factory Head"); 
        } 
    }
    
    /**
     * @method Item Received By QC Send Notification To Factory Head
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function receivedByQualityCheck($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification Trim
                Notification::create([
                                        'type'            => 2 ??"",
                                        'order_id'        => $orderId ??"",
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getUserDetails(6)->id ??"", #Factory Head Id
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Item Received By Quality Check(".self::getUserDetails(16)->name.") Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Received By Quality Check"); 
        } 
    }
    
    
    /**
     * @method Item Assign To Quality Check By Factory Head Send Notification To QC
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function reassignToFactoryHeadByQualityCheck($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification For Factory Head
                Notification::create([
                                        'type'            => 2 ??"",
                                        'order_id'        => $orderId ??"",
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getUserDetails(6)->id ??"", #Factory Head Id
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Item Re-Assign By Quality Check(".self::getUserDetails(16)->name.") Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Re-Assign To Factory Head By Quality Check"); 
        } 
    }
    

    /**
     * @method Item Assign To Inhouse By Quality Check Send Notification To Inhouse
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function assignToInhouse($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification For Inhouse
                Notification::create([
                                        'type'            => 2 ??"",
                                        'order_id'        => $orderId ??"",
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getUserDetails(7)->id ??"", #Inhouse Id
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Item Assign By Quality Check(".self::getUserDetails(16)->name.") Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Assign To Inhouse By Quality Check"); 
        } 
    }
    

    /**
     * @method Item Received By Inhouse Send Notification To Quality Check
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function receivedByInhouse($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification Quality Check
                Notification::create([
                                        'type'            => 2 ??"",
                                        'order_id'        => $orderId ??"",
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getUserDetails(16)->id ??"", #Quality Check Id
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Item Received By Inhouse(".self::getUserDetails(7)->name.") Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Received By Inhouse"); 
        } 
    }
    

    /**
     * @method Requested By Trail Send Notification To Inhouse
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function requestedByTrail($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification For Inhouse
                Notification::create([
                                        'type'            => 2 ??"",
                                        'order_id'        => $orderId ??"",
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getUserDetails(7)->id ??"", #Inhouse Id
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Requested for trail By (".self::getUserDetails(8)->name.") Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Requested for trail By Trail"); 
        } 
    }

    /**
     * @method Requested approved By Inhouse ail Send Notification To Trail
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function requestedApprovedByInhouse($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification For Trail
                Notification::create([
                                        'type'            => 2 ??"",
                                        'order_id'        => $orderId ??"",
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getUserDetails(8)->id ??"", #Trail Id
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Request approved by Inhouse(".self::getUserDetails(7)->name.") Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Request Approved By Inhouse"); 
        } 
    }
    
    /**
     * @method Item Received By Trail Send Notification To Inhouse
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function receivedByTrail($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification For Inhouse
                Notification::create([
                                        'type'            => 2 ??"",
                                        'order_id'        => $orderId ??"",
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getUserDetails(7)->id ??"", #Inhouse Id
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Item Received By Trail(".self::getUserDetails(8)->name.") Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Received By Trail"); 
        } 
    }
    
    /**
     * @method Assign Alterman By Trail Send Notification To Factory Head
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function assignAltermandByTrail($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification For Factory Head
                Notification::create([
                                        'type'            => 2 ??"", 
                                        'order_id'        => $orderId ??"",
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getUserDetails(5)->id ??"", #Factory Head Id
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Alterman assign By Trail(".self::getUserDetails(8)->name.") Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Alterman Assign By Trail"); 
        } 
    }
    
    /**
     * @method Price Set By Factory head For Alter Send Notification To Trail
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function priceSetByFactoryHead($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification For Trail
                Notification::create([
                                        'type'            => 2 ??"", 
                                        'order_id'        => $orderId ??"",
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getUserDetails(8)->id ??"", #Trail Id
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Price Set By Factory Head(".self::getUserDetails(5)->name.") Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Price Set By Factory head For Alter"); 
        } 
    }
    
    /**
     * @method Assign For Delivery By Trail Send Notification To Delivery
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function assignForDeliveryByTrail($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification For Delivery
                Notification::create([
                                        'type'            => 2 ??"", 
                                        'order_id'        => $orderId ??"",  
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getUserDetails(12)->id ??"", #Delivery Id
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Assign For Delivery By Trail(".self::getUserDetails(8)->name.") Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Assign For Delivery By Trail Send Notification To Delivery"); 
        } 
    }
    

    /**
     * @method Item Received By Delivery Send Notification To Trail
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function receivedByDelivery($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification For Trail
                Notification::create([
                                        'type'            => 2 ??"",
                                        'order_id'        => $orderId ??"",
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getUserDetails(8)->id ??"", #Trail Id
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Item Received By Delivery(".self::getUserDetails(12)->name.") Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Received By Delivery"); 
        } 
    }

    /**
     * @method Requested By Delivery Send Notification To Inhouse
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function requestedByDelivery($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification For Inhouse
                Notification::create([
                                        'type'            => 2 ??"",
                                        'order_id'        => $orderId ??"",
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getUserDetails(7)->id ??"", #Inhouse Id
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Requested By Delivery (".self::getUserDetails(12)->name.") Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Requested By Delivery Send Notification To Inhouse"); 
        } 
    }
    
    /**
     * @method Requested approved By Inhouse Send Notification To Delivery
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function requestSendByDeliveryApprovedByInhouse($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification For Delivery
                Notification::create([
                                        'type'            => 2 ??"",
                                        'order_id'        => $orderId ??"",
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getUserDetails(12)->id ??"", #Delivery Id
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Request approved by Inhouse(".self::getUserDetails(7)->name.") Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Requested approved By Inhouse Send Notification To Delivery"); 
        } 
    }
    
    /**
     * @method Item Received By Delivery Send Notification To Inhouse
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function receivedByDeliveryFromInhouse($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification For Inhouse
                Notification::create([
                                        'type'            => 2 ??"",
                                        'order_id'        => $orderId ??"",
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getUserDetails(7)->id ??"", #Inhouse Id
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Item Received By Delivery(".self::getUserDetails(12)->name.") Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Received By Delivery Send Notification To Inhouse"); 
        } 
    }

    /**     
     * @method On Delivered Item Notify Salesman
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function onDeliveredNotifySalesman($orderId,$orderItemId)
    { 
        try{
                #Create Order Notification For Salesman
                Notification::create([
                                        'type'            => 2 ??"",
                                        'order_id'        => $orderId ??"",
                                        'order_item_id'   => $orderItemId ??"",
                                        'assign_to'       => self::getOrderDetails($orderId)->added_by ??"", #Salesman Id
                                        'assign_by'       => Auth::guard('api')->user()->id,
                                        'description'     => "Item Delivered By -(".self::getUserDetails(12)->name.") Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Delivered Send Notification To Salesman"); 
        } 
    }
}
?>