<?php 
namespace App\Services;

use Illuminate\Support\Facades\Auth;
use App\Models\Notification;

class Notification_history{
  
    /**
     * @method order created and advance payment done
     * @param order id and order item id
     * @return response after creating notification
     */
   public static function ordercreated($orderId,$orderItemId)
   {
        // try{
        //     Notification::create([
        //                             'type'            => 2 ??"",
        //                             'order_id'        => $inventory->id ??"",
        //                             'order_item_id'   => $inventory->id ??"",
        //                             'description'     => "Alert: Low Stock on Fabric (".$inventory->mfid.") action required to replenish inventory" ??'',
        //                         ]);
        // }catch(\Throwable $e){
        //     LogServices::createErrorLog(""); 
        // } 
   } 
}
?>