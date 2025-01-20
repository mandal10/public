<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use Illuminate\Support\Facades\Auth;
use App\Models\Inventory;
use App\Models\InventoryStock;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    use StatusTrait;
    
    #Bind the log services
    protected $logServices;
    
    #Bind the Model Inventory
    protected $inventory;
    
    #Bind the Model InventoryStock
    protected $inventoryStock;

    #Bind the Model SlugServices
    protected $slugServices;

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices,Inventory $inventory,SlugServices $slugServices,InventoryStock $inventoryStock)
    {
        $this->inventory          = $inventory;
        $this->slugServices       = $slugServices;
        $this->logServices        = $logServices;
        $this->inventoryStock     = $inventoryStock;
    }

    /**
     * @method Get Inventory details
     * @param
     * @return vendor list
     */
    public function index()
    {
        try{
            $inventoryDetails = $this->inventory->select('id','vendor_id','mfid','artical_no','qty','selling_price','images')->get();
            
            $inventoryItemDetail = [];
            foreach($inventoryDetails as $inventoryDetail)
            {
              $inventoryItemDetail[] = [
                                            'id'               => $inventoryDetail->id ??'',
                                            'vendor_id'        => $inventoryDetail->vendor_id ??'',
                                            'mfid'             => $inventoryDetail->mfid ??'',
                                            'artical_no'       => $inventoryDetail->artical_no ??'',
                                            'qty'              => $inventoryDetail->qty ??'',
                                            'selling_price'    => $inventoryDetail->selling_price ??'',
                                            'images'           => $inventoryDetail->images ??'',
                                        ];
            }
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Inventory Fetched Successfully !!', 
                                        'totalPrice'         => $inventoryDetails->sum('selling_price'),
                                        'totalItems'         => count($inventoryDetails),
                                        'totalQty'           => $inventoryDetails->sum('qty'),
                                        'data'               => $inventoryItemDetail,
                                    ]);
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Get Inventory Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ]);
        }
    }
    
    /**
     * @method Create Inventory 
     * @param artical details
     * @return add new artical
     */
    public function create(Request $request)
    {
        try{
            
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Create Inventory Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ]);
        }
    }

    
    /**
     * @method Edit Inventory 
     * @param
     * @return Edit Inventory
     */
    public function edit()
    {
        try{
            
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Edit Inventory Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ]);
        }
    }

    /**
     * @method Update Inventory 
     * @param
     * @return Update Inventory
     */
    public function update()
    {
        try{
            
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Update Inventory Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ]);
        }
    }

    /**
     * @method Restock Inventory 
     * @param
     * @return Restock Inventory artical
     */
    public function restock()
    {
        try{
            
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Restock Inventory Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ]);
        }
    }
}
