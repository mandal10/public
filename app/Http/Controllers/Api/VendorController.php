<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use App\Models\Vendor;
use App\Http\Requests\Api\VendorCreateRequest;
use Illuminate\Support\Facades\Auth;

class VendorController extends Controller
{
    use StatusTrait;
    
    #Bind the log services
    protected $logServices;
    
    #Bind the Model Vendor
    protected $vendor;

    #Bind the Model SlugServices
    protected $slugServices;

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices,Vendor $vendor,SlugServices $slugServices)
    {
        $this->vendor       = $vendor;
        $this->slugServices = $slugServices;
        $this->logServices  = $logServices;
    }
    
    /**
     * @method Get vendor details
     * @param
     * @return vendor list
     */
    public function index()
    {
        try{
            $vendors = $this->vendor->select('id','company_name','gstin')->get();
            $vendorDetails = [];
            foreach($vendors as $vendor)
            {
              $vendorDetails[] = [
                                   'id'           => $vendor->id ??'',
                                   'company_name' => $vendor->company_name ??'',
                                   'gstin'        => $vendor->gstin ??'',
                                 ];
            }
            return response()->json([
                                        'status' => $this->success,
                                        'message'=>'Vendor Fetched successfully !', 
                                        'data'   => $vendorDetails,
                                    ]);
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Get Vendor Function".$e->getMessage()); 
            return response()->json([
                                        'status'=>$this->error,
                                        'message'=>'Something went wrong', 
                                    ]);
        }
    }

    /**
     * @method
     * @param
     * @return
     */
    public function create()
    {
        try{

        }catch(\Exception $e){

        }
    }

    /**
     * @method
     * @param
     * @return
     */
    public function store(VendorCreateRequest $request)
    {
        try{
            $vendorDetail = [
                             'slug'              => $this->slugServices->smallSlug() ??'',
                             'company_name'      => $request->company_name ??'',
                             'account_head_name' => $request->account_head_name ??'',
                             'gstin'             => $request->gstin ??'',
                             'contact_no'        => $request->contact_no ??'',
                             'address'           => $request->address ??'',
                             'state'             => $request->state ??'',
                             'city'              => $request->city ??'',
                             'gst_state'         => $request->gst_state ??'',
                             'pan'               => $request->pan ??'',
                             'added_by'          => Auth::guard('api')->user()->id ??'',
                            ]; 
            $this->vendor->create($vendorDetail);
            return response()->json([
                                        'status'=>$this->success,
                                        'message'=>'Vendor Created Successfully !!', 
                                    ]);

        }catch(\Exception $e){
            $this->logServices->createErrorLog("Login Function".$e->getMessage()); 
            return response()->json([
                                        'status'=>$this->error,
                                        'message'=>'Something went wrong', 
                                    ]);
        }
    }

    /**
     * @method
     * @param
     * @return
     */
    public function edit()
    {
        try{

        }catch(\Exception $e){

        }
    }

    /**
     * @method
     * @param
     * @return
     */
    public function update()
    {
        try{

        }catch(\Exception $e){

        }
    }

    /**
     * @method
     * @param
     * @return
     */
    public function view()
    {
        try{

        }catch(\Exception $e){

        }
    }

    /**
     * @method
     * @param
     * @return
     */
    public function delete()
    {
        try{

        }catch(\Exception $e){

        }
    }

    /**
     * @method
     * @param
     * @return
     */
    public function updateStatus()
    {
        try{

        }catch(\Exception $e){

        }
    }
}
