<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use App\Services\ApiMaskedServices;
use App\Models\Incentive;
use Carbon\Carbon;
use App\Models\OrderItemStatus;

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

    #Bind Model Order Item Status
    protected $orderItemStatus;

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices,Incentive $incentive, ApiMaskedServices $apiMaskedServices,SlugServices $slugServices,OrderItemStatus $orderItemStatus)
    {
        $this->logServices            = $logServices;
        $this->slugServices           = $slugServices;
        $this->incentive              = $incentive;
        $this->orderItemStatus        = $orderItemStatus;
        $this->apiMaskedServices      = $apiMaskedServices;
    }
    
    /**
     * @method Get incentive of salesman
     * @param date, status, per_page, page_no
     * @return incentive list
     */
    public function index(Request $request)
    {
        try{
            #type(1 for Tailor, 2 for Salesman), order_type(1 for Noramal Order, 2 for Fabric selling), status(1 Paid and 0 for Pending)
            $getIncentiveQuery = $this->incentive->where(['beneficiary_id'=>$this->apiMaskedServices->userId(),'type'=>2,'order_type'=>1,'status'=>$request->status])->latest();
                $search = $request->date;
                if($search){
                    $searchDate = Carbon::parse($search);
                    
                    $getIncentiveQuery->where(function($getIncentiveQuery) use ($searchDate){
                        $getIncentiveQuery->whereYear('created_at', $searchDate->year) // Filter by year
                                          ->whereMonth('created_at', $searchDate->month) // Filter by month
                                          ->whereDay('created_at', $searchDate->day); // Filter by day
                    });
                }
            
                $getIncentive = $getIncentiveQuery->paginate($request->per_page,['*'],'page',$request->page_no);
           
                $incentiveDetail = [];
                foreach($getIncentive as $incentive){

                    $incentiveDetail[] = [
                                           'order_no'        => $incentive->getOrderDetails->order_no ??'',
                                           'customer_no'     => $incentive->getOrderDetails->getCustomer->customer_id ??'',
                                           'customer_name'   => $incentive->getOrderDetails->getCustomer->name ??'',
                                           'total_item'      => $incentive->getOrderDetails->total_item ??'',
                                           'delivered_item'  => $this->orderItemStatus->where(['order_id'=>$incentive->order_id,'item_current_status'=>0])->count() ?? '',
                                           'total_amount'    => $incentive->getOrderDetails->total_payment ??'',
                                           'amount_received' => $incentive->getOrderDetails->advance_payment ??'',
                                           'delivered_date'  => $incentive->getOrderDetails->delivery_date ??'',
                                           'status'          => ($request->status == 1)?"Paid" : "Pending"??'',
                                           'incentive_amonut'=> $incentive->amount ??'',
                                         ];
                }
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Incentive Fetched Successfully !!', 
                                            'data'               => $incentiveDetail,
                                        ],$this->success_code);
            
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
