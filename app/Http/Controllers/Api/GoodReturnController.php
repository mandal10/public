<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use App\Services\ApiMaskedServices;
use App\Models\GoodReturn;
use App\Models\GoodReturnDetails;
use App\Models\Inventory;
use Carbon\Carbon;
use App\Models\BillDetail;
use App\Models\Bill;
use App\Models\InventoryHistory;
use App\Http\Requests\Api\CreateGoodReturnRequest;
use DB;

class GoodReturnController extends Controller
{
    use StatusTrait;
    
    #Bind the log services
    protected $logServices;
    
    #Bind the Model GoodReturn
    protected $goodReturn;
    
    #Bind the Model GoodReturnDetails
    protected $goodReturnDetails;

    #Bind the Model Inventory
    protected $inventory;

    #Bind the Model SlugServices
    protected $slugServices;
    
    #Bind the ApiMaskedServices 
    protected $apiMaskedServices;
    
    #Bind model InventoryHistory
    protected $inventoryHistory;
    
    #Bind the Model Bill
    protected $bill;
    
    #Bind the Model BillDetail
    protected $billDetail;

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices,Inventory $inventory,SlugServices $slugServices,ApiMaskedServices $apiMaskedServices,GoodReturn $goodReturn,GoodReturnDetails $goodReturnDetails,InventoryHistory $inventoryHistory,Bill $bill, BillDetail $billDetail)
    {
        $this->bill               = $bill;
        $this->inventory          = $inventory;
        $this->billDetail         = $billDetail;
        $this->goodReturn         = $goodReturn;
        $this->logServices        = $logServices;
        $this->slugServices       = $slugServices;
        $this->inventoryHistory   = $inventoryHistory;
        $this->apiMaskedServices  = $apiMaskedServices;
        $this->goodReturnDetails  = $goodReturnDetails;
    }
    
    /**
     * @method
     * @param
     * @return
     */
    public function index()
    {
        try{
            $getGoodReturns = $this->goodReturn->latest()->get();

            $getGoodReturnsList = [];
            foreach($getGoodReturns as $getGoodReturn){
                $getGoodReturnsList[] = [
                                         'id'              => $getGoodReturn->id ??"",
                                         'name'            => $getGoodReturn->getVendor->company_name ??"",
                                         'gstin'           => $getGoodReturn->getVendor->gstin ??"",
                                         'net_amount'      => $getGoodReturn->net_amount ??"",
                                         'created_at'      => Carbon::parse($getGoodReturn->created_at ??"")->format('d-m-y') ??"",
                                        ];
            }
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Good Return List Fetched Successfully !!', 
                                        'data'               => $getGoodReturnsList,
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Good Return List Function".$e->getMessage()); 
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
    public function Store_old(CreateGoodReturnRequest $request)
    {
        try{
            $getInventory = $this->inventory->where([
                                                      'article_no'=>$request->article_no,
                                                      'vendor_id'=>$request->vendor_id
                                                    ])->first();
            if(!empty($getInventory)){

                $goodReturnDetails = $this->goodReturn->create([
                                                                    'slug'                 => $this->slugServices->smallSlug()??'',
                                                                    'inventory_id'         => $getInventory->id ??'',
                                                                    'vendor_id'            => $request->vendor_id ??'',
                                                                    'hsn_code'             => $request->hsn_code ??'',
                                                                    'article_no'           => $request->article_no ??'',
                                                                    'qty'                  => $request->qty ??'',
                                                                    'rate'                 => $request->rate ??'',
                                                                    'total_amount'         => $request->total_amount ??'',
                                                                    'discount'             => $request->discount ??'',
                                                                    'gst'                  => $request->gst ??'',
                                                                    'sub_total_after_gst'  => $request->sub_total_after_gst ??'',
                                                                    'freight_amt'          => $request->freight_amt ??'',
                                                                    'freight_id'           => $request->freight_id ??'',
                                                                    'total_freight_amt'    => $request->total_freight_amt ??'',
                                                                    'other_charges'        => $request->other_charges ??'',
                                                                    'packing'              => $request->packing ??'',
                                                                    'sub_total_before_gst' => $request->sub_total_before_gst ??'',
                                                                    'added_by'             => $this->apiMaskedServices->userId() ??'',
                                                                ]);
                #Update inventory qty
                $getInventory->update([
                                        'qty' => $getInventory->qty - $request->qty ??'',
                                      ]);
                
                $totalQty = $getInventory->qty - $request->qty ??'';

                #Create Inventory History
                $inventoryDataHistory = [
                                            'slug'            => $this->slugServices->smallSlug() ??'',
                                            'inventory_id'    => $getInventory->id ??'',
                                            'good_return_id'  => $goodReturnDetails->id ??'',
                                            'type'            => 4 ??'',
                                            'out_date'        => $this->slugServices->getCurrentDate()??'',
                                            'qty'             => $request->qty ??'',
                                            'total_qty'       => $totalQty ??'',
                                            'amount'          => round($totalQty * $getInventory->selling_price,2) ??'',
                                            'added_by'        => $this->apiMaskedServices->userId() ??'',
                                        ];
                $this->inventoryHistory->create($inventoryDataHistory);

                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Good Return Created Successfully !!', 
                                            //'data'               => $getGoodReturnsList,
                                        ],$this->success_code);   

            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Invalid Article No.', 
                                        ],$this->error_code);
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Store Good Return Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Edit good return
     * @param Good return id
     * @return Good return details
     */
    public function edit_Old($goodReturnId)
    {
        try{
            $getGoodReturns = $this->goodReturn->whereId($goodReturnId)->first();
            if(!empty($getGoodReturns)){

                $goodReturnData = [
                                    'vendor_id'            => $getGoodReturns->vendor_id ??'',
                                    'vendor_name'          => $getGoodReturns->getVendor->company_name ??'',
                                    'hsn_code'             => $getGoodReturns->hsn_code ??'',
                                    'article_no'           => $getGoodReturns->article_no ??'',
                                    'qty'                  => $getGoodReturns->qty ??'',
                                    'rate'                 => $getGoodReturns->rate ??'',
                                    'total_amount'         => $getGoodReturns->total_amount ??'',
                                    'discount'             => $getGoodReturns->discount ??'',
                                    'gst'                  => $getGoodReturns->gst ??'',
                                    'sub_total_after_gst'  => $getGoodReturns->sub_total_after_gst ??'',
                                    'freight_amt'          => $getGoodReturns->freight_amt ??'',
                                    'freight_id'           => $getGoodReturns->freight_id ??'',
                                    'total_freight_amt'    => $getGoodReturns->total_freight_amt ??'',
                                    'other_charges'        => $getGoodReturns->other_charges ??'',
                                    'packing'              => $getGoodReturns->packing ??'',
                                    'sub_total_before_gst' => $getGoodReturns->sub_total_before_gst ??'',
                                  ];
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Good Return Created Successfully !!', 
                                            'data'               => $goodReturnData,
                                        ],$this->success_code);   
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Good Return Not Found !!', 
                                        ],$this->error_code);
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Edit Good Return Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Update good return
     * @param Good return data
     * @return response
     */
    public function update_old(CreateGoodReturnRequest $request)
    {
        try{
            $getGoodReturn = $this->goodReturn->whereId($request->id)->first();
            if(!empty($getGoodReturn)){
                
                $goodReturnData = [
                                    'hsn_code'             => $request->hsn_code ??'',
                                    'qty'                  => $request->qty ??'',
                                    'rate'                 => $request->rate ??'',
                                    'total_amount'         => $request->total_amount ??'',
                                    'discount'             => $request->discount ??'',
                                    'gst'                  => $request->gst ??'',
                                    'sub_total_after_gst'  => $request->sub_total_after_gst ??'',
                                    'freight_amt'          => $request->freight_amt ??'',
                                    'freight_id'           => $request->freight_id ??'',
                                    'total_freight_amt'    => $request->total_freight_amt ??'',
                                    'other_charges'        => $request->other_charges ??'',
                                    'packing'              => $request->packing ??'',
                                    'sub_total_before_gst' => $request->sub_total_before_gst ??'',
                                  ];

                #Get inventory details
                $getInventory = $this->inventory->whereId($getGoodReturn->inventory_id)->first();

                $totalInventory = $getInventory->qty + $getGoodReturn->qty - $request->qty ??'';

                #Update inventory qty
                $getInventory->update([
                                        'qty' => $totalInventory  ??'',
                                      ]);
                #Update Good Return
                $this->goodReturn->whereId($request->id)->update($goodReturnData);
                

                #Update Inventory History
                $inventoryDataHistory = [
                                            'qty'             => $request->qty ??'',
                                            'total_qty'       => $totalInventory ??'',
                                            'amount'          => round($totalInventory * $getInventory->selling_price, 2) ??'',
                                            'updated_by'      => $this->apiMaskedServices->userId() ??'',
                                        ];
                $this->inventoryHistory->where('good_return_id',$request->id)->update($inventoryDataHistory);

                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Good Return Updated Successfully !!', 
                                        ],$this->success_code);
                                        
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Good Return Not Found !!', 
                                        ],$this->error_code);
            }      
            
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Update Good Return Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get Vendor Article from bill
     * @param vendor id
     * @return article list
     */
    public function getVendorArticles($vendorId)
    {
        try{
            $getVendorBills = $this->bill->where('vendor_id',$vendorId)->with(['getBillDetails'])->get();
            if(count($getVendorBills)){
                $articleList = [];
                foreach($getVendorBills as $getVendorBill){
                    if(count($getVendorBill->getBillDetails)){
                        foreach($getVendorBill->getBillDetails as $getBillDetails){
                            $articleList[] = [
                                                'id'                   => $getBillDetails->id ??'',
                                                'bill_id'              => $getBillDetails->bill_id ??'',
                                                'article'              => $getBillDetails->artical_no ??'',
                                                'article_discount'     => $getBillDetails->discount ??'',
                                                'article_qty'          => $getBillDetails->qty ??'',
                                                'article_hsn_code'     => $getBillDetails->hsn_code ??'',
                                                'article_total_amount' => $getBillDetails->total_amount ??'',
                                                'article_buying_price' => $getBillDetails->buying_price ??'',
                                              ]; 
                        }
                    }
                    
                }
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Vendor article list.', 
                                            'data'               => $articleList
                                        ],$this->success_code);
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Vendor Bill Not Found.', 
                                        ],$this->error_code);
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get articles of vendor Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get Bill details from article 
     * @param  article no
     * @return bill details
     */
    public function getBillDetailsOfArticle(Request $request)
    {
        try{
            if(count($request->articleNo)){
                $articleList = [];
                foreach($request->articleNo as $aticle_no){
                    $getBillDetails = $this->billDetail->where('artical_no',$aticle_no)->with(['getBillDetail'])->latest()->first();
                    if(!empty($getBillDetails)){
                        $articleList[] =  [
                                            'id'                   => $getBillDetails->id ??'',
                                            'bill_id'              => $getBillDetails->bill_id ??'',
                                            'article'              => $getBillDetails->artical_no ??'',
                                            'bill_no'              => $getBillDetails->getBillDetail->bill_no ??'',
                                            'tax_amount'           => $getBillDetails->getBillDetail->tax_amount ??'',
                                            'freight_amt'          => $getBillDetails->getBillDetail->freight_amt ??'',
                                            'freight_hsn'          => $getBillDetails->getBillDetail->getFreightAmountDetails->hsn ??'',
                                            'total_freight_amt'    => $getBillDetails->getBillDetail->total_freight_amt ??'',
                                            'other_charges'        => $getBillDetails->getBillDetail->other_charges ??'',
                                            'net_amount'           => $getBillDetails->getBillDetail->net_amount ??'',
                                            'bill_discount'        => $getBillDetails->getBillDetail->discount ??'',
                                            'article_discount'     => $getBillDetails->discount ??'',
                                            'article_qty'          => $getBillDetails->total_qty ??'',
                                            'sgst'                 => $getBillDetails->sgst ??'',
                                            'cgst'                 => $getBillDetails->cgst ??'',
                                            'article_hsn_code'     => $getBillDetails->hsn_code ??'',
                                            'article_total_amount' => $getBillDetails->total_amount ??'',
                                            'article_buying_price' => $getBillDetails->buying_price ??'',
                                          ]; 
                        
                    }
                }
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Bill Details.', 
                                            'data'               => $articleList
                                        ],$this->success_code);
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Please Select Valid Article.', 
                                        ],$this->error_code);
            }
            
            
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Bill details of articles Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Add Good return
     * @param Good return details
     * @return reponse
     */
    public function Store(CreateGoodReturnRequest $request)
    {
        try{
            DB::beginTransaction();
            $getFyYear = $this->getFinancialYear();
            $getBillCount = $this->goodReturn->where('invoice_fy',$getFyYear)->count();

            $billDetail =   [
                                'slug'                  => $this->slugServices->smallSlug() ??'',
                                'vendor_id'             => $request->vendor_id ??'',
                                'gr_number'             => $request->gr_number ??'',
                                'transport_id'          => $request->transport_id ??'',
                                'e_way_bill'            => $request->e_way_bill ??'',
                                'vendor_state'          => $request->vendor_state ??'',
                                'freight_outward'       => $request->freight_outward ??'',
                                'sub_total_before_gst'  => $request->sub_total_before_gst ??'',
                                'tax_amount'            => $request->tax_amount ??'',
                                'sub_total_after_gst'   => $request->sub_total_after_gst ??'',
                                'freight_amt'           => $request->freight_amt ??'',
                                'freight_id'            => $request->freight_id ??'',
                                'total_freight_amt'     => $request->total_freight_amt ?? 0,
                                'packing'               => $request->packing ?? 0,
                                'other_charges'         => $request->other_charges ?? 0,
                                'net_amount'            => $request->net_amount ??'',
                                'invoice_number'        => $getBillCount + 1 ?? '',
                                'invoice_fy'            => $getFyYear ?? '',
                                'added_by'              => $this->apiMaskedServices->userId() ??'',
                          ];
            $goodReturnData = $this->goodReturn->create($billDetail);

            if(count($request->article)){
                $total_amt = 0;
                $total_tax_amt = 0;
                foreach($request->article as $getArticle){

                    $getInventory = $this->inventory->where([
                                                                'article_no'=>$getArticle['article_no'],
                                                                'vendor_id' =>$request->vendor_id
                                                            ])->first();
                    if(!empty($getInventory)){
                        

                        $article_amt = $getArticle['qty'] * $getArticle['buying_price'] ?? 0; #Article total amount

                        $discount_amt = round(($article_amt * $getArticle['discount']/100),2) ?? 0; #Discount amount

                        $amt_after_dis = round(($article_amt - $discount_amt),2) ?? 0;  #Amount after discount
                        
                        $total_amt = $total_amt + $amt_after_dis; #Calculate total amt after discount

                        $tax_amt = $amt_after_dis * ($getArticle['sgst'] + $getArticle['cgst'])/100 ?? 0; # tax amount
                        $total_tax_amt = $total_tax_amt  + $tax_amt; #Calculate total tax amount
                        
                        $total_amt_after_gst = $amt_after_dis + $tax_amt;

                        $articleDetail = [
                                            'good_return_id'        => $goodReturnData->id ??'',
                                            'inventory_id'          => $getInventory->id ?? Null,
                                            'bill_id'               => $getArticle['bill_id'] ?? Null,
                                            'bill_no'               => $getArticle['bill_no'] ??'',
                                            'hsn_code'              => $getArticle['hsn_code'] ??'',
                                            'article_no'            => $getArticle['article_no'] ??'',
                                            'qty'                   => $getArticle['qty'] ??'',
                                            'buying_price'          => $getArticle['buying_price'] ??'',
                                            'sub_total_amount'      => $article_amt ??'',
                                            'discount'              => $getArticle['discount'] ??'',
                                            'amount_after_discount' => $amt_after_dis ??'',
                                            'sgst'                  => $getArticle['sgst'] ??'',
                                            'cgst'                  => $getArticle['cgst'] ??'',
                                            'tax_amount'            => $tax_amt ?? 0,
                                            'total_amount'          => round($total_amt_after_gst,2) ??'',
                                            'added_by'          => $this->apiMaskedServices->userId() ??'',
                                        ];
                        $goddReturnItemDetail = $this->goodReturnDetails->create($articleDetail);

                        #Update inventory qty
                        $totalQty = $getInventory->qty - $getArticle['qty'] ??'';
                        $getInventory->update([
                                                'qty' => $totalQty ??'',
                                              ]);

                        #Create Inventory History
                        $inventoryDataHistory = [
                                                    'slug'                 => $this->slugServices->smallSlug() ??'',
                                                    'inventory_id'         => $getInventory->id ??'',
                                                    'good_return_id'       => $goodReturnData->id ??'',
                                                    'good_return_item_id'  => $goddReturnItemDetail->id ??'',
                                                    'type'                 => 4 ??'',
                                                    'out_date'             => $this->slugServices->getCurrentDate()??'',
                                                    'qty'                  => $getArticle['qty'] ??'',
                                                    'total_qty'            => $totalQty ??'',
                                                    'amount'               => round($totalQty * $getInventory->selling_price,2) ??'',
                                                    'added_by'             => $this->apiMaskedServices->userId() ??'',
                                                ];
                        $this->inventoryHistory->create($inventoryDataHistory);
                    }
                }
            }

            #Update good return with total and tax amount
            $goodReturnData->update([
                                     'tax_amount'=>round($total_tax_amt,2),
                                     'net_amount'=>round(($total_amt + $total_tax_amt + $request->total_freight_amt + $request->other_charges + $request->packing ),2) ?? 0,
                                    ]);
            DB::commit();
            return response()->json([
                                        'status_code'        => $this->success_code,
                                        'status'             => $this->success,
                                        'message'            => 'Good return added successfully !!', 
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Add Good Return Function".$e->getMessage()); 
            DB::rollBack();
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Edit good return
     * @param Good return id
     * @return Good return details
     */
    public function edit($goodReturnId)
    {
        try{
            $getGoodReturns = $this->goodReturn->whereId($goodReturnId)->first();
            
            if(!empty($getGoodReturns)){
                $getGoodReturnDetails = $getGoodReturns->goodReturnDetail()->get();

                $goodReturnData = [
                                    'id'                     => $getGoodReturns->id ??'',
                                    'gr_number'              => $getGoodReturns->gr_number ??'',
                                    'vendor_name'            => $getGoodReturns->getVendor->company_name ??'',
                                    'vendor_id'              => $getGoodReturns->vendor_id ??'',
                                    'transport_id'           => $getGoodReturns->transport_id ??'',
                                    'e_way_bill'             => $getGoodReturns->e_way_bill ??'',
                                    'vendor_state'           => $getGoodReturns->vendor_state ??'',
                                    'freight_outward'        => $getGoodReturns->freight_outward ??'',
                                    'sub_total_before_gst'   => $getGoodReturns->sub_total_before_gst ??'',
                                    'tax_amount'             => $getGoodReturns->tax_amount ??'',
                                    'sub_total_after_gst'    => $getGoodReturns->sub_total_after_gst ??'',
                                    'freight_amt'            => $getGoodReturns->freight_amt ??'',
                                    'freight_id'             => $getGoodReturns->freight_id ??'',
                                    'total_freight_amt'      => $getGoodReturns->total_freight_amt ??'',
                                    'other_charges'          => $getGoodReturns->other_charges ??'',
                                    'packing'                => $getGoodReturns->packing ??'',
                                    'net_amount'             => $getGoodReturns->net_amount ??'',
                                  ];
                $goodReturnDetails = [];
                foreach($getGoodReturnDetails as $getGoodReturnDetail){
                    $goodReturnDetails[] =  [
                                              'id'                => $getGoodReturnDetail->id ??'',
                                              'inventory_id'      => $getGoodReturnDetail->inventory_id ?? '',
                                              'bill_id'           => $getGoodReturnDetail->bill_id ?? '',
                                              'bill_no'           => $getGoodReturnDetail->bill_no ??'',
                                              'hsn_code'          => $getGoodReturnDetail->hsn_code ??'',
                                              'article_no'        => $getGoodReturnDetail->article_no ??'',
                                              'qty'                   => $getGoodReturnDetail->qty ??'',
                                              'buying_price'          => $getGoodReturnDetail->buying_price ??'',
                                              'sub_total_amount'      => $getGoodReturnDetail->sub_total_amount ??'',
                                              'discount'              => $getGoodReturnDetail->discount ??'',
                                              'amount_after_discount' => $getGoodReturnDetail->amount_after_discount ??'',
                                              'sgst'                  => $getGoodReturnDetail->sgst ??'',
                                              'cgst'                  => $getGoodReturnDetail->cgst ??'',
                                              'total_amount'          => $getGoodReturnDetail->total_amount ??'',
                                            ];
                }

                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Good Return Created Successfully !!', 
                                            'data'               => $goodReturnData,
                                            'article_details'    => $goodReturnDetails
                                        ],$this->success_code);   
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Good Return Not Found !!', 
                                        ],$this->error_code);
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Edit Good Return Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    } 

    /**
     * @method Update good return
     * @param Good return data
     * @return response
     */
    public function update(CreateGoodReturnRequest $request)
    {
        try{
            $getGoodReturn = $this->goodReturn->whereId($request->id)->first();
            if(!empty($getGoodReturn)){
                
                $billDetail =   [
                                    'vendor_id'             => $request->vendor_id ??'',
                                    'gr_number'             => $request->gr_number ??'',
                                    'transport_id'          => $request->transport_id ??'',
                                    'e_way_bill'            => $request->e_way_bill ??'',
                                    'vendor_state'          => $request->vendor_state ??'',
                                    'freight_outward'       => $request->freight_outward ??'',
                                    'sub_total_before_gst'  => $request->sub_total_before_gst ??'',
                                    'tax_amount'            => $request->tax_amount ??'',
                                    'sub_total_after_gst'   => $request->sub_total_after_gst ??'',
                                    'freight_amt'           => $request->freight_amt ??'',
                                    'freight_id'            => $request->freight_id ??'',
                                    'total_freight_amt'     => $request->total_freight_amt ?? 0,
                                    'packing'               => $request->packing ?? 0,
                                    'other_charges'         => $request->other_charges ?? 0,
                                    'net_amount'            => $request->net_amount ??'',
                                    'updated_by'            => $this->apiMaskedServices->userId() ??'',
                                ];
                $getGoodReturn->update($billDetail);

                #Delete Good return Items
                if(count($request->deleteGrItem)){
                    foreach($request->deleteGrItem as $goodReturnItemId){
                        #Get Good return item  Details
                        $goodReturnItemDetails = $this->goodReturnDetails->where('id',$goodReturnItemId)->first();
                        if(!empty($goodReturnItemDetails)){
                            #Get Inventory Details
                            $getInventoryDetails = $this->inventory->whereId($goodReturnItemDetails->inventory_id)->first();
                            if(!empty($getInventoryDetails)){
                                $inevtoryQty = $getInventoryDetails->qty + $goodReturnItemDetails->qty;
                                $getInventoryDetails->update(['qty' => $inevtoryQty ?? 0 ]);
                                
                                #Create Inventory History
                                $inventoryDataHistory = [
                                                            'slug'                 => $this->slugServices->smallSlug() ??'',
                                                            'inventory_id'         => $getInventoryDetails->id ??'',
                                                            'good_return_id'       => $request->id ??'',
                                                            'good_return_item_id'  => $goodReturnItemDetails->id ??'',
                                                            'type'                 => 4 ??'',
                                                            'in_date'              => $this->slugServices->getCurrentDate()??'',
                                                            'qty'                  => $goodReturnItemDetails->qty ??'',
                                                            'total_qty'            => $inevtoryQty ??'',
                                                            'amount'               => round($inevtoryQty * $getInventoryDetails->selling_price,2) ??'',
                                                            'added_by'             => $this->apiMaskedServices->userId() ??'',
                                                        ];
                                $this->inventoryHistory->create($inventoryDataHistory);
                            }
                        }


                        #Delete Good return item  Details
                        $goodReturnItemDetails->delete();
                    }
                }

                if(count($request->article)){

                    $total_amt = 0;
                    $total_tax_amt = 0;
                    foreach($request->article as $getArticle){
                        #Get inventory details
                        $getInventory = $this->inventory->where(['article_no'=>$getArticle['article_no'],'vendor_id'=>$request->vendor_id])->first();
                     
                        if(!empty($getInventory)){
                            #Get Good return detail
                            $getGodReturnVDetails = $this->goodReturnDetails->where('id',$getArticle['id'])->first();

                            if(!empty($getGodReturnVDetails)){
                                
                                #Article total amount
                                $article_amt = $getArticle['qty'] * $getArticle['buying_price'] ?? 0; 
                                #Discount amount
                                $discount_amt = round(($article_amt * $getArticle['discount']/100),2) ?? 0; 
                                #Amount after discount
                                $amt_after_dis = round(($article_amt - $discount_amt),2) ?? 0;  
                                #Calculate total amt after discount
                                $total_amt = $total_amt + $amt_after_dis; 
                                #Tax amount
                                $tax_amt = $amt_after_dis * ($getArticle['sgst'] + $getArticle['cgst'])/100 ?? 0; 
                                #Calculate total tax amount
                                $total_tax_amt = $total_tax_amt  + $tax_amt; 
                                
                                $total_amt_after_gst = $amt_after_dis + $tax_amt;

                                $articleDetail = [
                                                    'good_return_id'        => $request->id ??'',
                                                    'inventory_id'          => $getInventory->id ?? Null,
                                                    'bill_id'               => $getArticle['bill_id'] ?? Null,
                                                    'bill_no'               => $getArticle['bill_no'] ??'',
                                                    'hsn_code'              => $getArticle['hsn_code'] ??'',
                                                    'article_no'            => $getArticle['article_no'] ??'',
                                                    'qty'                   => $getArticle['qty'] ??'',
                                                    'buying_price'          => $getArticle['buying_price'] ??'',
                                                    'sub_total_amount'      => $article_amt ??'',
                                                    'discount'              => $getArticle['discount'] ??'',
                                                    'amount_after_discount' => $amt_after_dis ??'',
                                                    'sgst'                  => $getArticle['sgst'] ??'',
                                                    'cgst'                  => $getArticle['cgst'] ??'',
                                                    'tax_amount'            => $tax_amt ?? 0,
                                                    'total_amount'          => round($total_amt_after_gst,2) ??'',
                                                    'updated_by'            => $this->apiMaskedServices->userId() ??'',
                                                ];
                                $getGodReturnVDetails->update($articleDetail);

                            }
                            
                            $totalInventory = $getInventory->qty + $getGodReturnVDetails->qty - $getArticle['qty'] ??'';

                            #Update inventory qty
                            $getInventory->update([
                                                    'qty' => $totalInventory  ??'',
                                                  ]);
                            
                            #Update Inventory History
                            $inventoryDataHistory = [
                                                        'qty'             => $getArticle['qty'] ??'',
                                                        'total_qty'       => $totalInventory ??'',
                                                        'amount'          => round($totalInventory * $getInventory->selling_price, 2) ??'',
                                                        'updated_by'      => $this->apiMaskedServices->userId() ??'',
                                                    ];
                            $this->inventoryHistory->where([
                                                             'good_return_id'       => $request->id,
                                                             'good_return_item_id'  => $getGodReturnVDetails->id
                                                           ])->update($inventoryDataHistory);


                        }
                    }
                }
                
                #Update good return with total and tax amount
                $getGoodReturn->update([
                                            'tax_amount'=>round($total_tax_amt,2),
                                            'net_amount'=>round(($total_amt + $total_tax_amt + $request->total_freight_amt + $request->other_charges + $request->packing ),2) ?? 0,
                                        ]);

                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Good Return Updated Successfully !!', 
                                        ],$this->success_code);
                                        
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Good Return Not Found !!', 
                                        ],$this->error_code);
            }      
            
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Update Good Return Function".$e->getMessage().'--'.$e->getLine()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method  Delete Good return 
     * @param Good Return id
     * @return response
     */
    public function deleteGoodReturn($goodReturnId)
    {
        try{
            $getGoodReturns = $this->goodReturn->whereId($goodReturnId)->first();
            
            if(!empty($getGoodReturns)){
                $getGoodReturnDetails = $getGoodReturns->goodReturnDetail()->get();

                foreach($getGoodReturnDetails as $getGoodReturnDetail){
                    $getInventoryDetails = $this->inventory->whereId($getGoodReturnDetail->inventory_id)->first();
                    if(!empty($getInventoryDetails)){
                        $inevtoryQty = $getInventoryDetails->qty + $getGoodReturnDetail->qty;
                        $getInventoryDetails->update(['qty' => $inevtoryQty ??0 ]);
                    }
                    #Delete good return details
                    $this->goodReturnDetails->whereId($getGoodReturnDetail->id)->delete();

                    #Create Inventory History
                    $inventoryDataHistory = [
                                                'slug'                 => $this->slugServices->smallSlug() ??'',
                                                'inventory_id'         => $getInventoryDetails->id ??'',
                                                'good_return_id'       => $goodReturnId ??'',
                                                'good_return_item_id'  => $getGoodReturnDetail->id ??'',
                                                'type'                 => 4 ??'',
                                                'in_date'              => $this->slugServices->getCurrentDate()??'',
                                                'qty'                  => $getGoodReturnDetail->qty ??'',
                                                'total_qty'            => $inevtoryQty ??'',
                                                'amount'               => round($inevtoryQty * $getInventoryDetails->selling_price,2) ??'',
                                                'added_by'             => $this->apiMaskedServices->userId() ??'',
                                            ];
                    $this->inventoryHistory->create($inventoryDataHistory);

                }
                $getGoodReturns->delete();
                #Delete Good Return From inventory history
                $this->inventoryHistory->where('good_return_id',$getGoodReturns->id)->delete();

                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Good Return Deleted Successfully !!', 
                                        ],$this->success_code);   
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Good Return Not Found !!', 
                                        ],$this->error_code);
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Delete Good Return Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Generate Good return bill
     * @param Good return id
     * @return response
     */
    public function getGenerateGRBill($goodReturnId)
    {
        try{ 
            $getGoodReturns = $this->goodReturn->whereId($goodReturnId)->first();
            if(!empty($getGoodReturns)){
                $getGoodReturnDetails = $getGoodReturns->goodReturnDetail()->get();
                $data = [];
                $total_qty = 0;
                foreach($getGoodReturnDetails as $getGoodReturnDetail){
                    $total_qty = $total_qty + $getGoodReturnDetail->qty ?? 0;
                    $data[] = [
                                'id'                     =>$getGoodReturnDetail->id ??'',
                                'article_no'             =>$getGoodReturnDetail->article_no ??'',
                                'hsn_code'               =>$getGoodReturnDetail->hsn_code ??'',
                                'qty'                    =>$getGoodReturnDetail->qty ??'',
                                'buying_price'           =>$getGoodReturnDetail->buying_price ??'',
                                'sub_total_amount'       =>$getGoodReturnDetail->sub_total_amount ??'',
                                'discount'               =>$getGoodReturnDetail->discount ??'',
                                'amount_after_discount'  =>$getGoodReturnDetail->amount_after_discount ??'',
                                'gst'                    =>$getGoodReturnDetail->sgst + $getGoodReturnDetail->cgst ??'',
                                'tax_amount'             =>$getGoodReturnDetail->tax_amount ??'',
                                'total_amount'           =>$getGoodReturnDetail->total_amount ??'',
                              ];
                }

                $billDetail = [
                                'id'                       =>  $getGoodReturns->id ??'',
                                'vendor_id'                =>  $getGoodReturns->id ??'',
                                'vendor_company_name'      =>  $getGoodReturns->getVendor->company_name ??'',
                                'vendor_account_head_name' =>  $getGoodReturns->getVendor->account_head_name ??'',
                                'vendor_contact'           =>  $getGoodReturns->getVendor->contact_no ??'',
                                'vendor_gstin'             =>  $getGoodReturns->getVendor->gstin ??'',
                                'vendor_address'           =>  $getGoodReturns->getVendor->address ??'',
                                'vendor_state'             =>  $getGoodReturns->getVendor->state ??'',
                                'vendor_gst_state'         =>  $getGoodReturns->getVendor->gst_state ??'',
                                'invoice_number'           =>  $getGoodReturns->invoice_number .'/'. $getGoodReturns->invoice_fy ??'',
                                'invoice_date'             =>  Carbon::parse($getGoodReturns->created_at)->format('d-m-y') ??"",
                                'transporter'              =>  $getGoodReturns->getTransport->name ??'',
                                'gr_number'                =>  $getGoodReturns->gr_number ??'',
                                'e_way_bill'               =>  $getGoodReturns->e_way_bill ??'',
                                'total_qty'                =>  $total_qty ??'',
                                'net_amount'               =>  $getGoodReturns->net_amount ??'',
                                'tax_amount'               =>  $getGoodReturns->tax_amount ??'',
                                'freight_outward'          =>  $getGoodReturns->freight_outward ??'',
                              ];
                return response()->json([
                                            'status_code'        => $this->success_code,
                                            'status'             => $this->success,
                                            'message'            => 'Good Return Bill.', 
                                            'data'               => $data,
                                            'billDetails'        => $billDetail,
                                            
                                        ],$this->success_code);   
            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Good Return Not Found !!', 
                                        ],$this->error_code);
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Good return Bill details list ".$e->getMessage().'-'.$e->getLine()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    public function getFinancialYear(){
        try{    
                #Get current month
                $currentMonth = Carbon::now()->month; 

                #If the current month is before April, the financial year started last year
                if ($currentMonth < 4) {
                    #Subtract a year
                    $financialYearStart = Carbon::now()->subYear()->format('Y');  
                    #Current year as the end
                    $financialYearEnd = Carbon::now()->format('Y');  
                } else {
                    #Current year as the start
                    $financialYearStart = Carbon::now()->format('Y');  
                    #Add one year
                    $financialYearEnd = Carbon::now()->addYear()->format('Y'); 
                }
                return $financialYearStart.'-'.$financialYearEnd;

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Financial Year for Bill - ".$e->getMessage().'-'.$e->getLine()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
}
