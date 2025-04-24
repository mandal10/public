<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use App\Models\Tailor;
use App\Models\Incentive;
use App\Services\ApiMaskedServices;
use App\Http\Requests\Api\CreateTailorRequest;
use App\Http\Requests\Api\AddAdvancePayment;
use Carbon\Carbon;

class TailorController extends Controller
{
    use StatusTrait;
    
    #Bind the log services
    protected $logServices;
    
    #Bind the Model Tailor
    protected $tailor;
    
    #Bind the Model Incentive
    protected $incentive;

    #Bind the SlugServices
    protected $slugServices;
    
    #Bind the ApiMaskedServices 
    protected $apiMaskedServices;
    

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices, SlugServices $slugServices,Tailor $tailor, ApiMaskedServices $apiMaskedServices,Incentive $incentive)
    {
        $this->tailor               = $tailor;
        $this->incentive            = $incentive;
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
            $tailorQuery = $this->tailor->with('getItemDetail')->where('status',1)->select('id','name','contact','avtar','machine_no')->latest();
            $serachKey = $request->search;
            if($serachKey){
                $tailorQuery->where(function ($query) use ($serachKey) {
                    $query->where('name', 'like', "%{$serachKey}%");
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
                                        'machine_no'                 => $tailorDetail->machine_no ??'',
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
            $tailorDetails = $this->tailor->select('id','name','contact','avtar','adhaar','pan','extra_amount','adhaar_img','machine_no')->whereId($tailorId)->first();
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
                            'machine_no'                 => $tailorDetails->machine_no ??'',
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
                                'contact'      => $request->contact ??"",
                                'adhaar'       => $request->adhaar ??"",
                                'pan'          => $request->pan ??"",
                                'extra_amount' => $request->extra_amount ?? 0,
                                'avtar'        => $request->avtar ??"",
                                'adhaar_img'   => $request->adhaar_img ??"",
                                'machine_no'   => $request->machine_no ??"",
                             ];
            $this->tailor->create($tailorDetails);
            return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Tailor Created Successfully.', 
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
    
    /**
     * @method Add type 1 for Tailor and 2 for salesman 3 for Alterman Advance payment  
     * @param  
     * @return response
     */
    public function addAdvancePayment(AddAdvancePayment $request)
    {
        try{

            $tailorDetails = $this->tailor->select('id','balance')->whereId($request->tailor_id)->first();
            if(!empty($tailorDetails)){

                $tailorAdvancePayment = [
                                            'slug'            => $this->slugServices->smallSlug() ??'',
                                            'type'            => 1 ??'', #Tailor
                                            'order_type'      => 1 ??'', #Normal Order
                                            'beneficiary_id'  => $request->tailor_id ??'',
                                            'comment'         => $request->remark ??'Advance',
                                            'transaction_type'=> 2 ??'', #Debit
                                            'status'          => 1 ??'', #Pending   
                                            'amount'          => $request->advance_amount ??'',
                                            'added_by'        => $this->apiMaskedServices->userId() ?? 1,
                                        ];
                $this->incentive->create($tailorAdvancePayment);

                #Calculate tailor balance
                $balance = $tailorDetails->balance - $request->advance_amount ?? 0;

                #Update Tailor total Balance
                $tailorDetails->update(['balance'=>$balance]);
                return response()->json([
                                            'status_code'   => $this->success_code,
                                            'status'        => $this->success,
                                            'message'       => 'Payment Added Successfully.', 
                                        ],$this->success_code);

            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Tailor Detail Not Found.', 
                                        ],$this->error_code);
            }

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Add Advance Payment Tailor -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get Tailors List with Balance
     * @param pagination and search
     * @return Tailor list
     */
    public function tailorTransactionAmount(Request $request)
    {
        try{
            $tailorQuery = $this->tailor->select('id','name','contact','avtar','balance')->latest();
            $serachKey = $request->name;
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
                                        'balance'                    => $tailorDetail->balance ??'',
                                      ];
            }
            return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Balance Fetched Successfully !!', 
                                        'data'          => $tailorDetailList,
                                    ],$this->success_code);
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Tailors List With Balance -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get Tailor transaction list
     * @param tailor id
     * @return Transaction details
     */
    public function transaction(Request $request)
    {
        try{
            $getTransactionsQuery = $this->incentive->select('incentives.id','incentives.order_detail_id','incentives.comment','incentives.amount','incentives.transaction_type','incentives.created_at','incentives.tailor_article_amount','incentives.tailor_extra_amount')->where(['type'=>1,'beneficiary_id'=>$request->tailor_id])->latest();
         
            $startDate = $request->from;
            $endDate = $request->to;
            if(!empty($startDate) && !empty($endDate)){
                $getTransactionsQuery->where(function($getTransactionsQuery) use ($startDate,$endDate){
                    #$getTransactionsQuery->whereBetween('incentives.created_at',[$startDate, $endDate]);
                    $getTransactionsQuery->whereDate('incentives.created_at', '>=', $startDate)
                                        ->whereDate('incentives.created_at', '<=', $endDate);
                });
            }
            $transactioType = $request->transaction_type;
            if(!empty($transactioType)){
                $getTransactionsQuery->where(function($getTransactionsQuery) use ($transactioType){
                    $getTransactionsQuery->where('transaction_type',$transactioType);
                });
            }
            
            $garment = $request->garment;
            if(!empty($garment)){
                $getTransactionsQuery->join('order_details','order_details.id','=','incentives.order_detail_id')->where(function($getTransactionsQuery) use ($garment){
                    $getTransactionsQuery->where('order_details.garment_type',$garment);
                });
            }
            // dd( $getTransactionsQuery->get());
            $transactionDetails = $getTransactionsQuery->paginate($request->per_page,['*'],'page',$request->page_no);
           
            $tailorTransactionList = [];
            foreach($transactionDetails as $transactionDetail)
            {
                
              $tailorTransactionList[] = [
                                            'id'                        => $transactionDetail->id ??'',
                                            'comment'                   => $transactionDetail->comment ??'',
                                            'garment'                   => ($transactionDetail->order_detail_id)?$transactionDetail->getOrderItemDetails->getGarments->name : '-' ??'',
                                            'item_id'                   => ($transactionDetail->order_detail_id)?$transactionDetail->getOrderItemDetails->id : '-' ??'',
                                            'amount'                    => $transactionDetail->amount ??'',
                                            'transaction_type'          => $transactionDetail->transaction_type  ??'',
                                            'date'                      => $transactionDetail->created_at ??'', #Carbon::parse($transactionDetail->created_at)->format('Y-m-d') ??'',
                                            'artical_extra_amount'      => $transactionDetail->tailor_article_amount ,
                                            'tailer_extra_amount'       => $transactionDetail->tailor_extra_amount,
                                            'item_no'                   => ($transactionDetail->order_detail_id)? $transactionDetail->getOrderItemDetails->item_no : '-' ??'',
                                         ];
            }
            $tailorDetails = $this->tailor->select('id','balance')->whereId($request->tailor_id)->first();
            return response()->json([
                                        'status_code'   => $this->success_code,
                                        'status'        => $this->success,
                                        'message'       => 'Transaction Fetched Successfully.', 
                                        'data'          => $tailorTransactionList ??'',
                                        'total_amount'  => $tailorDetails->balance ?? 0,
                                    ],$this->success_code);

   

        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Tailor Transaction List -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
    
    /**
     * @method Get transaction Details
     * @param tailor id
     * @return Transaction details
     */
    public function viewTransactionDetails($transactionId)
    {
        try{
            $getTransactionsDetails = $this->incentive->whereId($transactionId)->first();
            if(!empty($getTransactionsDetails)){
                if($getTransactionsDetails->transaction_type == 1){
                   $type = 1;
                   if($getTransactionsDetails->getOrderDetails->order_add_from == 1){
                        $transactionDetail = [
                                                  'customer_id'            => $getTransactionsDetails->getOrderDetails->getCustomer->customer_id ??"",
                                                  'mfid'                   => $getTransactionsDetails->getOrderItemDetails->getInventory->mfid ??"",
                                                  'item_name'              => $getTransactionsDetails->getOrderItemDetails->getGarments->name ??"",
                                                  'receiving_date'         => ($getTransactionsDetails->type ==1) ? $getTransactionsDetails->getOrderItemDetails->received_from_tailor : $getTransactionsDetails->getOrderItemDetails->received_from_alteration ??"",
                                                  'received'               => ($getTransactionsDetails->getOrderItemDetails->receive_status_from_tailor) ?"Yes" : "No" ??"",
                                                  'tailor_amount'          => $getTransactionsDetails->tailor_amount ??"",
                                                  'tailor_extra_amount'    => $getTransactionsDetails->tailor_extra_amount ??"",
                                                  'tailor_article_amount'  => $getTransactionsDetails->tailor_article_amount ??"",
                                                  'total_amount'  => $getTransactionsDetails->amount ??"",
                                            ];
                   }else{
                    $transactionDetail = [
                                                'customer_id'          => $getTransactionsDetails->getOrderDetails->getCustomer->customer_id ??"",
                                                'mfid'                 => "Out",
                                                'item_name'            => $getTransactionsDetails->getOrderItemDetails->getGarments->name ??"",
                                                'receiving_date'       => ($getTransactionsDetails->type ==1) ? $getTransactionsDetails->getOrderItemDetails->received_from_tailor : $getTransactionsDetails->getOrderItemDetails->received_from_alteration ??"",
                                                'received'             => ($getTransactionsDetails->getOrderItemDetails->receive_status_from_tailor) ?"Yes" : "No" ??"",
                                                'tailor_amount'        => $getTransactionsDetails->tailor_amount ??"",
                                                'tailor_extra_amount'   => $getTransactionsDetails->tailor_extra_amount ??"",
                                                'tailor_article_amount'  => $getTransactionsDetails->tailor_article_amount ??"",
                                                'total_amount'  => $getTransactionsDetails->amount ??"",
                                        ];
                   }
                }else{
                    $type = 2; #For advance payment i.e debit(transaction type)
                    $transactionDetail = [
                                            'comment'           => $getTransactionsDetails->comment ??'',
                                            'amount'            => $getTransactionsDetails->amount ??'',
                                            //'transaction_type'  => $getTransactionsDetails->transaction_type  ??'',
                                            'date'              => Carbon::parse($getTransactionsDetails->created_at)->format('Y-m-d') ??'',
                                        ];
                }
                return response()->json([
                                            'status_code'  => $this->success_code,
                                            'status'       => $this->success,
                                            'message'      => 'View Transaction Details.', 
                                            'type'         => $type, 
                                            'data'         => $transactionDetail
                                        ],$this->success_code);

            }else{
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'No Data Found.', 
                                        ],$this->error_code);
            }
        }catch(\Throwable $e){
            $this->logServices->createErrorLog("Get Transaction Details -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }


}
