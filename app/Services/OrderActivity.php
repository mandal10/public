<?php 
namespace App\Services;

use App\Models\OrderHistory;
use App\Services\LogServices;

class OrderActivity{
    
    #Bind the log services
    protected $logServices;

    #Bind model OrderHistory 
    protected $orderHistory;

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices,OrderHistory $orderHistory)
    {
        $this->logServices    = $logServices;
        $this->orderHistory   = $orderHistory;
    }

    /**
     * @method Create order Activity
     * @param 
     * @return response
     */
    public function createActivity($orderId,$itemId,$userId,$customerId,$description,$assignBy)
    {
        try{
            $this->orderHistory->create([
                                            'order_id'    => $orderId ??'',
                                            'item_id'     => $itemId ??'',
                                            'user_id'     => $userId ??'',
                                            'customer_id' => $customerId ??'',
                                            'descriptio'  => $description ??'',
                                            'assign_by'   => $assignBy ??'',
                                        ]);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Create Order(".$orderId.") Activity description -".$description.'-'.$e->getMessage()); 
        }
    }
}  

?>