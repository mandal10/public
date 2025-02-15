<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use App\Services\ApiMaskedServices;
use App\Models\Incentive;

class IncentiveController extends Controller
{
    use StatusTrait;
    
    #Bind slug Services
    protected $slugServices;
    
    #Bind apiMasked Services
    protected $apiMaskedServices;

    #Bind log services
    protected $logServices;
    
    #Bind Model Incentive
    protected $incentive;

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices,Incentive $incentive, ApiMaskedServices $apiMaskedServices,SlugServices $slugServices)
    {
        $this->logServices            = $logServices;
        $this->slugServices           = $slugServices;
        $this->incentive              = $incentive;
        $this->apiMaskedServices      = $apiMaskedServices;
    }
    
    /**
     * @method Get incentive of salesman
     * @param
     * @return
     */
    public function index($status)
    {
        try{
            $getIncentive = $this->incentive->where(['beneficiary_id'=>$this->apiMaskedServices->userId(),'type'=>2,'order_type'=>1,'status'=>$status])->get();
            if(count($getIncentive)){
                $incentiveDetail = [];
                foreach($getIncentive as $incentive){
                    $incentiveDetail[] = [
                                          'order_no'        => $incentive->getOrderDetails->order_no ??'',
                                          'customer_no'     => $incentive->getOrderDetails->getCustomer->customer_id ??'',
                                          'customer_name'   => $incentive->getOrderDetails->getCustomer->name ??'',
                                          'total_item'      => $incentive->getOrderDetails->total_item ??'',
                                          'total_amount'    => $incentive->getOrderDetails->total_payment ??'',
                                          'amount_received' => $incentive->getOrderDetails->advance_payment ??'',
                                          'delivered_date'  => $incentive->getOrderDetails->delivery_date ??'',
                                          'status'          => ($status == 1)?"Paid" : "Pending"??'',
                                          'incentive_amonut'=> $incentive->amount ??'',
                                         ];
                }
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Incentive Fetched Successfully !!', 
                                            'data'               => $incentiveDetail,
                                        ],$this->success_code);
            }else{
                return response()->json([
                                            'status_code'        => $this->error_code,
                                            'status'             => $this->error,
                                            'message'            => 'Incentive Not Found.', 
                                            'data'               => $getOrderList,
                                        ],$this->error_code);
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Salesman Incentive  Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
}
