<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use App\Models\Garments;

class GarmentController extends Controller
{
    use StatusTrait;
    
    #Bind the log services
    protected $logServices;

    #Bind the Model SlugServices
    protected $slugServices;
    
    #Bind the Model Garments
    protected $garments;
    
    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices, SlugServices $slugServices, Garments $garments)
    {
        $this->garments       = $garments;
        $this->slugServices   = $slugServices;
        $this->logServices    = $logServices;
    }

    /**
     * @method Get Garment List
     * @param
     * @return Garment list
     */
    public function index()
    {
        try{
            $garmentDetails = $this->garments->select('id','name','image','tailor_stiching_price','customer_stiching_price')->where('status',1)->get();
            
            $garmentDataDetail = [];
            foreach($garmentDetails as $garmentDetail)
            {
              $garmentDataDetail[] = [
                                        'id'                         => $garmentDetail->id ??'',
                                        'name'                       => $garmentDetail->name ??'',
                                        'tailor_stiching_price'      => $garmentDetail->tailor_stiching_price ??'',
                                        'customer_stiching_price'    => $garmentDetail->customer_stiching_price ??'',
                                        'image'                      => $garmentDetail->image ??'',
                                     ];
            }
            return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Garment List Fetched Successfully !!', 
                                        'data'          => $garmentDataDetail,
                                    ],$this->success_code);
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Get Garment List Function".$e->getMessage()); 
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
