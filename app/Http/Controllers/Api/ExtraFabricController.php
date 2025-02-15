<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use App\Services\ApiMaskedServices;
use App\Models\ExtraFabric;
use App\Models\Inventory;
use Carbon\Carbon;
use App\Models\InventoryHistory;
use App\Http\Requests\Api\CreateExtraFabricRequest;

class ExtraFabricController extends Controller
{
    use StatusTrait;
    
    #Bind the log services
    protected $logServices;
    
    #Bind the Model ExtraFabric
    protected $extraFabric;
    
    #Bind the Model Inventory
    protected $inventory;

    #Bind the Model SlugServices
    protected $slugServices;
    
    #Bind the ApiMaskedServices 
    protected $apiMaskedServices;
    
    #Bind model InventoryHistory
    protected $inventoryHistory;


    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices,Inventory $inventory,SlugServices $slugServices,ApiMaskedServices $apiMaskedServices,ExtraFabric $extraFabric,InventoryHistory $inventoryHistory)
    {
        $this->inventory          = $inventory;
        $this->extraFabric        = $extraFabric;
        $this->logServices        = $logServices;
        $this->slugServices       = $slugServices;
        $this->inventoryHistory   = $inventoryHistory;
        $this->apiMaskedServices  = $apiMaskedServices;
    }
    
    /**
     * @method Get Extra Fabric List
     * @param
     * @return response
     */
    public function index()
    {
        try{
            $getExtraFabrics = $this->extraFabric->latest()->get();

            $extraFabricData = [];
            foreach($getExtraFabrics as $getExtraFabric){
                $extraFabricData[] = [
                                        'id'         =>$getExtraFabric->id ??"",
                                        'images'     =>$getExtraFabric->getInventory->images ??"",
                                        'article_no' =>$getExtraFabric->article_no ??"",
                                        'mfid'       =>$getExtraFabric->mfid ??"",
                                        'qty'        =>$getExtraFabric->qty ??"",
                                        'created_at' => Carbon::parse($getExtraFabric->created_at)->format('Y-m-d') ??'', 
                                     ];
            }
            return response()->json([
                                        'status_code'  => $this->success_code,
                                        'status'       => $this->success,
                                        'message'      => 'Extra Fabric List Fetched Successfully !!', 
                                        'data'         => $extraFabricData,
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Extra Fabric List Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Store Extra Fabric
     * @param Extra Fabric Details
     * @return response
     */
    public function store(CreateExtraFabricRequest $request)
    {
        try{
            $getInventoryDetails = $this->inventory->whereId($request->inventory_id)->first();
            if(!empty($getInventoryDetails)){

                $extraFabricData = [
                                        'slug'         => $this->slugServices->smallSlug() ??"",
                                        'inventory_id' => $request->inventory_id ??"",
                                        'article_no'   => $request->article_no ??"",
                                        'mfid'         => $request->mfid ??"",
                                        'qty'          => $request->qty??"",
                                        'note'         => $request->note ??"",
                                        'added_by'     => $this->apiMaskedServices->userId() ??'', 
                                    ];
                $extraFabricResponse = $this->extraFabric->create($extraFabricData);
                
                $totalQty = $getInventoryDetails->qty - $request->qty ?? 0;

                #Update Inventory
                $getInventoryDetails->update([
                                               'qty' => $totalQty ??'',
                                             ]);
                #Create Inventory History
                $inventoryDataHistory = [
                                            'slug'            => $this->slugServices->smallSlug() ??'',
                                            'inventory_id'    => $request->inventory_id ??'',
                                            'extra_fabric_id' => $extraFabricResponse->id ??'',
                                            'type'            => 5 ??'',
                                            'out_date'        => $this->slugServices->getCurrentDate()??'',
                                            'qty'             =>  $request->qty ??"",
                                            'total_qty'       => $totalQty ??'',
                                            'amount'          =>  round($totalQty * $getInventoryDetails->selling_price,2) ??'',
                                            'added_by'        => $this->apiMaskedServices->userId() ??'',
                                        ];
                $this->inventoryHistory->create($inventoryDataHistory);

                return response()->json([
                                            'status_code'  => $this->success_code,
                                            'status'       => $this->success,
                                            'message'      => 'Extra Fabric Added Successfully !!', 
                                        ],$this->success_code);
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Inventory Details Not Found !!', 
                                        ],$this->error_code);
            }
                
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Store Extra Fabric Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Edit Extra Fabric
     * @param Extra Fabric Details
     * @return response
     */
    public function edit($extraFabricId)
    {
        try{
            $getExtraFabricDetails = $this->extraFabric->whereId($extraFabricId)->first();
            if(!empty($getExtraFabricDetails)){

                $extraFaric = [
                                'id'           => $getExtraFabricDetails->id  ??"",
                                'inventory_id' => $getExtraFabricDetails->inventory_id ??"",
                                'article_no'   => $getExtraFabricDetails->article_no ??"",
                                'mfid'         => $getExtraFabricDetails->mfid ??"",
                                'qty'          => $getExtraFabricDetails->qty??"",
                                'note'         => $getExtraFabricDetails->note ??"",
                                'images'       => $getExtraFabricDetails->getInventory->images ??"",
                              ];
                return response()->json([
                                            'status_code'  => $this->success_code,
                                            'status'       => $this->success,
                                            'message'      => 'Extra Fabric Fetched Successfully !!', 
                                            'data'         => $extraFaric
                                        ],$this->success_code);
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Extra Fabric Details Not Found !!', 
                                        ],$this->error_code);
            }
                
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Extra Fabric Details Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Edit Extra Fabric
     * @param Extra Fabric Details
     * @return response
     */
    public function update(CreateExtraFabricRequest $request)
    {
        try{
            $extraFabricDetails  = $this->extraFabric->whereId($request->id)->first();
            if(!empty($extraFabricDetails)){
                $extraFabricData = [
                                        'qty'          => $request->qty??"",
                                        'note'         => $request->note ??"",
                                        'updated_by'   => $this->apiMaskedServices->userId() ??'', 
                                    ];

                $getInventoryDetails = $this->inventory->whereId($extraFabricDetails->inventory_id)->first();
                
                $totalQty = $getInventoryDetails->qty + $extraFabricDetails->qty  - $request->qty;

                #Update Inventory History
                $inventoryDataHistory = [
                                            'qty'             =>  $request->qty ??"",
                                            'total_qty'       => $totalQty ??'',
                                            'amount'          =>  round($totalQty * $getInventoryDetails->selling_price,2) ??'',
                                            'updated_by'      => $this->apiMaskedServices->userId() ??'',
                                        ];
                $this->inventoryHistory->where('extra_fabric_id',$request->id)->update($inventoryDataHistory);
                
                #Update Inventory qty
                $getInventoryDetails->update([
                                                'qty' => $totalQty??'',
                                             ]);

                #Update Extra Fabric
                $this->extraFabric->whereId($request->id)->update($extraFabricData);

                return response()->json([
                                            'status_code'  => $this->success_code,
                                            'status'       => $this->success,
                                            'message'      => 'Extra Fabric Updated Successfully !!', 
                                        ],$this->success_code);
                
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Extra Fabric Details Not Found !!', 
                                        ],$this->error_code);
            }

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Update Extra Fabric Details Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
}
