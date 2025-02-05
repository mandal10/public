<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use App\Services\ApiMaskedServices;
use App\Models\Vendor;
use App\Http\Requests\Api\VendorCreateRequest;
use Illuminate\Support\Facades\Auth;

class VendorController extends Controller
{
    use StatusTrait;
    
    #Bind the LogServices
    protected $logServices;

    #Bind the ApiMaskedServices 
    protected $apiMaskedServices;
    
    #Bind the Model Vendor
    protected $vendor;

    #Bind the SlugServices
    protected $slugServices;

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices,Vendor $vendor,SlugServices $slugServices,ApiMaskedServices $apiMaskedServices)
    {
        $this->vendor             = $vendor;
        $this->slugServices       = $slugServices;
        $this->logServices        = $logServices;
        $this->apiMaskedServices  = $apiMaskedServices;
    }
    
    /**
     * @method Get vendor details
     * @param
     * @return vendor list
     */
    public function index(Request $request)
    {
        try{
            $vendorsQuery = $this->vendor->select('id','company_name','gstin','pan','status')->latest();
            $serachKey = $request->search;
            if($serachKey){
                $vendorsQuery->where(function($vendorsQuery) use ($serachKey){
                    $vendorsQuery->where('company_name','like',"%{$serachKey}%")
                    ->orWhere('pan','like',"%{$serachKey}%")
                    ->orWhere('gstin','like',"%{$serachKey}%");
                });
            }
            $vendors = $vendorsQuery->paginate($request->per_page,['*'],'page',$request->page_no);
            $vendorDetails = [];
            foreach($vendors as $vendor)
            {
              $vendorDetails[] = [
                                   'id'           => $vendor->id ??'',
                                   'company_name' => $vendor->company_name ??'',
                                   'gstin'        => $vendor->gstin ??'',
                                   'status'       => $vendor->status ??'',
                                 ];
            }
            return response()->json([
                                        'status_code'  => $this->success_code,
                                        'status'       => $this->success,
                                        'message'      => 'Vendor Fetched Successfully !', 
                                        'totalVendors' => $vendors->total() ??0,
                                        'data'         => $vendorDetails,
                                    ],$this->success_code);
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Get Vendor Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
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
     * @method Create new vendor
     * @param vendor details
     * @return response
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
                             'registration_date' => $request->registration_date ??'',
                             'added_by'          => $this->apiMaskedServices->userId() ??'',
                            ]; 
            $this->vendor->create($vendorDetail);
            return response()->json([
                                        'status_code'  => $this->success_code,
                                        'status'       => $this->success,
                                        'message'      => 'Vendor Created Successfully !!', 
                                    ],$this->success_code);

        }catch(\Exception $e){ 
            $this->logServices->createErrorLog("Create Vendor Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Edit vendor
     * @param vendor id
     * @return response with detail
     */
    public function edit($id)
    {
        try{
            $getVendorDetails = $this->vendor->whereId($id)->first(); 
            if(!empty($getVendorDetails)){
                $vendorDetail = [
                                    'company_name'      => $getVendorDetails->company_name ??'',
                                    'account_head_name' => $getVendorDetails->account_head_name ??'',
                                    'gstin'             => $getVendorDetails->gstin ??'',
                                    'contact_no'        => $getVendorDetails->contact_no ??'',
                                    'address'           => $getVendorDetails->address ??'',
                                    'state'             => $getVendorDetails->state ??'',
                                    'city'              => $getVendorDetails->city ??'',
                                    'gst_state'         => $getVendorDetails->gst_state ??'',
                                    'pan'               => $getVendorDetails->pan ??'',
                                    'status'            => $getVendorDetails->status ??'',
                                    'registration_date' => $getVendorDetails->registration_date ??'',
                                ];
                return response()->json([
                                            'status_code'  => $this->success_code,
                                            'status'       => $this->success,
                                            'message'      => 'Vendor Fetched Successfully !!',
                                            'data'         => $vendorDetail,
                                        ],$this->success_code);
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Vendor Not Found !!', 
                                        ],$this->error_code);
            }
            
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Edit Vendor Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Update vendor
     * @param vendor details
     * @return response
     */
    public function update(VendorCreateRequest $request)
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
                                'registration_date' => $request->registration_date ??'',
                                'updated_by'        => $this->apiMaskedServices->userId() ??'',
                            ]; 
            $this->vendor->whereId($request->id)->update($vendorDetail);
            return response()->json([
                                        'status_code'  => $this->success_code,
                                        'status'       => $this->success,
                                        'message'      => 'Vendor Updated Successfully !!', 
                                    ],$this->success_code);
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Update Vendor Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      =>'Something went wrong', 
                                    ],$this->error_code);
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
     * @method Delete Vendor
     * @param vendor id
     * @return response
     */
    public function delete(Request $request)
    {
        try{

            $vendor = $this->vendor->whereId($request->id)->first();
            if(!empty($vendor)){
                $vendor->delete();
                return response()->json([
                                            'status_code'  => $this->success_code,
                                            'status'       => $this->success,
                                            'message'      => 'Vendor Deleted Successfully !!', 
                                        ],$this->success_code);
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Vendor Not Found !!', 
                                        ],$this->error_code);
            }
            
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Delete Vendor Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      =>'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Update the vendor status
     * @param status, verndor id
     * @return response
     */
    public function updateStatus(Request $request)
    {
        try{
            $getVendorDetails = $this->vendor->whereId($request->id)->first();
            if(!empty($getVendorDetails)){
                $vendorDetail = [
                                    'status'      => $request->status ?? 0,
                                    'updated_by'  => $this->apiMaskedServices->userId() ??'',
                                ]; 
                $getVendorDetails->update($vendorDetail);
                return response()->json([
                                            'status_code'  => $this->success_code,
                                            'status'       => $this->success,
                                            'message'      => 'Vendor Status Updated Successfully !!', 
                                        ],$this->success_code); 
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Vendor Not Found !!', 
                                        ],$this->error_code);
            }
             
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Update Vendor Status Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get vendor details
     * @param
     * @return vendor list
     */
    public function getVendorList()
    {
        try{
            $vendors = $this->vendor->select('id','company_name','gstin','status')->latest()->get();
            $vendorDetails = [];
            foreach($vendors as $vendor)
            {
              $vendorDetails[] = [
                                   'id'           => $vendor->id ??'',
                                   'company_name' => $vendor->company_name ??'',
                                   'gstin'        => $vendor->gstin ??'',
                                   'status'       => $vendor->status ??'',
                                 ];
            }
            return response()->json([
                                        'status_code'  => $this->success_code,
                                        'status'       => $this->success,
                                        'message'      => 'Vendor Fetched Successfully !', 
                                        'totalVendors' => count($vendors) ??0,
                                        'data'         => $vendorDetails,
                                    ],$this->success_code);
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Get Vendor List Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
}
