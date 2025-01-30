<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use App\Services\ApiMaskedServices;
use App\Models\Enquiry;

class EnquiryController extends Controller
{
    use StatusTrait;
    
    #Bind the log services
    protected $logServices;

    #Bind the Model SlugServices
    protected $slugServices;
    
    #Bind the Model Enquiry
    protected $enquiry;
    
    #Bind the ApiMaskedServices 
    protected $apiMaskedServices;

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices, SlugServices $slugServices, Enquiry $enquiry,ApiMaskedServices $apiMaskedServices)
    {
        $this->slugServices      = $slugServices;
        $this->logServices       = $logServices;
        $this->enquiry           = $enquiry;
        $this->apiMaskedServices = $apiMaskedServices;
    }
    
    /**
     * @method Get user enquiry List
     * @param
     * @return Enquiry List
     */
    public function index()
    {
        try{
            $getEnquiries = $this->enquiry->where('user_id',$this->apiMaskedServices->userId())->get();
            $enquiryList = [];
            foreach($getEnquiries as $getEnquiry){
                $enquiryList[] = [
                                   'id'              => $getEnquiry->id ??"",
                                   'enq_photo'       => json_decode($getEnquiry->enq_photo) ??"",
                                   'enq_audio'       => json_decode($getEnquiry->enq_audio) ??"",
                                   'enq_description' => $getEnquiry->enq_description ??"",
                                 ];
            }
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Enquiry List Fetched Successfully !!', 
                                        'data'               => $enquiryList,
                                    ],$this->success_code);
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Get Enquiry List  Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Create enquiry
     * @param
     * @return Enquiry response
     */
    public function store()
    {
        try{
            
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Create Enquiry Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    
}
