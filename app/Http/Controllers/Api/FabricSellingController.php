<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use App\Services\ApiMaskedServices;
use Carbon\Carbon;
use App\Models\FabricSelling;
use App\Models\FabricSellingItem;
use App\Http\Requests\Api\CreateFabricSellingRequest;

class FabricSellingController extends Controller
{
    use StatusTrait;
    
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
    public function __construct(LogServices $logServices,SlugServices $slugServices,ApiMaskedServices $apiMaskedServices,FabricSelling $fabricSelling,FabricSellingItem $fabricSellingItem)
    {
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
            $getFabricSellingQuery = $this->fabricSelling->select('id','customer_name','contact','order_no')->where('added_by', $this->apiMaskedServices->userId())->latest();

            $serachKey = $request->search;
            if($serachKey){
                $getFabricSellingQuery->where(function($getFabricSellingQuery) use ($serachKey){
                    $getFabricSellingQuery->where('customer_name','like',"%{$serachKey}%")
                    ->orWhere('contact','like',"%{$serachKey}%")
                    ->orWhere('order_no','like',"%{$serachKey}%");
                });
            }
            $fabricSellingDetails = $getFabricSellingQuery->paginate($request->per_page,['*'],'page',$request->page_no);

            $fabricSellingItemDetail = [];
            foreach($fabricSellingDetails as $fabricSellingDetail)
            {
              $fabricSellingItemDetail[] =  [
                                                'id'               => $fabricSellingDetail->id ??'',
                                                'customer_name'    => $fabricSellingDetail->customer_name ??'',
                                                'contact'          => $fabricSellingDetail->contact ??'',
                                                'order_no'         => $fabricSellingDetail->order_no ??'',
                                            ];
            }
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Fabric Order Fetched Successfully !!', 
                                        'data'               => $fabricSellingItemDetail,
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
                                      'customer_name'    => $getFabricDetails->customer_name??'',
                                      'contact'          => $getFabricDetails->contact??'',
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
                                'customer_name'    => $request->customer_name??'',
                                'contact'          => $request->contact??'',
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
            $getFabricSellingDetails = $this->fabricSelling->select('id','order_no','customer_name','contact','total_amount','total_item','created_at')->whereId($fabricSellingId)->first();
            $fabricOrderDetail = [];
            if(!empty($getFabricSellingDetails)){
                $fabricOrderDetail = [
                                        'id'            => $getFabricSellingDetails->id ??'',
                                        'order_no'      => $getFabricSellingDetails->order_no ??'',
                                        'customer_name' => $getFabricSellingDetails->customer_name ??'',
                                        'contact'       => $getFabricSellingDetails->contact ??'',
                                        'total_amount'  => $getFabricSellingDetails->total_amount ??'',
                                        'total_item'    => $getFabricSellingDetails->total_item ??'',
                                        'booking_date'  => Carbon::parse($getFabricSellingDetails->created_at)->format('Y-m-d') ??'',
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
