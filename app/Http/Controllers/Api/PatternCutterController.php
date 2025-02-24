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

class PatternCutterController extends Controller
{
   use StatusTrait;
    
    #Bind the log services
    protected $logServices;
    
    #Bind the Model Order
    protected $order;
    
    #Bind the Model OrderDetail
    protected $orderDetail;
    
    #Bind the ApiMaskedServices 
    protected $apiMaskedServices;
    
    #Bind model OrderItemStatus 
    protected $orderItemStatus;

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices, Order $order, OrderDetail $orderDetail,OrderItemStatus $orderItemStatus, ApiMaskedServices $apiMaskedServices)
    {
        $this->order                = $order;
        $this->logServices          = $logServices;
        $this->orderDetail          = $orderDetail;
        $this->orderItemStatus      = $orderItemStatus;
        $this->apiMaskedServices    = $apiMaskedServices;
    }
    
    public function index()
    {
        try{
            
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Pattern Cutter order list".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
}
