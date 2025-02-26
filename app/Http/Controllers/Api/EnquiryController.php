<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use App\Services\ApiMaskedServices;
use App\Models\Enquiry;
use App\Services\UploadImage;
use App\Http\Requests\Api\CreateEnquiryRequest;
use App\Http\Requests\Api\UploadAudioRequest;
use Carbon\Carbon;
use App\Http\Requests\Api\UploadVideoRequest;

class EnquiryController extends Controller
{
    use StatusTrait;
    
    #Bind the log services
    protected $logServices;

    #Bind the Model SlugServices
    protected $slugServices;
    
    #Bind the Model Enquiry
    protected $enquiry;
    
    #Bind upload file services
    protected $uploadImage;

    #Bind the ApiMaskedServices 
    protected $apiMaskedServices;

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices, SlugServices $slugServices, Enquiry $enquiry,ApiMaskedServices $apiMaskedServices, UploadImage $uploadImage)
    {
        $this->slugServices      = $slugServices;
        $this->logServices       = $logServices;
        $this->enquiry           = $enquiry;
        $this->uploadImage       = $uploadImage;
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
            $getEnquiries = $this->enquiry->where('user_id',$this->apiMaskedServices->userId())->latest()->get();
            $enquiryList = [];
            foreach($getEnquiries as $getEnquiry){
                $enquiryList[] = [
                                   'id'              => $getEnquiry->id ??"",
                                   'name'            => $getEnquiry->getUser->name ??"",
                                   'avtar'           => $getEnquiry->getUser->avtar ??"",
                                   'enq_photo'       => json_decode($getEnquiry->enq_photo) ??"",
                                   'enq_audio'       => json_decode($getEnquiry->enq_audio) ??"",
                                   #'enq_description' => $getEnquiry->enq_description ??"",
                                   'status'          => ($getEnquiry->status == 1)? "Resolved": "Pending" ??"",
                                   'created_at'      => Carbon::parse($getEnquiry->getRawOriginal('created_at'))->format('Y-m-d H:i') ??'', 
                                 ];
            }
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Enquiry List Fetched Successfully !!', 
                                        'data'               => $enquiryList,
                                        'basepath'           => $this->imageBaseurl,
                                    ],$this->success_code);
        }catch(\Throwable $e){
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
    public function store(CreateEnquiryRequest $request)
    {
        try{
            $enquiryData =  [   
                               'slug'                => $this->slugServices->smallSlug() ??'',
                               'user_id'             => $this->apiMaskedServices->userId() ??'',
                               'enq_photo'           => $request->enq_photo ??'',
                               'enq_audio'           => $request->enq_audio ??'',
                               #'enq_description'     => $request->enq_description ??'',
                            ];
            $this->enquiry->create($enquiryData);               
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Enquiry Added Successfully !!', 
                                    ],$this->success_code); 
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Create Enquiry Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    

    /**
     * @method Uplaod Audio 
     * @param 
     * @return Audio response
     */
    public function uploadAudio(UploadAudioRequest $request)
    {
        try{
            $audioPath = $this->uploadImage->uploadToS3($request->type,$request->audio);

            return response()->json([
                                        'status_code'  => $this->success_code,
                                        'status'       => $this->success,
                                        'message'      => 'Audio Uploded Successfully !!', 
                                        'data'         => $audioPath,
                                        'basePath'     => $this->imageBaseurl ??'',
                                    ],$this->success_code);

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Upload audio Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Uplaod Video 
     * @param 
     * @return Video response
     */
    public function uploadVideo(UploadVideoRequest $request)
    {
        try{
            $videoPath = $this->uploadImage->uploadToS3($request->type,$request->video);
             
            return response()->json([
                                        'status_code'  => $this->success_code,
                                        'status'       => $this->success,
                                        'message'      => 'Video Uploded Successfully !!', 
                                        'data'         => $videoPath,
                                        'basePath'     => $this->imageBaseurl ??'',
                                    ],$this->success_code);

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Upload Video Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    
}
