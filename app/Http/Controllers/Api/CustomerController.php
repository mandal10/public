<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use App\Models\Customer;
use App\Http\Requests\Api\CreateCustomerRequest;
use App\Services\ApiMaskedServices;

class CustomerController extends Controller
{
    use StatusTrait;
    
    #Bind log services
    protected $logServices;

    #Bind Slug Services
    protected $slugServices;
    
    #Bind Customer Model 
    protected $customer;

    #Bind ApiMasked Services 
    protected $apiMaskedServices;
    
    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices, SlugServices $slugServices, Customer $customer,ApiMaskedServices $apiMaskedServices)
    {
        $this->customer             = $customer;
        $this->slugServices         = $slugServices;
        $this->logServices          = $logServices;
        $this->apiMaskedServices    = $apiMaskedServices;
    }

    /**
     * @method Get Customer List
     * @param
     * @return Customer list
     */
    public function index(Request $request)
    {
        try{
           # $customerQuery = $this->customer->select('id','name','customer_id','avtar','contact')->where('added_by',$this->apiMaskedServices->userId())->latest();
            $customerQuery = $this->customer->select('id','name','customer_id','avtar','contact')->latest();
            $serachKey = $request->search;
            if($serachKey){
                $customerQuery->where(function($customerQuery) use ($serachKey){
                    $customerQuery->where('name','like',"%{$serachKey}%")
                                  ->orWhere('contact','like',"%{$serachKey}%")
                                  ->orWhere('customer_id','like',"%{$serachKey}%");
                });
            }
            $customerDetails = $customerQuery->paginate($request->per_page,['*'],'page',$request->page_no);
            $vendorDetails = [];
            $customerDetailList = [];
            foreach($customerDetails as $customerDetail)
            {
              $customerDetailList[] = [
                                        'id'                         => $customerDetail->id ??'',
                                        'name'                       => $customerDetail->name ??'',
                                        'customer_id'                => $customerDetail->customer_id ??'',
                                        'avtar'                      => $customerDetail->avtar ??'',
                                        'contact'                    => $customerDetail->contact ??'',
                                      ];
            }
            return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Customer List Fetched Successfully !!', 
                                        'data'          => $customerDetailList,
                                        'totalCustomer'=>$customerQuery->count(),
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Customer List Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Create Customer 
     * @param Customer Details
     * @return response 
     */
    public function store(CreateCustomerRequest $request)
    {
        try{
           $customerData = [
                            'slug'=> $this->slugServices->smallSlug()  ??'',
                            'customer_id'=> strtoupper(substr($request->name, 0, 3)).'_'.str_pad($this->customer->count()+1, 4, '0', STR_PAD_LEFT) ??'',
                            'name'=> $request->name ??'',
                            //'email'=> $request->email ??'',
                            'contact'=> $request->contact ??'',
                            'city'=> $request->city ??'',
                           // 'state'=> $request->state ??'',
                            'avtar'=> $request->avtar ??'',
                            'physique_image'=> $request->physique_image ?? null,
                            //'address'=> $request->address ??'',
                            'added_by'=> $this->apiMaskedServices->userId() ??'',
                           ];

            $getCustomer = $this->customer->create($customerData);
           return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Customer Created Successfully !!', 
                                        'customer_id'   => $getCustomer->id ??'',
                                        'show_customer_id'   => $getCustomer->customer_id ??'',
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Create Customer Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get Customer Details
     * @param
     * @return Customer list
     */
    public function view($customerId)
    {
        try{
            $customerDetail = $this->customer->select('id','name','customer_id','city','contact','physique_image','avtar')->whereId($customerId)->first();
            if(!empty($customerDetail)){
                $customerDetailList = [
                                        'id'                 => $customerDetail->id ??'',
                                        'name'               => $customerDetail->name ??'',
                                        'customer_id'        => $customerDetail->customer_id ??'',
                                        'city'               => $customerDetail->city ??'',
                                        'contact'            => $customerDetail->contact ??'',
                                        'avtar'              => $customerDetail->avtar ??'',
                                        'physique_image'     => json_decode($customerDetail->physique_image) ??'',
                                      ];
                return response()->json([
                                            'status_code'   => $this->success_code,
                                            'status'        => $this->success,
                                            'message'       => 'Customer Details Fetched Successfully !!', 
                                            'data'          => $customerDetailList,
                                        ],$this->success_code);
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Customer Not Found !!', 
                                        ],$this->error_code);
            }
            
        
            
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Customer Details Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Update Customer 
     * @param Customer Details
     * @return response 
     */
    public function update(CreateCustomerRequest $request)
    {
        try{

            $customerData =  [
                               'name'           => $request->name ??'',
                               'contact'        => $request->contact ??'',
                               'city'           => $request->city ??'',
                               'avtar'          => $request->avtar ??'',
                               'physique_image' => $request->physique_image ?? null,
                               'updated_by'     => $this->apiMaskedServices->userId() ??'',
                             ];

           $this->customer->whereId($request->id)->update($customerData);
           return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Customer Updated Successfully !!', 
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Update Customer Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get Customer List witout pagination
     * @param
     * @return Customer list
     */
    public function getCustomers()
    {
        try{
            #$customerDetails = $this->customer->select('id','name','customer_id','is_measurment_done_once')->where('added_by',$this->apiMaskedServices->userId())->get();
            $customerDetails = $this->customer->select('id','name','customer_id','is_measurment_done_once','contact','avtar')->get();
            $customerDetailList = [];
            foreach($customerDetails as $customerDetail)
            {
              $customerDetailList[] = [
                                        'id'                         => $customerDetail->id ??'',
                                        'name'                       => $customerDetail->name ??'',
                                        'customer_id'                => $customerDetail->customer_id ??'',
                                        'contact'                    => $customerDetail->contact ??'',
                                        'avtar'                      => $customerDetail->avtar ??'',
                                        'measurment_status'          => $customerDetail->is_measurment_done_once ??'',
                                      ];
            }
            return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Customer List Fetched Successfully !!', 
                                        'data'          => $customerDetailList,
                                        'totalCustomer' => $customerDetails->count(),
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Customer List Without Pagination Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

}
