<?php 
namespace App\Services;

use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;
use App\Models\OrderHistory;
use App\Models\User;
use App\Services\LogServices;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Role;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Throwable;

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
            LogServices::createErrorLog("Get User Details By Id In Notification History ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class getUserDetailsById()"); 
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
            LogServices::createErrorLog("Get User Details In Notification History ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class getUserDetails()"); 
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
            $getOrderDetails = Order::whereId($orderId)->select('id', 'order_no', 'order_add_from', 'added_by', 'customer_id', 'created_at')->first();
            if(!empty($getOrderDetails)){
                return $getOrderDetails;
            }else{
                LogServices::createErrorLog("Order Details Not Found In Notification & History"); 
            }
        }catch(\Throwable $e){
            LogServices::createErrorLog("Get Order Details In Notification History ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class getOrderDetails()"); 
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
            $getOrderDetails = OrderDetail::select('id','item_no','order_id','artical_no','mfid','pattern_cutter_assign_to')->whereId($orderItemId)->first();
            if(!empty($getOrderDetails)){
                return $getOrderDetails;
            }else{
                LogServices::createErrorLog("Order Item Details Not Found In Notification & History"); 
            }
        }catch(\Throwable $e){
            LogServices::createErrorLog("Get Item Order Details In Notification History ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class getOrderItemDetails()"); 
        } 
    }

    /**
     * @method helps to get role id By role name
     * @param roleName
     * @return userInfo
     */
    public static function getUserByRoleName($roleName)
    {
        try{
            $roleId  = Role::whereRaw('LOWER(name) = ?', [$roleName])->value('id');
            if(!$roleId)
            {
                LogServices::createErrorLog("Fabric role id not found in Notification_history class's getUserByRoleName()");
            }
            $user   = User::firstWhere('role_id',$roleId);
            return $user;
        }catch(Throwable $e)
        {
            LogServices::createErrorLog("While getting user via roleName ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class getUserByRoleName()");
        }
    }
 

    /**
     * @method helps to get customer info
     * @param customerId
     * @return customerDetail
     */
    public static function getCustomerDetail($customerId)
    {
        try{
            $customer = Customer::firstWhere('id',$customerId);
            if(!$customer)
            {
                LogServices::createErrorLog("Customer Not Found In Notification_history Class"); 
            }
            return $customer;
        }catch(Throwable $e)
        {
            LogServices::createErrorLog("Get Customer Detail " .$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class getCustomerDetail()");
        }
    }

    /**
     * @method order created and advance payment done
     * @param order id and order item id
     * @return response after creating notification and History
     */
    public static function ordercreated($orderId,$salesmanId)
    {
        try{
            $getOrderDetails = OrderDetail::where('order_id',$orderId)->get();
            if(count($getOrderDetails) > 0){
                foreach($getOrderDetails as $getOrderDetail){
                    $orderDetails = self::getOrderDetails($getOrderDetail->order_id);
                  
                    #Create Order Notification For Inventory
                    Notification::create([
                                            'type'            => 2 ??"",
                                            'order_id'        => $orderId ??"",
                                            'order_item_id'   => $getOrderDetail->id ??"",
                                            'assign_to'       => self::getUserDetails(4)->id ??"", #Inventory Id
                                            'assign_by'       => $salesmanId,
                                            'description'     => "Payment Received For Order No.-(".$orderDetails->order_no.") Article No (".$getOrderDetail->artical_no.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                        ]);

                    #Create Order Notification For Salesman
                    Notification::create([
                                            'type'            => 2 ??"",
                                            'order_id'        => $orderId ??"",
                                            'order_item_id'   => $getOrderDetail->id ??"",
                                            'assign_to'       => $salesmanId ??"", #salesman Id
                                            'assign_by'       => self::getUserByRoleName("Billing")->id, //billing person name
                                            'description'     => "Payment Received For Order No.-(".$orderDetails->order_no.") Article No (".$getOrderDetail->artical_no.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                        ]);

                    #Create Order Notification For Factory Head
                    Notification::create([
                                            'type'            => 2 ??"",
                                            'order_id'        => $orderId ??"",
                                            'order_item_id'   => $getOrderDetail->id ??"",
                                            'assign_to'       => self::getUserDetails(5)->id ??"", #Factory Head Id
                                            'assign_by'       => $salesmanId,
                                            'description'     => "Payment Received For Order No.-(".$orderDetails->order_no.") Article No (".$getOrderDetail->artical_no.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                        ]);

                    OrderHistory::create([
                                            'order_id'      => $orderId ?? '',
                                            'item_id'       => $getOrderDetail->id ?? '',
                                            'user_id'       => self::getUserByRoleName("Billing")->id,
                                            'customer_id'   => self::getOrderDetails($getOrderDetail->order_id)->customer_id,
                                            'description'   => "Advance Payment Done For Order No.(".$orderDetails->order_no."), Item Id.(".$getOrderDetail->item_no."), Article No.(".$getOrderDetail->artical_no."), Customer Id (".self::getCustomerDetail($orderDetails->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                        ]);
                }
            }
        }catch(\Throwable $e){
            LogServices::createErrorLog("Create order notification and history ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class ordercreated()"); 
        } 
    } 
    
    /**
     * @method Order created by salesman
     * @param orderId,SalesmanId
     * @return response
     */
    public static function orderCreatedBySalesman($orderId,$addedBy)
    {
        try{
            OrderHistory::create([
                            'order_id'      => $orderId ?? '',
                            'user_id'       => Auth::guard('api')->user()->id,
                            'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                            'description'   => "Order No.-(".self::getOrderDetails($orderId)->order_no.") Created By Salesman (".self::getUserDetailsById($addedBy)->name.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
            ]);
        }catch(Throwable $e)
        {
            Log::channel('MFD_Api')->error('Error: '.$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class orderCreatedBySalesman()");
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
                                        'description'     => "Qr Code Generated By Inventory Order No.(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderItemDetails($orderItemId)->artical_no.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);

                OrderHistory::create([
                                    'order_id'      => $orderId ?? '',
                                    'item_id'       => $orderItemId ?? '',
                                    'user_id'       => Auth::guard('api')->user()->id,
                                    'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                    'description'   => "Qr Code Generated By Inventory For Order No.(".self::getOrderDetails($orderId)->order_no."), Item Id (".self::getOrderItemDetails($orderItemId)->item_no."), Article No. (".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id (".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Qr Code Generated by inventory send notification to Fabric collector " .$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class sendNotificationToFabricCollector()"); 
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
                                        'description'     => "Item Received By Fabric Collector(".self::getUserDetails(15)->name.") Order No.(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderItemDetails($orderItemId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);

              
                OrderHistory::create([
                                        'order_id'      => $orderId ?? '',
                                        'item_id'       => $orderItemId ?? '',
                                        'user_id'       => Auth::guard('api')->user()->id,
                                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                        'description'   => "Item (".self::getOrderItemDetails($orderItemId)->item_no.") Recieved By Fabric Collector(".self::getUserByRoleName("Fabric collector")->name.") Of Order No.(".self::getOrderDetails($orderId)->order_no.") , Article No.(".self::getOrderItemDetails($orderItemId)->artical_no.") , Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                            
                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Qr Code Generated by inventory send notification to Fabric collector " .$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class receivedByFabricCollector()"); 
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
                                        'description'     => "Item Assign to Pattern Cuter(".self::getUserDetailsById(self::getOrderItemDetails($orderItemId)->pattern_cutter_assign_to)->name.") Order No.(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderItemDetails($orderItemId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);

                OrderHistory::create([
                                        'order_id'      => $orderId ?? '',
                                        'item_id'       => $orderItemId ?? '',
                                        'user_id'       => Auth::guard('api')->user()->id,
                                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                        'description'   => "Item (".self::getOrderItemDetails($orderItemId)->item_no.") Assigned to Pattern Cutter (".self::getUserDetailsById(self::getOrderItemDetails($orderItemId)->pattern_cutter_assign_to)->name.") By Fabric Collector (".self::getUserDetails(Auth::guard('api')->user()->id)->name.") Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                
                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Assign To Pattern Cuter ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class assignToPatternCutter()"); 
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
                                        'description'     => "Item Received By Pattern Cutter(".self::getUserDetailsById(self::getOrderItemDetails($orderItemId)->pattern_cutter_assign_to)->name.") Order No.(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderItemDetails($orderItemId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
                OrderHistory::create([
                                        'order_id'      => $orderId ?? '',
                                        'item_id'       => $orderItemId ?? '',
                                        'user_id'       => Auth::guard('api')->user()->id,
                                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                        'description'   => "Item (".self::getOrderItemDetails($orderItemId)->item_no.") Recieved By Pattern Cutter (".self::getUserDetailsById(self::getOrderItemDetails($orderItemId)->pattern_cutter_assign_to)->name.") Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
            
                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Received By Pattern Cuter ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class receivedByPatternCutter()"); 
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
                                        'description'     => "Item Assign By (".self::getUserDetailsById(self::getOrderItemDetails($orderItemId)->pattern_cutter_assign_to)->name.") Order No.(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderItemDetails($orderItemId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);

                OrderHistory::create([
                                        'order_id'      => $orderId ?? '',
                                        'item_id'       => $orderItemId ?? '',
                                        'user_id'       => Auth::guard('api')->user()->id,
                                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                        'description'   => "Item (".self::getOrderItemDetails($orderItemId)->item_no.") Assigned to Trim (".self::getUserDetailsById(self::getOrderItemDetails($orderItemId)->trim_assign_to)->name.") By Pattern Cutter(".self::getUserDetailsById(self::getOrderItemDetails($orderItemId)->pattern_cutter_assign_to)->name.") Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.-(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id-(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                            
                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Assign To Trim By Pattern Cuter ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class assignToTrim()"); 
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
                                        'description'     => "Item Received By Trim(".self::getUserDetails(9)->name.") Order No.(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderItemDetails($orderItemId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
                OrderHistory::create([
                                        'order_id'      => $orderId ?? '',
                                        'item_id'       => $orderItemId ?? '',
                                        'user_id'       => Auth::guard('api')->user()->id,
                                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                        'description'   => "Item (".self::getOrderItemDetails($orderItemId)->item_no.") Recieved By Trim (".self::getUserDetailsById(self::getOrderItemDetails($orderItemId)->trim_assign_to)->name.") Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
        
                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Received By Trim ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class receivedByTrim()"); 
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
                                        'description'     => "Item Assigned By (".self::getUserDetails(9)->name.") Order No.(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderItemDetails($orderItemId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);

                OrderHistory::create([
                                        'order_id'      => $orderId ?? '',
                                        'item_id'       => $orderItemId ?? '',
                                        'user_id'       => Auth::guard('api')->user()->id,
                                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                        'description'   => "Item (".self::getOrderItemDetails($orderItemId)->item_no.") Assigned to Factory Head (".self::getUserByRoleName("Factory head")->name.") By Trim (".self::getUserDetailsById(self::getOrderItemDetails($orderItemId)->trim_assign_to)->name.") Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',         
                    ]);

        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Assign To Factory Head By Trim ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class assignToFactoryHead()"); 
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
                                        'description'     => "Item Received By Factory Head(".self::getUserByRoleName("Factory head")->name.") Order No.(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderItemDetails($orderItemId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
                OrderHistory::create([
                                        'order_id'      => $orderId ?? '',
                                        'item_id'       => $orderItemId ?? '',
                                        'user_id'       => Auth::guard('api')->user()->id,
                                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                        'description'   => "Item (".self::getOrderItemDetails($orderItemId)->item_no.") Recieved By Factory Head (".self::getUserByRoleName("Factory head")->name.") Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id-(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
            
                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Received By Factory Head " .$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class receivedByFactoryHead()"); 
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
                                        'description'     => "Item Assigned By (".self::getUserDetails(6)->name.") Order No.(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderItemDetails($orderItemId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
                OrderHistory::create([
                                        'order_id'      => $orderId ?? '',
                                        'item_id'       => $orderItemId ?? '',
                                        'user_id'       => Auth::guard('api')->user()->id,
                                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                        'description'   => "Item (".self::getOrderItemDetails($orderItemId)->item_no.") Assigned To QualityCheck (".self::getUserByRoleName("Quality check")->name.") By Factory Head (".self::getUserByRoleName("Factory head")->name.") Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
              
                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Assign To QC By Factory Head ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class assignToQualityCheck()"); 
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
                                        'description'     => "Item Received By Quality Check(".self::getUserDetails(16)->name.") Order No.(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderItemDetails($orderItemId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
                OrderHistory::create([
                                        'order_id'      => $orderId ?? '',
                                        'item_id'       => $orderItemId ?? '',
                                        'user_id'       => Auth::guard('api')->user()->id,
                                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                        'description'   => "Item (".self::getOrderItemDetails($orderItemId)->item_no.") Recieved By QualityCheck (".self::getUserByRoleName("Quality check")->name.") Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                
                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Received By Quality Check ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class receivedByQualityCheck()"); 
        } 
    }
    
    
    /**
     * @method Item reAssign to Factory Head By Quality Check Send Notification To Factory Head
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
                                        'description'     => "Item Re-Assign By Quality Check(".self::getUserDetails(16)->name.") Order No.(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderItemDetails($orderItemId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);

                OrderHistory::create([
                                        'order_id'      => $orderId ?? '',
                                        'item_id'       => $orderItemId ?? '',
                                        'user_id'       => Auth::guard('api')->user()->id,
                                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                        'description'   => "Item (".self::getOrderItemDetails($orderItemId)->item_no.") ReAssigned To Factory Head (".self::getUserByRoleName("Factory head")->name.") By QualityCheck (".self::getUserByRoleName("Quality check")->name.") Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                    
                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Re-Assign To Factory Head By Quality Check ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class reassignToFactoryHeadByQualityCheck()"); 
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
                                        'description'     => "Item Assigned By Quality Check(".self::getUserDetails(16)->name.") Order No.(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderItemDetails($orderItemId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);

                OrderHistory::create([
                                        'order_id'      => $orderId ?? '',
                                        'item_id'       => $orderItemId ?? '',
                                        'user_id'       => Auth::guard('api')->user()->id,
                                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                        'description'   => "Item (".self::getOrderItemDetails($orderItemId)->item_no.") Assigned To Inhouse (".self::getUserByRoleName("Inhouse")->name.") By QualityCheck (".self::getUserByRoleName("Quality check")->name.") Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',

                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Assign To Inhouse By Quality Check ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class assignToInhouse()"); 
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
                                        'description'     => "Item Received By Inhouse(".self::getUserDetails(7)->name.") Order No.(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderItemDetails($orderItemId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);

                OrderHistory::create([
                                        'order_id'      => $orderId ?? '',
                                        'item_id'       => $orderItemId ?? '',
                                        'user_id'       => Auth::guard('api')->user()->id,
                                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                        'description'   => "Item (".self::getOrderItemDetails($orderItemId)->item_no.") Recieved By Inhouse (".self::getUserByRoleName("Inhouse")->name.") Of Order No.-(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                    ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Received By Inhouse ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class receivedByInhouse()"); 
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
                                        'description'     => "Requested for Trial By (".self::getUserDetails(8)->name.") Order No.(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderItemDetails($orderItemId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
                    
                OrderHistory::create([
                                        'order_id'      => $orderId ?? '',
                                        'item_id'       => $orderItemId ?? '',
                                        'user_id'       => Auth::guard('api')->user()->id,
                                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                        'description'   => "Item (".self::getOrderItemDetails($orderItemId)->item_no.") Requested For Trial By (".self::getUserByRoleName("Trial")->name.") To Inhouse (".self::getUserByRoleName("Inhouse")->name.") Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                   ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Requested for trail By Trail ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class requestedByTrail()"); 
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
                                        'description'     => "Request approved by Inhouse(".self::getUserDetails(7)->name.") Order No.(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderItemDetails($orderItemId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);

                OrderHistory::create([
                                        'order_id'      => $orderId ?? '',
                                        'item_id'       => $orderItemId ?? '',
                                        'user_id'       => Auth::guard('api')->user()->id,
                                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                        'description'   => "Item (".self::getOrderItemDetails($orderItemId)->item_no.") Requested For Trial By (".self::getUserByRoleName("Trial")->name.") Has Been Approved By Inhouse (".self::getUserByRoleName("Inhouse")->name.") Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',

                   ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Request Approved By Inhouse ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class requestedApprovedByInhouse()"); 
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
                                        'description'     => "Item Received By Trial(".self::getUserDetails(8)->name.") Order No.(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderItemDetails($orderItemId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);

                OrderHistory::create([
                                        'order_id'      => $orderId ?? '',
                                        'item_id'       => $orderItemId ?? '',
                                        'user_id'       => Auth::guard('api')->user()->id,
                                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                        'description'   => "Item (".self::getOrderItemDetails($orderItemId)->item_no.") Recieved By Trial (".self::getUserByRoleName("Trial")->name.") Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id-(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                   ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Received By Trail ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class receivedByTrail()"); 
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
                                        'description'     => "Alterman assign By Trial(".self::getUserDetails(8)->name.") Order No.(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderItemDetails($orderItemId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);

                OrderHistory::create([
                                        'order_id'      => $orderId ?? '',
                                        'item_id'       => $orderItemId ?? '',
                                        'user_id'       => Auth::guard('api')->user()->id,
                                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                        'description'   => "Item (".self::getOrderItemDetails($orderItemId)->item_no.") Assigned To Alter Man (".self::getUserDetailsById(self::getOrderItemDetails($orderItemId)->altration_assign_to)->name.") By Trial (".self::getUserByRoleName("Trial")->name.") Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',

                   ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Alterman Assign By Trail ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class assignAltermandByTrail()"); 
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
                                        'description'     => "Price Set By Factory Head(".self::getUserDetails(5)->name.") Order No.(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderItemDetails($orderItemId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
                OrderHistory::create([
                                        'order_id'      => $orderId ?? '',
                                        'item_id'       => $orderItemId ?? '',
                                        'user_id'       => Auth::guard('api')->user()->id,
                                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                        'description'   => "Alteration Price of Item (".self::getOrderItemDetails($orderItemId)->item_no.") Set By Factory Head (".self::getUserByRoleName("Factory head")->name.") For this Alter Man (".self::getUserDetailsById(self::getOrderItemDetails($orderItemId)->altration_assign_to)->name.") Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                             
                   ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Price Set By Factory head For Alter ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class priceSetByFactoryHead()"); 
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
                                        'description'     => "Assign For Delivery By Trial(".self::getUserDetails(8)->name.") Order No.(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderItemDetails($orderItemId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);
                OrderHistory::create([
                                        'order_id'      => $orderId ?? '',
                                        'item_id'       => $orderItemId ?? '',
                                        'user_id'       => Auth::guard('api')->user()->id,
                                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                        'description'   => "Item (".self::getOrderItemDetails($orderItemId)->item_no.") Assined for Delivery By Trial (".self::getUserByRoleName("Trial")->name.") Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                          
                   ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Assign For Delivery By Trail Send Notification To Delivery ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class assignForDeliveryByTrail()"); 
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
                                        'description'     => "Item Received By Delivery(".self::getUserDetails(12)->name.") Order No.(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderItemDetails($orderItemId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);

                OrderHistory::create([
                                        'order_id'      => $orderId ?? '',
                                        'item_id'       => $orderItemId ?? '',
                                        'user_id'       => Auth::guard('api')->user()->id,
                                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                        'description'   => "Item (".self::getOrderItemDetails($orderItemId)->item_no.") Recieved By Delivery Man (".self::getUserByRoleName("Delivery")->name.") Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                   ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Received By Delivery ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class receivedByDelivery()"); 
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
                                        'description'     => "Requested By Delivery (".self::getUserDetails(12)->name.") Order No.(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderItemDetails($orderItemId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);

                OrderHistory::create([
                                        'order_id'      => $orderId ?? '',
                                        'item_id'       => $orderItemId ?? '',
                                        'user_id'       => Auth::guard('api')->user()->id,
                                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                        'description'   => "Delivery Man (".self::getUserByRoleName("Delivery")->name.") Requested For Item (".self::getOrderItemDetails($orderItemId)->item_no.") To Inhouse (".self::getUserByRoleName("Inhouse")->name.") Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',

                   ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Requested By Delivery Send Notification To Inhouse ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class requestedByDelivery()"); 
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
                                        'description'     => "Request approved by Inhouse(".self::getUserDetails(7)->name.") Order No.(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderItemDetails($orderItemId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);

                OrderHistory::create([
                                        'order_id'      => $orderId ?? '',
                                        'item_id'       => $orderItemId ?? '',
                                        'user_id'       => Auth::guard('api')->user()->id,
                                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                        'description'   => "Item (".self::getOrderItemDetails($orderItemId)->item_no.") Requested By Delivery Man (".self::getUserByRoleName("Delivery")->name.") Has Been Approved By Inhouse (".self::getUserByRoleName("Inhouse")->name.") Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                   ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Requested approved By Inhouse Send Notification To Delivery ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class requestSendByDeliveryApprovedByInhouse()"); 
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

                OrderHistory::create([
                                        'order_id'      => $orderId ?? '',
                                        'item_id'       => $orderItemId ?? '',
                                        'user_id'       => Auth::guard('api')->user()->id,
                                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                        'description'   => "Item (".self::getOrderItemDetails($orderItemId)->item_no.") Recieved By Delivery (".self::getUserByRoleName("Delivery")->name.") Of Order No.-(".self::getOrderDetails($orderId)->order_no."), Article No.-(".self::getOrderDetails($orderId)->artical_no."), Customer Id-(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id).")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
          
                   ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Received By Delivery Send Notification To Inhouse ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class receivedByDeliveryFromInhouse()"); 
        } 
    }

    /**
     * @method Items sent for billing by delivery man
     * @param orderid,itemid
     * @return response
     */
    public static function itemSentForBillingByDeliveryMan($orderId,$orderItemId)
    {
        try{
            OrderHistory::create([
                        'order_id'      => $orderId ?? '',
                        'item_id'       => $orderItemId ?? '',
                        'user_id'       => Auth::guard('api')->user()->id,
                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                        'description'   => "Item (".self::getOrderItemDetails($orderItemId)->item_no.") Sent For Billing (".self::getUserByRoleName("Billing")->name.") By Delivery Man (".self::getUserByRoleName("Delivery")->name.") Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                ]);
        }catch(\Throwable $e)
        {
            Log::channel('MFD_Api')->error('Error: ' . $e->getMessage().'At line:'.$e->getLine()."In Notification_history class -- itemSentForBillingByDeliveryMan()");
        }
    }
    /**
     * @method Billing of sent items by delivery man completed
     * @param orderid,itemid
     * @return response
     */
    public static function billingCompletedOfItemsSentByDeliveryMan($orderId,$orderItemId)
    {
        try{
            OrderHistory::create([
                        'order_id'      => $orderId ?? '',
                        'item_id'       => $orderItemId ?? '',
                        'user_id'       => Auth::guard('api')->user()->id,
                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                        'description'   => "Biiling For Item (".self::getOrderItemDetails($orderItemId)->item_no.") Completed At Delivery Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                ]);
        }catch(\Throwable $e)
        {
            Log::channel('MFD_Api')->error('Error: ' . $e->getMessage().'At line:'.$e->getLine()."In Notification_history class -- billingCompletedOfItemsSentByDeliveryMan()");
        }
    }

    /**
     * @method Delivery completed of billing items
     * @param orderid,itemid
     * @return response
     */
    // public static function deliveryCompletedOfBillingItems($orderId,$orderItemId)
    // {
    //     try{
    //         OrderHistory::create([
    //                     'order_id'      => $orderId ?? '',
    //                     'item_id'       => $orderItemId ?? '',
    //                     'user_id'       => Auth::guard('api')->user()->id,
    //                     'customer_id'   => self::getOrderDetails($orderId)->customer_id,
    //                     'description'   => "Delivery Completed For Item (".$orderItemId.") Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
    //             ]);
    //     }catch(\Throwable $e)
    //     {
    //         Log::channel('MFD_Api')->error('Error: ' . $e->getMessage().'At line:'.$e->getLine()."In Notification_history class -- deliveryCompletedOfBillingItems()");
    //     }
    // }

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
                                        'description'     => "Item Delivered By -(".self::getUserDetails(12)->name.") Order No.(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderItemDetails($orderItemId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                                    ]);

                OrderHistory::create([
                                        'order_id'      => $orderId ?? '',
                                        'item_id'       => $orderItemId ?? '',
                                        'user_id'       => Auth::guard('api')->user()->id,
                                        'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                        'description'   => "Item (".self::getOrderItemDetails($orderItemId)->item_no.") Delivered By Delivery Man(".self::getUserByRoleName("Delivery")->name.") Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                   ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item Delivered Send Notification To Salesman " .$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class onDeliveredNotifySalesman()"); 
        } 
    }

    /**     
     * @method Factory Head assigns item to tailor
     * @param order id and order item id
     * @return response creating History
     */
    public static function factoryHeadAssignItemsToTailor($orderId,$orderItemId)
    { 
        try{
               #Create Order Notification For Tailor
               Notification::create([
                                    'type'            => 2 ??"",
                                    'order_id'        => $orderId ??"",
                                    'order_item_id'   => $orderItemId ??"",
                                    'assign_to'       => self::getUserDetailsById(self::getOrderItemDetails($orderItemId)->assign_to)->id ??"", #Tailor Id
                                    'assign_by'       => Auth::guard('api')->user()->id,
                                    'description'     => "Item Assigned To Tailor (".self::getUserDetailsById(self::getOrderItemDetails($orderItemId)->assign_to)->name.") By Factory Head(".self::getUserByRoleName("Factory head")->name.") Of Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
               ]);

                OrderHistory::create([
                                    'order_id'      => $orderId ?? '',
                                    'item_id'       => $orderItemId ?? '',
                                    'user_id'       => Auth::guard('api')->user()->id,
                                    'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                    'description'   => "Factory Head (".self::getUserByRoleName("Factory head")->name.") Assigned Item (".self::getOrderItemDetails($orderItemId)->item_no.") To Tailor (".self::getUserDetailsById(self::getOrderItemDetails($orderItemId)->assign_to)->name.") Of Order No.(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                   ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item assigned to tailor by fh ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class factoryHeadAssignItemsToTailor()"); 
        } 
    }
        /**     
     * @method Factory Head recieves item from tailor
     * @param order id and order item id
     * @return response creating History
     */
    public static function factoryHeadRecievedItemsFromTailor($orderId,$orderItemId)
    { 
        try{
                 Notification::create([
                                'type'            => 2 ??"",
                                'order_id'        => $orderId ??"",
                                'order_item_id'   => $orderItemId ??"",
                                'assign_to'       => self::getUserDetailsById(self::getOrderItemDetails($orderItemId)->assign_to)->id ??"", #Tailor Id
                                'assign_by'       => Auth::guard('api')->user()->id,
                                'description'     => "Item Recieved By Factory Head(".self::getUserByRoleName("Factory head")->name.") Of Order No.-(".self::getOrderDetails($orderId)->order_no.") Article No (".self::getOrderDetails($orderId)->artical_no.")" ." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                ]);
                OrderHistory::create([
                                    'order_id'      => $orderId ?? '',
                                    'item_id'       => $orderItemId ?? '',
                                    'user_id'       => Auth::guard('api')->user()->id,
                                    'customer_id'   => self::getOrderDetails($orderId)->customer_id,
                                    'description'   => "Factory Head (".self::getUserByRoleName("Factory head")->name.") Recieved Item (".self::getOrderItemDetails($orderItemId)->item_no.") From Tailor (".self::getUserDetailsById(self::getOrderItemDetails($orderItemId)->assign_to)->name.") Of Order No.-(".self::getOrderDetails($orderId)->order_no."), Article No.(".self::getOrderItemDetails($orderItemId)->artical_no."), Customer Id(".self::getCustomerDetail(self::getOrderDetails($orderId)->customer_id)->customer_id.")"." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??'',
                   ]);
        }catch(\Throwable $e){
            LogServices::createErrorLog("Item recieved by factory head notify to tailor ".$e->getMessage() .'At Line :'.$e->getLine() . " In Notification_history class factoryHeadRecievedItemsFromTailor()"); 
        } 
    }
}
?>