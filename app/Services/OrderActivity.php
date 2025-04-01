<?php 
namespace App\Services;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderItemStatus;
use App\Models\OrderHistory;
use App\Services\LogServices;
use App\Services\ApiMaskedServices;
use Carbon\Carbon;

class OrderActivity{

    /**
     * @method Create order Activity
     * @param 
     * @return response
     */
    public static function createOrderActivity($orderId,$itemId,$userId,$customerId=null)
    {
        try{
        
            if(!empty($customerId)){

                #Customer create history
                OrderHistory::create([
                                        'order_id'    => $orderId ??'',
                                        'item_id'     => $itemId ??'',
                                        'user_id'     => $userId ??'',
                                        'customer_id' => $customerId ?? null ,
                                        'description' => "Customer assign by ".ApiMaskedServices::userName()." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??''
                                    ]);

            }

            #Order create history
            OrderHistory::create([
                                   'order_id'     => $orderId ??'',
                                   'item_id'      => $itemId ??'',
                                   'user_id'      => $userId ??'',
                                   'customer_id'  => $customerId ?? null ,
                                   'description'  => "Order created by ".ApiMaskedServices::userName()." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??''
                                 ]);
            
        }catch(\Throwable $e){
            LogServices::createErrorLog("Create Order(".$orderId.") Activity description -".$e->getMessage()); 
        }
    }
    
    /**
     * @method Order assign For  measurment
     * @param 
     * @return response
     */
    public static function measurmentAssignActivity($orderId,$userId,$customerId=null)
    {
        try{

            #Order create history
            OrderHistory::create([
                                    'order_id'    => $orderId ??'',
                                    'item_id'     => $itemId ??'',
                                    'user_id'     => $userId ??'',
                                    'customer_id' => $customerId ?? null ,
                                    'description' => "Order created by ".ApiMaskedServices::userName()." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??''
                                ]);

            
        }catch(\Throwable $e){
            LogServices::createErrorLog("Measurment assignment for Order(".$orderId.") Activity description -".$e->getMessage()); 
        }
    }
    
    /**
     * @method Order assign For  measurment
     * @param 
     * @return response
     */
    public static function assignCustomer($orderId,$userId,$customerId=null)
    {
        try{

            #Order create history
            OrderHistory::create([
                                    'order_id'    => $orderId ??'',
                                    'item_id'     => $itemId ??'',
                                    'user_id'     => $userId ??'',
                                    'customer_id' => $customerId ?? null ,
                                    'description' => "Order created by ".ApiMaskedServices::userName()." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??''
                                ]);

            
        }catch(\Throwable $e){
            LogServices::createErrorLog("Measurment assignment for Order(".$orderId.") Activity description -".$e->getMessage()); 
        }
    }
    
    /**
     * @method Create order history
     * @param order item id
     * @return response
     */
    public static function createOrderHistory($orderItemId)
    {
        try{
            
            $getOrderDetail = self::getOrderDetails($orderItemId);

            #Order create history
            OrderHistory::create([
                                    'order_id'    => $getOrderDetail['order_id'] ??'',
                                    'item_id'     => $itemId ??'',
                                    'user_id'     => $userId ??'',
                                    'customer_id' => $getOrderDetail['customer_id'] ??'',
                                    'description' => "Order created by ".ApiMaskedServices::userName()." at ". Carbon::now()->format('Y-m-d h:i A'). '.' ??''
                                ]);

        }catch(\Throwable $e){
            LogServices::createErrorLog("Create Order history for Order(".$orderId.") Activity description -".$e->getMessage()); 
        }
    }

    /**
     * @method Get Order details
     * @param order id
     * @return order details 
     */
    public static function getOrderDetails($orderItemId)
    {
        try{

           $getOrderDetails = OrderDetail::whereId($orderItemId)->first();
           
           return ['order_id'=>$getOrderDetails->getOrder->id,'order_no'=>$getOrderDetails->getOrder->order_no,'customer_id'=>$getOrderDetails->getOrder->customer_id];
        }catch(\Throwable $e){
            LogServices::createErrorLog("Get Order details in Order Activity services for Order(".$orderId.") Activity description -".$e->getMessage()); 
        }
    }
    
}  

?>