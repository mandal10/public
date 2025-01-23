<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use App\Models\BillDetail;
use App\Models\Bill;
use App\Http\Requests\Api\CreateBillRequest;

class BillingController extends Controller
{
    use StatusTrait;
    
    #Bind the log services
    protected $logServices;

    #Bind the Model SlugServices
    protected $slugServices;
    
    #Bind the Model Bill
    protected $bill;
    
    #Bind the Model BillDetail
    protected $billDetail;

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices, SlugServices $slugServices, Bill $bill, BillDetail $billDetail)
    {
        $this->slugServices     = $slugServices;
        $this->logServices      = $logServices;
        $this->billDetail       = $billDetail;
        $this->bill             = $bill;
    }
    
    /**
     * @method Get Inventory details
     * @param
     * @return vendor list
     */
    public function index()
    {
        try{
            $billDetails = $this->bill->select('id','vendor_id','bill_no')->get();
            
            $billItemDetail = [];
            foreach($billDetails as $billDetail)
            {
              $billItemDetail[] = [
                                            'id'               => $billDetail->id ??'',
                                            'vendor_id'        => $billDetail->getVendor->company_name ??'',
                                            'bill_no'          => $billDetail->bill_no ??'',
                                        ];
            }
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Bill List Fetched Successfully !!', 
                                        'totalBill'          => count($billDetails),
                                        'data'               => $billItemDetail,
                                    ],$this->success_code);
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Get Bill List  Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Store Bill
     * @param
     * @return
     */
    public function store(CreateBillRequest $request)
    {
        try{
            
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Store Bill Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
}
