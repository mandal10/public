<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use App\Models\Item;

class ItemController extends Controller
{
    use StatusTrait;
    
    #Bind the log services
    protected $logServices;

    #Bind the Model SlugServices
    protected $slugServices;
    
    #Bind the Model Item
    protected $item;
    
    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices, SlugServices $slugServices, Item $item)
    {
        $this->item           = $item;
        $this->slugServices   = $slugServices;
        $this->logServices    = $logServices;
    }

    /**
     * @method Get Item details
     * @param
     * @return item list
     */
    public function index()
    {
        try{
            $itemDetails = $this->item->select('id','name','image')->where('status',1)->get();
            
            $itemDataDetail = [];
            foreach($itemDetails as $itemDetail)
            {
              $itemDataDetail[] = [
                                    'id'        => $itemDetail->id ??'',
                                    'name'      => $itemDetail->name ??'',
                                    'image'     => $itemDetail->image ??'',
                                  ];
            }
            return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Item List Fetched Successfully !!', 
                                        'data'          => $itemDataDetail,
                                    ],$this->success_code);
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Get Item List  Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Store Bill details
     * @param bill details
     * @return response
     */
    public function store()
    {
        try{
            
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Get Item List  Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

}
