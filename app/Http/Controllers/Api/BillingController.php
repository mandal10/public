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
use App\Services\ApiMaskedServices;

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
    
    #Bind the ApiMaskedServices 
    protected $apiMaskedServices;

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices, SlugServices $slugServices, Bill $bill, BillDetail $billDetail,ApiMaskedServices $apiMaskedServices)
    {
        $this->slugServices        = $slugServices;
        $this->logServices         = $logServices;
        $this->billDetail          = $billDetail;
        $this->apiMaskedServices   = $apiMaskedServices;
        $this->bill                = $bill;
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
                                        'id'         => $billDetail->id ??'',
                                        'vendor_id'  => $billDetail->getVendor->company_name ??'',
                                        'bill_no'    => $billDetail->bill_no ??'',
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
            $billDetail = [
                            'slug'           => $this->slugServices->smallSlug() ??'',
                            'vendor_id'      => $request->vendor_id ??'',
                            'bill_no'        => $request->bill_no ??'',
                            'bill_date'      => $request->bill_date ??'',
                            'receiving_date' => $request->receiving_date ??'',
                            'gst'            => $request->gst ??'',
                            'sgst'           => $request->sgst ??'',
                            'cgst'           => $request->cgst ??'',
                            'sub_total'      => $request->sub_total ??'',
                            'discount'       => $request->discount ??'',
                            'tax_amount'     => $request->tax_amount ??'',
                            'freight_amount' => $request->freight_amount ??'',
                            'other_charges'  => $request->other_charges ??'',
                            'net_amount'     => $request->net_amount ??'',
                            'added_by'       => $this->apiMaskedServices->userId() ??'',
                          ];
            $billData = $this->bill->create($billDetail);
            if(count($request->article)){
               foreach($request->article as $article){
                    $articleDetail = [
                                        'bill_id'         => $billData->id ??'',
                                        'artical_no'      => $article->artical_no ??'',
                                        'qty'             => $article->qty ??'',
                                        'buying_price'    => $article->buying_price ??'',
                                        'sub_total_amount'=> $article->sub_total_amount ??'',
                                        'discount'        => $article->discount ??'',
                                        'total_amount'    => $article->total_amount ??'',
                                        'hsn_code'        => $article->hsn_code ??'',
                                        'added_by'        => $this->apiMaskedServices->userId() ??'',
                                     ];
                    $this->billDetail->create($articleDetail);
               }
            }
            
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Bill Created Successfully !!', 
                                    ],$this->success_code);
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
