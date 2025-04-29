<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use App\Services\ApiMaskedServices;
use App\Models\Transport;

class TransportController extends Controller
{
    use StatusTrait;
    
    #Bind the LogServices
    protected $logServices;

    #Bind the ApiMaskedServices 
    protected $apiMaskedServices;
    
    #Bind the Model Transport
    protected $transport;

    #Bind the SlugServices
    protected $slugServices;

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices,Transport $transport,SlugServices $slugServices,ApiMaskedServices $apiMaskedServices)
    {
        $this->transport          = $transport;
        $this->slugServices       = $slugServices;
        $this->logServices        = $logServices;
        $this->apiMaskedServices  = $apiMaskedServices;
    }

    /**
     * @method Get Transport details
     * @param
     * @return Transport list
     */
    public function index(Request $request)
    {
        try{
            $getTransports = $this->transport->select('id','name','contact')->where('status',1)->get();
            
            $transportDetails = [];
            foreach($getTransports as $getTransport)
            {
              $transportDetails[] = [
                                        'id'       => $getTransport->id ??'',
                                        'name'     => $getTransport->name ??'',
                                        'contact'  => $getTransport->contact ??'',
                                    ];
            }
            return response()->json([
                                        'status_code'  => $this->success_code,
                                        'status'       => $this->success,
                                        'message'      => 'Transport Fetched Successfully.', 
                                        'data'         => $transportDetails,
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Transport List Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

}
