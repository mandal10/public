<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use App\Models\Tailor;
use App\Services\ApiMaskedServices;
use App\Http\Requests\Api\CreateTailorRequest;

class TailorController extends Controller
{
    use StatusTrait;
    
    #Bind the log services
    protected $logServices;
    
    #Bind the Model Tailor
    protected $tailor;
    
    #Bind the SlugServices
    protected $slugServices;
    
    #Bind the ApiMaskedServices 
    protected $apiMaskedServices;
    

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices, SlugServices $slugServices,Tailor $tailor, ApiMaskedServices $apiMaskedServices)
    {
        $this->tailor               = $tailor;
        $this->logServices          = $logServices;
        $this->slugServices         = $slugServices;
        $this->apiMaskedServices    = $apiMaskedServices;
    }
    
    /**
     * @method Get Tailor List
     * @param pagination and search
     * @return Tailor list
     */
    public function index(Request $request)
    {
        try{
            $tailorQuery = $this->tailor->select('id','name','contact','avtar')->latest();
            $serachKey = $request->search;
            if($serachKey){
                $tailorQuery->where(function($tailorQuery) use ($serachKey){
                    $tailorQuery->where('name','like',"%{$serachKey}%");
                });
            }
            $tailorDetails = $tailorQuery->paginate($request->per_page,['*'],'page',$request->page_no);
            $tailorDetailList = [];
            foreach($tailorDetails as $tailorDetail)
            {
              $tailorDetailList[] = [
                                        'id'                         => $tailorDetail->id ??'',
                                        'name'                       => $tailorDetail->name ??'',
                                        'contact'                    => $tailorDetail->contact ??'',
                                        'avtar'                      => $tailorDetail->avtar ??'',
                                      ];
            }
            return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Tailor List Fetched Successfully !!', 
                                        'data'          => $tailorDetailList,
                                        'totalCustomer' =>$tailorDetails->count(),
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get tailor list -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get Tailor Details
     * @param tailorId
     * @return Tailor details
     */
    public function view($tailorId)
    {
        try{
            $tailorDetails = $this->tailor->select('id','name','contact','avtar','adhaar','pan','extra_amount','adhaar_img')->first();
            if(!empty($tailorDetails)){
                $data = [
                            'id'                         => $tailorDetails->id ??'',
                            'name'                       => $tailorDetails->name ??'',
                            'contact'                    => $tailorDetails->contact ??'',
                            'avtar'                      => $tailorDetails->avtar ??'',
                            'adhaar'                     => $tailorDetails->adhaar ??'',
                            'pan'                        => $tailorDetails->pan ??'',
                            'extra_amount'               => $tailorDetails->extra_amount ??'',
                            'adhaar_img'                 => $tailorDetails->adhaar_img ??'',
                        ];
                return response()->json([
                                           'status_code'   => $this->success_code,
                                           'status'        => $this->success,
                                           'message'       => 'Tailor Details Fetched Successfully.', 
                                           'data'          => $data,
                                        ],$this->success_code);
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'No Data Found', 
                                        ],$this->error_code);
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get tailor list -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    

    /**
     * @method create Tailor 
     * @param 
     * @return response
     */
    public function store(CreateTailorRequest $request)
    {
        try{
            $tailorDetails = [
                                'slug'         => $this->slugServices->smallSlug() ??'',
                                'name'         => $request->name ??"",
                                'email'        => $request->email ??"",
                                'contact'      => $request->contact ??"",
                                'adhaar'       => $request->adhaar ??"",
                                'pan'          => $request->pan ??"",
                                'address'      => $request->address ??"",
                                'extra_amount' => $request->extra_amount ??"",
                                'avtar'        => $request->avtar ??"",
                                'adhaar_img'   => $request->adhaar_img ??"",
                             ];
            $this->tailor->create($tailorDetails);
            return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Tailor Created Successfully.', 
                                        'data'          => $data,
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Create tailor list -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
}
