<?php 
namespace App\Services;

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
    
    
}  

?>