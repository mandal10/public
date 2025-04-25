<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use App\Services\ApiMaskedServices;
use Carbon\Carbon;
use App\Models\Payment;
use App\Models\FabricSelling;
use App\Models\FabricSellingItem;
use App\Http\Requests\Api\CreateFabricSellingRequest;

class FabricSellingController extends Controller
{
    use StatusTrait;
    
    #Bind Model Payment
    protected $payment;

    #Bind the log services
    protected $logServices;
    
    #Bind the Model FabricSelling
    protected $fabricSelling;
    
    #Bind the Model FabricSellingItem
    protected $fabricSellingItem;

    #Bind the Model SlugServices
    protected $slugServices;
    
    #Bind the ApiMaskedServices 
    protected $apiMaskedServices;
    
    /**
     * @method Create constructor for controller
     * @param initialize object
     * @return 
     */
    public function __construct(LogServices $logServices,SlugServices $slugServices,ApiMaskedServices $apiMaskedServices,FabricSelling $fabricSelling,FabricSellingItem $fabricSellingItem,Payment $payment)
    {
        $this->payment            = $payment;
        $this->logServices        = $logServices;
        $this->slugServices       = $slugServices;
        $this->fabricSelling      = $fabricSelling;
        $this->fabricSellingItem  = $fabricSellingItem;
        $this->apiMaskedServices  = $apiMaskedServices;
    }
    
    /**
     * @method Get Fabric Order List
     * @param
     * @return response
     */
    public function index(Request $request)
    {
        try{
            $fborderQuery = $this->fabricSelling->select('fabric_sellings.id as fabric_sellings_id','fabric_sellings.customer_id as customer_id','fabric_sellings.added_by as fb_added_by','fabric_sellings.created_at as created_at','fabric_sellings.order_no')
                                              ->where('fabric_sellings.added_by', $this->apiMaskedServices->userId())
                                              ->latest();
            $searchKey = $request->search;
            if($searchKey){
                $fborderQuery->join('customers','fabric_sellings.customer_id','=','customers.id')->where(function($fborderQuery) use ($searchKey){
                    $fborderQuery->where('customers.customer_id','like',"%{$searchKey}%")
                                 ->orWhere('customers.name','like',"%{$searchKey}%")
                                 ->orWhere('customers.contact','like',"%{$searchKey}%");
                });
            }
            
            $getFbOrders = $fborderQuery->paginate($request->per_page,['*'],'page',$request->page_no);
           
            $customerOrderData = [];
            foreach($getFbOrders as $getFbOrder){

                $customerOrderData[] = [
                                            'id'            =>$getFbOrder->fabric_sellings_id ??'',
                                            'order_no'      =>$getFbOrder->order_no ??'',
                                            'name'          =>$getFbOrder->customer->name ??'',
                                            'customer_id'   =>$getFbOrder->customer->customer_id ??'',
                                            'customer_no'   =>$getFbOrder->customer->contact ??'',
                                            'avtar'         =>$getFbOrder->customer->avtar ??'',
                                        ];
            }
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Fabric Selling Orders.', 
                                        'data'               => $customerOrderData,
                                        'totalOrders'        => $getFbOrders->total(),
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Fabric Order List Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get Fabric Order Item List
     * @param
     * @return item list
     */
    public function getFabricSellingItem($fabricSellingId)
    {
        try{
            $getFabricItems = $this->fabricSellingItem->where('fabric_selling_id',$fabricSellingId)->get();
            $getFabricDetails = $this->fabricSelling->whereId($fabricSellingId)->first();

            $fabricSellingData = [];
            if(!empty($getFabricDetails)){
                $fabricSellingData = [
                                      'id'               => $getFabricDetails->id ??'',
                                      'order_no'         => $getFabricDetails->order_no ??'',
                                      'customer_name'    => $getFabricDetails->customer->name ??'',
                                      'contact'          => $getFabricDetails->customer->contact ??'',
                                      'total_item'       => $getFabricDetails->total_item??'',
                                      'sub_total_amount' => $getFabricDetails->sub_total_amount??'',
                                      'discount_voucher' => $getFabricDetails->discount_voucher??'',
                                      'discount'         => $getFabricDetails->discount??'',
                                      'total_amount'     => $getFabricDetails->total_amount??'',
                                      'status'           => $getFabricDetails->status??'',
                                     ];
            }
            if(count($getFabricItems)){
                $itemDetails = [];
                foreach($getFabricItems as $getFabricItem){
                   $itemDetails [] = [
                                       'id'                => $getFabricItem->id ??'',
                                       'fabric_selling_id' => $getFabricItem->fabric_selling_id ??'',
                                       'images'            => json_decode($getFabricItem->getInventory->images) ??'',
                                       'mfid'              => $getFabricItem->mfid ??'',
                                       'article_no'        => $getFabricItem->article_no ??'',
                                       'qty'               => $getFabricItem->qty ??'',
                                       'fabric_amt'        => $getFabricItem->fabric_amt ??'',
                                     ];
                }
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Fabric Items Fetched Successfully !!', 
                                            'data'               => $itemDetails,
                                            'customerDetail'     => $fabricSellingData
                                        ],$this->success_code);
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Fabric Item Not Found !!', 
                                        ],$this->error_code);
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Fabric Selling Item List Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Create Fabric Order 
     * @param Fabric Details
     * @return response
     */
    public function storeFabricSelling(CreateFabricSellingRequest $request)
    {
        try{
            $fabricDetail = [
                                'slug'             => $this->slugServices->smallSlug() ??'',
                                'order_no'         => str_pad($this->fabricSelling->count()+1, 4, '0', STR_PAD_LEFT) ??"",
                                'customer_id'      => $request->customer_id ??'',
                                'total_item'       => $request->total_item??'',
                                'sub_total_amount' => $request->sub_total_amount??'',
                                'discount_voucher' => $request->discount_voucher??'',
                                'discount'         => $request->discount??'',
                                'total_amount'     => $request->total_amount??'',
                                'status'           => 0 ??'',
                                'added_by'         => $this->apiMaskedServices->userId() ??'',
                            ];
            $getFabricSellingDetail = $this->fabricSelling->create($fabricDetail);
            
            foreach($request->fabricItems as $items){
                $fabricDetail = [
                                    'slug'              => $this->slugServices->smallSlug() ??'',
                                    'fabric_selling_id' => $getFabricSellingDetail->id ??"",
                                    'inventory_id'      => $items['inventory_id'] ??'',
                                    'mfid'              => $items['mfid'] ??'',
                                    'article_no'        => $items['article_no'] ??'',
                                    'qty'               => $items['qty'] ??'',
                                    'fabric_amt'        => $items['fabric_amt'] ??'',
                                    'added_by'          => $this->apiMaskedServices->userId() ??'',
                                ];
                $this->fabricSellingItem->create($fabricDetail);
            }
            
            
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Order Created Successfully !!', 
                                    ],$this->success_code);

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Create Fabric Selling Order Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method  Get Fabric selling Details
     * @param fabricSellingId
     * @return 
     */
    public function getFabricSellingDetail($fabricSellingId)
    {
        try{
            $getFabricSellingDetails = $this->fabricSelling->select('id','order_no','customer_id','credit_coupon','credit_coupon_amount','payment_status','total_amount','total_item','created_at')->whereId($fabricSellingId)->first();
            $fabricOrderDetail = [];
            if(!empty($getFabricSellingDetails)){

                #Get Payment details
                $getTotalPayment = $this->payment->select('id','fabric_selling_order_id','paid_amount')->where('fabric_selling_order_id',$fabricSellingId)->get();
                $fabricOrderDetail = [
                                        'id'                    => $getFabricSellingDetails->id ??'',
                                        'order_no'              => $getFabricSellingDetails->order_no ??'',
                                        'customer_name'         => $getFabricSellingDetails->customer->name ??'',
                                        'contact'               => $getFabricSellingDetails->customer->contact ??'',
                                        'total_amount'          => $getFabricSellingDetails->total_amount ??'',
                                        'paid_amount'           => $getTotalPayment->sum('paid_amount') ?? '',
                                        'total_item'            => $getFabricSellingDetails->total_item ??'',
                                        'booking_date'          => Carbon::parse($getFabricSellingDetails->created_at)->format('Y-m-d') ??'',
                                        'payment_status'        => $getFabricSellingDetails->payment_status??'',
                                        'credit_coupon'         => $getFabricSellingDetails->credit_coupon??'',
                                        'credit_coupon_amount'  => $getFabricSellingDetails->credit_coupon_amount??'',
                                       ];
            }
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Fabric selling details.', 
                                        'data'               => $fabricOrderDetail,
                                    ],$this->success_code);

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Fabric Selling detail Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    
}
