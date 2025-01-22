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
use App\Services\ApiMaskedServices;
use App\Http\Requests\Api\InventoryCreateRequest;
use App\Services\UploadImage;
use App\Http\Requests\Api\InventoryImageRequest;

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
    
    #Bind the ApiMaskedServices 
    protected $apiMaskedServices;
    
    #Bind upload file services
    protected $uploadImage;

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices,Inventory $inventory,SlugServices $slugServices,InventoryStock $inventoryStock,ApiMaskedServices $apiMaskedServices,UploadImage $uploadImage)
    {
        $this->inventory          = $inventory;
        $this->uploadImage        = $uploadImage;
        $this->slugServices       = $slugServices;
        $this->logServices        = $logServices;
        $this->inventoryStock     = $inventoryStock;
        $this->apiMaskedServices  = $apiMaskedServices;
    }

    /**
     * @method Get Inventory details
     * @param
     * @return vendor list
     */
    public function index()
    {
        try{
            $inventoryDetails = $this->inventory->select('id','vendor_id','mfid','article_no','qty','selling_price','images')->get();
            
            $inventoryItemDetail = [];
            foreach($inventoryDetails as $inventoryDetail)
            {
              $inventoryItemDetail[] = [
                                            'id'               => $inventoryDetail->id ??'',
                                            'vendor_id'        => $inventoryDetail->vendor_id ??'',
                                            'mfid'             => $inventoryDetail->mfid ??'',
                                            'article_no'       => $inventoryDetail->article_no ??'',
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
                                        'basePath'           => $this->imageBaseurl ??'',
                                    ],$this->success_code);
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Get Inventory Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method store Inventory 
     * @param article details
     * @return add new article
     */
    public function store(InventoryCreateRequest $request)
    {
        try{
            $getInventoryDetails = $this->inventory->where('article_no',$request->article_no)->first();

            if(empty($getInventoryDetails)){
                
                $inventoryDetails = [
                                        'slug'              => $this->slugServices->smallSlug() ??'',
                                        'vendor_id'         => $request->vendor_id ??'',
                                        'article_name'      => $request->article_name ??'',
                                        'mfid'              => $request->mfid ??'',
                                        'article_no'        => $request->article_no ??'',
                                        'qr_code'           => $request->article_no ??'',
                                        'qty'               => $request->qty ??'',
                                        'alert_level'       => $request->alert_level ??'',
                                        'buying_price'      => $request->buying_price ??'',
                                        'selling_price'     => $request->selling_price ??'',
                                        'margin_by_time'    => $request->margin_by_time ??'',
                                        'margin_by_amount'  => $request->margin_by_amount ??'',
                                        'block_no'          => $request->block_no ??'',
                                        'images'            => $request->article_image ??'',
                                        'added_by'          => $this->apiMaskedServices->userId() ??'',
                                    ];
                $getInventory = $this->inventory->create($inventoryDetails);
                
                $inventoryStockDetails = [
                                            'slug'              => $this->slugServices->smallSlug() ??'',
                                            'inventory_id'      => $getInventory->id ??'',
                                            'vendor_id'         => $request->vendor_id ??'',
                                            'bill_no'           => $request->bill_no ??'',
                                            'article_no'        => $request->article_no ??'',
                                            'qty'               => $request->qty ??'',
                                            'alert_level'       => $request->alert_level ??'',
                                            'buying_price'      => $request->buying_price ??'',
                                            'selling_price'     => $request->selling_price ??'',
                                            'margin_by_time'    => $request->margin_by_time ??'',
                                            'margin_by_amount'  => $request->margin_by_amount ??'',
                                            'block_no'          => $request->block_no ??'',
                                            'total_amount'      => $request->total_amount ??'',
                                            'stock_type'        => 1 ??'',
                                            'added_by'          => $this->apiMaskedServices->userId() ??'',
                                        ];
                $this->inventoryStock->create($inventoryStockDetails);
                return response()->json([
                                            'status_code'  => $this->success_code,
                                            'status'       => $this->success,
                                            'message'      => 'Inventory Added Successfully !!', 
                                        ],$this->success_code);
            }else{
                
                $restockData =  [
                                    'slug'              => $this->slugServices->smallSlug() ??'',
                                    'article_name'      => $request->article_name ??'',
                                    'qty'               => $getInventoryDetails->qty + $request->qty ??'',
                                    'alert_level'       => $request->alert_level ??'',
                                    'buying_price'      => $request->buying_price ??'',
                                    'selling_price'     => $request->selling_price ??'',
                                    'margin_by_time'    => $request->margin_by_time ??'',
                                    'margin_by_amount'  => $request->margin_by_amount ??'',
                                    'block_no'          => $request->block_no ??'',
                                    'images'            => $request->article_image ??'',
                                    'updated_by'        => $this->apiMaskedServices->userId() ??'',
                                ];
                $this->inventory->whereId($getInventoryDetails->id)->update($restockData);

                $inventoryStockDetails = [
                                            'slug'              => $this->slugServices->smallSlug() ??'',
                                            'inventory_id'      => $getInventoryDetails->id ??'',
                                            'vendor_id'         => $getInventoryDetails->vendor_id ??'',
                                            'bill_no'           => $request->bill_no ??'',
                                            'article_no'        => $request->article_no ??'',
                                            'qty'               => $request->qty ??'',
                                            'alert_level'       => $request->alert_level ??'',
                                            'buying_price'      => $request->buying_price ??'',
                                            'selling_price'     => $request->selling_price ??'',
                                            'margin_by_time'    => $request->margin_by_time ??'',
                                            'margin_by_amount'  => $request->margin_by_amount ??'',
                                            'block_no'          => $request->block_no ??'',
                                            'total_amount'      => $request->total_amount ??'',
                                            'stock_type'        => 2 ??'',
                                            'added_by'          => $this->apiMaskedServices->userId() ??'',
                                         ];
                $this->inventoryStock->create($inventoryStockDetails);

                return response()->json([
                                            'status_code'  => $this->success_code,
                                            'status'       => $this->success,
                                            'message'      => 'Inventory Restock Successfully !!', 
                                        ],$this->success_code);
                
            }
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Create Inventory Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    

    /**
     * @method Inventory article details
     * @param article no
     * @return article details
     */
    public function getArticle($article_no)
    {
        try{
            $getInventoryDetails = $this->inventory->where('article_no',$article_no)->first();
            if(!empty($getInventoryDetails)){
                $articleDetails = [
                                    'vendor_id'         => $getInventoryDetails->vendor_id ??'',
                                    'article_no'        => $getInventoryDetails->article_no ??'',
                                    'article_name'      => $getInventoryDetails->article_name ??'',
                                    'mfid'              => $getInventoryDetails->mfid ??'',
                                    'qty'               => $getInventoryDetails->qty ??'',
                                    'alert_level'       => $getInventoryDetails->alert_level ??'',
                                    'buying_price'      => $getInventoryDetails->buying_price ??'',
                                    'selling_price'     => $getInventoryDetails->selling_price ??'',
                                    'margin_by_time'    => $getInventoryDetails->margin_by_time ??'',
                                    'margin_by_amount'  => $getInventoryDetails->margin_by_amount ??'',
                                    'block_no'          => $getInventoryDetails->block_no ??'',
                                    'article_image'     => $getInventoryDetails->images ??'',
                                    'basePath'          => $this->imageBaseurl ??'',
                                   ];
                return response()->json([
                                            'status_code'  => $this->success_code,
                                            'status'       => $this->success,
                                            'message'      => 'Article Fetched Successfully !!', 
                                            'data'         => $articleDetails
                                        ],$this->success_code);

            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Article Not Found !!', 
                                        ],$this->error_code);
            }
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Get Article details Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Store Inventory 
     * @param inventory details
     * @return add new inventory
     */
    public function create(Request $request)
    {
        try{
            
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Store Inventory Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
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
                                    ],$this->error_code);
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
                                    ],$this->error_code);
        }
    }

    /**
     * @method Restock Inventory 
     * @param
     * @return Restock Inventory article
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
                                    ],$this->error_code);
        }
    }

    /**
     * @method Upload Inventory Images  
     * @param images
     * @return image url
     */
    public function uploadInventoryImage(InventoryImageRequest $request)
    {
        try{
            
            $imagePath = $this->uploadImage->uploadToS3('Inventory',$request->article_image);
            return response()->json([
                                        'status_code'  => $this->success_code,
                                        'status'       => $this->success,
                                        'message'      => 'Image Uploded Successfully !!', 
                                        'data'         => $imagePath,
                                        'basePath'     => $this->imageBaseurl ??'',
                                    ],$this->success_code);
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Upload Inventory Image Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

}
