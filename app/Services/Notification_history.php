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
    public static function ordercreated($orderId,$orderItemId)
    {
        try{
            #Create Order Notification For Inventory
            Notification::create([
                                    'type'            => 2 ??"",
                                    'order_id'        => $orderId ??"",
                                    #'order_item_id'  => $orderItemId ??"",
                                    'assign_to'       => self::getUserDetails(15)->id ??"",
                                    'assign_by'       => Auth::guard('api')->user()->id,
                                    'description'     => "Item having order no" ??'',
                                ]);
            
            #Create Order Notification For Factory Head
            Notification::create([
                                    'type'            => 2 ??"",
                                    'order_id'        => $orderId ??"",
                                    #'order_item_id'  => $orderItemId ??"",
                                    'assign_to'       => self::getUserDetails(5)->id ??"",
                                    'assign_by'       => Auth::guard('api')->user()->id,
                                    'description'     => "Alert: Low Stock on Fabric (".$inventory->mfid.") action required to replenish inventory"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                ]);

            #Create Order Notification For Salesman
            Notification::create([
                                    'type'            => 2 ??"",
                                    'order_id'        => $orderId ??"",
                                    #'order_item_id'  => $orderItemId ??"",
                                    'assign_to'       => self::getOrderDetails($orderId)->added_by ??"",
                                    'assign_by'       => Auth::guard('api')->user()->id,
                                    'description'     => "Alert: Low Stock on Fabric (".$inventory->mfid.") action required to replenish inventory"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                ]);

        }catch(\Throwable $e){
            LogServices::createErrorLog("Create order notification and history"); 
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
                #Create Order Notification For Inventory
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
                #Create Order Notification For Inventory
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
}
?>