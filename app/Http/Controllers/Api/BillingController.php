<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use App\Models\BillDetail;
use App\Models\Bill;
use App\Models\FreightAmount;
use App\Http\Requests\Api\CreateBillRequest;
use App\Services\ApiMaskedServices;
use App\Http\Requests\Api\UpdateBillArticleRequest;
use App\Http\Requests\Api\UpdateBillRequest;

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
    
    #Bind model FreightAmount 
    protected $freightAmount;

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices, SlugServices $slugServices, Bill $bill, BillDetail $billDetail,FreightAmount $freightAmount,ApiMaskedServices $apiMaskedServices)
    {
        $this->bill                = $bill;
        $this->slugServices        = $slugServices;
        $this->logServices         = $logServices;
        $this->billDetail          = $billDetail;
        $this->freightAmount       = $freightAmount;
        $this->apiMaskedServices   = $apiMaskedServices;
    }
    
    /**
     * @method Get bill List
     * @param
     * @return bill list
     */
    public function index(Request $request)
    {
        try{
            $billQuery = $this->bill->select('bills.id as bill_id','vendor_id','bill_no','bills.created_at as created_at')->latest();
            
            $serachKey = $request->search;
            if($serachKey){
                $billQuery->join('vendors','bills.vendor_id','=','vendors.id')->where(function($billQuery) use ($serachKey){
                    $billQuery->where('bills.bill_no','like',"%{$serachKey}%")
                    ->orWhere('vendors.company_name','like',"%{$serachKey}%")
                    ->orWhere('vendors.pan','like',"%{$serachKey}%")
                    ->orWhere('vendors.gstin','like',"%{$serachKey}%");
                });
            }
            
            $billDetails = $billQuery->paginate($request->per_page,['*'],'page',$request->page_no);
            $billItemDetail = [];
            foreach($billDetails as $billDetail)
            {
                $billItemDetail[] = [
                                        'id'         => $billDetail->bill_id ??'',
                                        'vendor_id'  => $billDetail->getVendor->company_name ??'',
                                        'bill_no'    => $billDetail->bill_no ??'',
                                    ];
            }
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Bill List Fetched Successfully !!', 
                                        'totalBill'          => $billDetails->total(),
                                        'data'               => $billItemDetail,
                                    ],$this->success_code);
        }catch(\Throwable $e){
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
                            //'sgst'           => $request->sgst ??'',
                            //'cgst'           => $request->cgst ??'',
                            'sub_total'      => $request->sub_total ??'',
                            'discount'       => $request->discount ??'',
                            'tax_amount'     => $request->tax_amount ??'',
                            'freight_amt'    => $request->freight_amt ??'',
                            'freight_id'     => $request->freight_id ??'',
                            'total_freight_amt' => $request->total_freight_amt ??'',
                            'other_charges'  => $request->other_charges ??'',
                            'net_amount'     => $request->net_amount ??'',
                            'added_by'       => $this->apiMaskedServices->userId() ??'',
                          ];
            $billData = $this->bill->create($billDetail);
            if(count($request->article)){
               foreach($request->article as $getArticle){
                
                    $articleDetail = [
                                        'bill_id'               => $billData->id ??'',
                                        'artical_no'            => $getArticle['artical_no'] ??'',
                                        'no_of_thaan'           => $getArticle['no_of_thaan'] ??'',
                                        'thaan_per_qty'         => $getArticle['thaan_per_qty'] ??'',
                                        'total_qty'             => $getArticle['total_qty'] ??'',
                                        'buying_price'          => $getArticle['buying_price'] ??'',
                                        'sub_total_amount'      => $getArticle['sub_total_amount'] ??'',
                                        'discount'              => $getArticle['discount'] ??'',
                                        'amount_after_discount' => $getArticle['amount_after_discount'] ??'',
                                        'sgst'                  => $getArticle['sgst'] ??'',
                                        'cgst'                  => $getArticle['cgst'] ??'',
                                        'total_amount'          => $getArticle['total_amount'] ??'',
                                        'hsn_code'              => $getArticle['hsn_code'] ??'',
                                        'added_by'              => $this->apiMaskedServices->userId() ??'',
                                     ];
                    $this->billDetail->create($articleDetail);
               }
            }
            
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Bill Created Successfully !!', 
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Store Bill Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get bill Details
     * @param
     * @return bill Details
     */
    public function getBillDetail($billId)
    {
        try{
            $billDetails = $this->bill->whereId($billId)->first();
            if(!empty($billDetails)){

                $billItemDetails = $this->billDetail->where('bill_id',$billDetails->id)->get();

                $billItemData= [];
                $subTotal = 0;
                $totalAmount = 0;
                foreach($billItemDetails as $billItemDetail)
                {
                $subTotal = $subTotal + $billItemDetail->sub_total_amount;
                $totalAmount = $totalAmount+ $billItemDetail->total_amount;

                $billItemData[] = [
                                    'id'                     => $billItemDetail->id ??'',
                                    'artical_no'             => $billItemDetail->artical_no ??'',
                                    'no_of_thaan'            => $billItemDetail->no_of_thaan ??'',
                                    'thaan_per_qty'          => $billItemDetail->thaan_per_qty ??'',
                                    'total_qty'              => $billItemDetail->total_qty ??'',
                                    'buying_price'           => $billItemDetail->buying_price ??'',
                                    'sub_total_amount'       => $billItemDetail->sub_total_amount ??'',
                                    'discount'               => $billItemDetail->discount ??'',
                                    'amount_after_discount'  => $billItemDetail->amount_after_discount ??'',
                                    'sgst'                   => $billItemDetail->sgst ??'',
                                    'cgst'                   => $billItemDetail->cgst ??'',
                                    'total_amount'           => $billItemDetail->total_amount ??'',
                                    'hsn_code'               => $billItemDetail->hsn_code ??'',
                                  ];
                }
                
                $billData = [
                                'id'               => $billDetails->id ??'',
                                'vendor_id'        => $billDetails->vendor_id ??'',
                                'vendor_name'      => $billDetails->getVendor->company_name ??'',
                                'bill_no'          => $billDetails->bill_no ??'',
                                'bill_date'        => $billDetails->bill_date ??'',
                                'receiving_date'   => $billDetails->receiving_date ??'',
                                'gst'              => $billDetails->gst ??'',
                                //'sgst'           => $billDetails->sgst ??'',
                                //'cgst'           => $billDetails->cgst ??'',
                                'sub_total'        => $billDetails->sub_total ??'',
                                'discount'         => $billDetails->discount ??'',
                                'tax_amount'       => $billDetails->tax_amount ??'',
                                'freight_amt'      => $billDetails->freight_amt ??'',
                                'freight_id'       => $billDetails->freight_id ??'',
                                'total_freight_amt' => $billDetails->total_freight_amt ??'',
                                'other_charges'     => $billDetails->other_charges ??'',
                                'net_amount'        =>$billDetails->net_amount ??'',
                            ];

                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Bill Details Fetched Successfully !!', 
                                            'data'               => $billData,
                                            'billItemData'       => $billItemData
                                        ],$this->success_code);
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Bill Not Found !!', 
                                        ],$this->error_code);
            }
            
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Bill List  Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Update bill article
     * @param article details
     * @return response 
     */
    public function updateBillArticle(UpdateBillArticleRequest $request)
    {
        try{
            $billItemData = [
                                'artical_no'            => $request->artical_no ??'',
                                'qty'                   => $request->qty ??'',
                                'buying_price'          => $request->buying_price ??'',
                                'sub_total_amount'      => $request->sub_total_amount ??'',
                                'discount'              => $request->discount ??'',
                                'amount_after_discount' => $request->amount_after_discount ??'',
                                'sgst'                  => $request->sgst ??'',
                                'cgst'                  => $request->cgst ??'',
                                'total_amount'          => $request->total_amount ??'',
                                'hsn_code'              => $request->hsn_code ??'',
                                'updated_by'            => $this->apiMaskedServices->userId() ??'',
                            ];
            $this->billDetail->whereId($request->id)->update($billItemData);

            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Bill Article Details Updated Successfully !!', 
                                        'billItemData'       => $billItemData
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Update Bill Article Details Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Update bill article
     * @param article details
     * @return response 
     */
    public function update(UpdateBillRequest $request)
    {
        try{
            $billDetail = [
                            'vendor_id'      => $request->vendor_id ??'',
                            'bill_no'        => $request->bill_no ??'',
                            'bill_date'      => $request->bill_date ??'',
                            'receiving_date' => $request->receiving_date ??'',
                            'gst'            => $request->gst ??'',
                            //'sgst'         => $request->sgst ??'',
                            //'cgst'         => $request->cgst ??'',
                            'sub_total'      => $request->sub_total ??'',
                            'discount'       => $request->discount ??'',
                            'tax_amount'     => $request->tax_amount ??'',
                            'freight_amt'    => $request->freight_amt ??'',
                            'freight_id'     => $request->freight_id ??'',
                            'total_freight_amt' => $request->total_freight_amt ??'',
                            'other_charges'  => $request->other_charges ??'',
                            'net_amount'     => $request->net_amount ??'',
                            'updated_by'     => $this->apiMaskedServices->userId() ??'',
                        ];
            $this->bill->whereId($request->id)->update($billDetail);
            
            #If bill discount is greate then 0 update all bill discount 
            if($request->discount > 0){
                $this->billDetail->where('bill_id',$request->id)->update(['discount'=>$request->discount]); 
            }
 
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Bill Updated Successfully !!', 
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Update Bill Details Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get Bill list Of Vendors
     * @param article details
     * @return response 
     */
    public function getBillDetailOfVendors($vendorId)
    {
        try{
            $billVendorDetails = $this->bill->where('vendor_id',$vendorId)->get();
            

            if(count($billVendorDetails)){
                $billList = [];
                foreach($billVendorDetails as $billVendorDetail){
                    $billList[] =   [
                                     'id'         => $billVendorDetail->id ??"",
                                     'vendor_id'  => $billVendorDetail->vendor_id ??"",
                                     'bill_no'    => $billVendorDetail->bill_no ??"",
                                     'gst'        => $billVendorDetail->gst ??"",
                                     'discount'   => $billVendorDetail->discount ??"",
                                    ];
                }
                
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Bill List Fetched Successfully !!', 
                                            'data'               => $billList
                                        ],$this->success_code);

            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Bill Details Not Found !!', 
                                        ],$this->error_code);
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Bill list Of Vendors".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get Bill Article List
     * @param Bill Id
     * @return response 
     */
    public function getBillArticleList($billId)
    {
        try{
            $getBillDetails = $this->billDetail->where('bill_id',$billId)->get();
            if(count($getBillDetails)){
                $billArticleList = [];
                foreach($getBillDetails as $getBillDetail){
                    $billArticleList[] =[
                                          'id'                    => $getBillDetail->id ??"",
                                          'artical_no'            => $getBillDetail->artical_no ??"",
                                          'no_of_thaan'           => $getBillDetail->no_of_thaan ??'',
                                          'thaan_per_qty'         => $getBillDetail->thaan_per_qty ??'',
                                          'total_qty'             => $getBillDetail->total_qty ??'',
                                          #'qty'                   => $getBillDetail->qty ??"",
                                          'buying_price'          => $getBillDetail->buying_price ??"",
                                          'sub_total_amount'      => $getBillDetail->sub_total_amount ??"",
                                          'discount'              => $getBillDetail->discount ??"",
                                          'amount_after_discount' => $getBillDetail->amount_after_discount ??"",
                                          'sgst'                  => $getBillDetail->sgst ??"",
                                          'cgst'                  => $getBillDetail->cgst ??"",
                                          'total_amount'          => $getBillDetail->total_amount ??"",
                                          'hsn_code'              => $getBillDetail->hsn_code ??"",
                                        ];
                }
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Bill Articles Fetched Successfully !!', 
                                            'data'               => $billArticleList,
                                        ],$this->success_code);

            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Bill Article Details Not Found !!', 
                                        ],$this->error_code);
            }
            
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Bill Article list Of Vendors".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get Bill Article List
     * @param Bill Id
     * @return response 
     */
    public function getFreightList()
    {
        try{
            $getFreightDetails = $this->freightAmount->where('status',1)->get();
            if(count($getFreightDetails)){
                $freightList = [];
                foreach($getFreightDetails as $getFreightDetail){
                    $freightList[] = [
                                        'id'      => $getFreightDetail->id ??'',
                                        'hsn'      => $getFreightDetail->hsn ??'',
                                        'percent'  => $getFreightDetail->percent ??'',
                                     ];
                }
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Freight List Fetched Successfully !!', 
                                            'data'               => $freightList
                                        ],$this->success_code);
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Freight Details Not Found !!', 
                                        ],$this->error_code);
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Freight list ".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Update bill details with article
     * @param
     * @return   
     */
    public function updateBillWithArticle(UpdateBillRequest $request)
    {
        try{

            if($request->discount > 0){
                
                $total_amt = 0;
                $total_tax_amt = 0;
                if(count($request->article)){
                    
                    foreach($request->article as $getArticle){   

                        $article_amt = $getArticle['total_qty'] * $getArticle['buying_price'] ?? 0; #Article total amount

                        $discount_amt = round(($article_amt * $request->discount/100),2) ?? 0; #Discount amount

                        $amt_after_dis = round(($article_amt - $discount_amt),2) ?? 0;  #Amount after discount
                        
                        $total_amt = $total_amt + $amt_after_dis; #Calculate total amt after discount

                        $tax_amt = $amt_after_dis * ($getArticle['sgst'] + $getArticle['cgst'])/100 ?? 0; # tax amount
                        $total_tax_amt = $total_tax_amt  + $tax_amt; #Calculate total tax amount
                        
                        $total_amt_after_gst = $amt_after_dis + $tax_amt;
                         
                        $articleDetail = [
                                            'bill_id'               => $request->id ??'',
                                            'artical_no'            => $getArticle['artical_no'] ??'',
                                            #'qty'                   => $getArticle['qty'] ??'',
                                            'no_of_thaan'           => $getArticle['no_of_thaan'] ??'',
                                            'thaan_per_qty'         => $getArticle['thaan_per_qty'] ??'',
                                            'total_qty'             => $getArticle['total_qty'] ??'',
                                            'buying_price'          => $getArticle['buying_price'] ??'',
                                            'sub_total_amount'      => $article_amt ??'',
                                            'discount'              => $request->discount ??'',
                                            'amount_after_discount' => $amt_after_dis ??'',
                                            'sgst'                  => $getArticle['sgst'] ??'',
                                            'cgst'                  => $getArticle['cgst'] ??'',
                                            'total_amount'          => round($total_amt_after_gst,2) ??'',
                                            'hsn_code'              => $getArticle['hsn_code'] ??'',
                                            'added_by'              => $this->apiMaskedServices->userId() ??'',
                                         ];

                        $this->billDetail->whereId($getArticle['bill_detail_id'])->update($articleDetail);
                    }
                }

                $billDetail = [
                                'vendor_id'      => $request->vendor_id ??'',
                                'bill_no'        => $request->bill_no ??'',
                                'bill_date'      => $request->bill_date ??'',
                                'receiving_date' => $request->receiving_date ??'',
                                'gst'            => $request->gst ??'',
                                'sub_total'      => $total_amt ??'',
                                'discount'       => $request->discount ??'',
                                'tax_amount'     => $total_tax_amt ??'',
                                'freight_amt'    => $request->freight_amt ??'',
                                'freight_id'     => $request->freight_id ??'',
                                'total_freight_amt' => $request->total_freight_amt ??'',
                                'other_charges'  => $request->other_charges ??'',
                                'net_amount'     => round(($total_amt + $total_tax_amt + $request->total_freight_amt + $request->other_charges),2) ?? 0,
                                'updated_by'     => $this->apiMaskedServices->userId() ??'',
                              ];
                $this->bill->whereId($request->id)->update($billDetail);
                
            }else{
                $total_amt = 0;
                $total_tax_amt = 0;
                if(count($request->article)){
                    
                    foreach($request->article as $getArticle){

                        $article_amt = $getArticle['total_qty'] * $getArticle['buying_price'] ?? 0; #Article total amount

                        $discount_amt = round(($article_amt * $getArticle['discount']/100),2) ?? 0; #Discount amount

                        $amt_after_dis = round(($article_amt - $discount_amt),2) ?? 0; #Amount after discount
                        
                        $total_amt = $total_amt + $amt_after_dis; #Calculate total amt after discount

                        $tax_amt = $amt_after_dis * ($getArticle['sgst'] + $getArticle['cgst'])/100 ?? 0; # tax amount
                        $total_tax_amt = $total_tax_amt  + $tax_amt; #Calculate total tax amount
                        
                        $total_amt_after_gst =$amt_after_dis + $tax_amt;
                         
                        $articleDetail = [
                                            'bill_id'               => $request->id ??'',
                                            'artical_no'            => $getArticle['artical_no'] ??'',
                                            #'qty'                   => $getArticle['qty'] ??'',
                                            'no_of_thaan'           => $getArticle['no_of_thaan'] ??'',
                                            'thaan_per_qty'         => $getArticle['thaan_per_qty'] ??'',
                                            'total_qty'             => $getArticle['total_qty'] ??'',
                                            'buying_price'          => $getArticle['buying_price'] ??'',
                                            'sub_total_amount'      => $article_amt ??'',
                                            'discount'              => $getArticle['discount'] ??'',
                                            'amount_after_discount' => $amt_after_dis ??'',
                                            'sgst'                  => $getArticle['sgst'] ??'',
                                            'cgst'                  => $getArticle['cgst'] ??'',
                                            'total_amount'          => round($total_amt_after_gst,2) ??'',
                                            'hsn_code'              => $getArticle['hsn_code'] ??'',
                                            'added_by'              => $this->apiMaskedServices->userId() ??'',
                                        ];

                        $this->billDetail->whereId($getArticle['bill_detail_id'])->update($articleDetail);
                    }
                }

                $billDetail = [
                                'vendor_id'      => $request->vendor_id ??'',
                                'bill_no'        => $request->bill_no ??'',
                                'bill_date'      => $request->bill_date ??'',
                                'receiving_date' => $request->receiving_date ??'',
                                'gst'            => $request->gst ??'',
                                'sub_total'      => $total_amt ??'',
                                'discount'       => $request->discount ??'',
                                'tax_amount'     => $total_tax_amt ??'',
                                'freight_amt'    => $request->freight_amt ??'',
                                'freight_id'     => $request->freight_id ??'',
                                'total_freight_amt' => $request->total_freight_amt ??'',
                                'other_charges'  => $request->other_charges ??'',
                                'net_amount'     => round(($total_amt + $total_tax_amt + $request->total_freight_amt + $request->other_charges),2) ?? 0,
                                'updated_by'     => $this->apiMaskedServices->userId() ??'',
                              ];
                $this->bill->whereId($request->id)->update($billDetail);
            }
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Bill Details Updated Successfully.', 
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Update Bill Details Function".$e->getMessage().'--'.$e->getLine()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    
}  
