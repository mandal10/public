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
    public function index()
    {
        try{
            $customerDetails = $this->customer->select('id','name','customer_id')->get();
            
            $customerDetailList = [];
            foreach($customerDetails as $customerDetail)
            {
              $customerDetailList[] = [
                                        'id'                         => $customerDetail->id ??'',
                                        'name'                       => $customerDetail->name ??'',
                                        'customer_id'                => $customerDetail->customer_id ??'',
                                        'avtar'                      => $customerDetail->avtar ??'',
                                      ];
            }
            return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Customer List Fetched Successfully !!', 
                                        'data'          => $customerDetailList,
                                    ],$this->success_code);
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Get Customer List Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get Customer List
     * @param
     * @return Customer list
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

           $this->customer->create($customerData);
           return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Customer Created Successfully !!', 
                                    ],$this->success_code);
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Create Customer Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
}
