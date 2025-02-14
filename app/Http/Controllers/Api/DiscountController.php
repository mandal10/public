<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\SlugServices;
use App\Models\CreditCoupon;
use App\Models\CouponCode;
use App\Services\ApiMaskedServices;
use App\Http\Requests\Api\VoucherRequest;
use Carbon\Carbon;

class DiscountController extends Controller
{
    use StatusTrait;
    
    #Bind the log services
    protected $logServices;

    #Bind the Model SlugServices
    protected $slugServices;
    
    #Bind Model CouponCode
    protected $couponCode;
    
    #Bind Model CreditCoupon
    protected $creditCoupon;

    #Bind the ApiMaskedServices 
    protected $apiMaskedServices;
    
    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices, SlugServices $slugServices, CouponCode $couponCode, CreditCoupon $creditCoupon,ApiMaskedServices $apiMaskedServices)
    {
        $this->couponCode          = $couponCode;
        $this->slugServices        = $slugServices;
        $this->logServices         = $logServices;
        $this->creditCoupon        = $creditCoupon;
        $this->apiMaskedServices   = $apiMaskedServices;
    }
    
    /**
     * @method Apply Voucher
     * @param Voucher 
     * @return Response
     */
    public function applyVoucher(VoucherRequest $request)
    {
        try{
            $getCouponDetail = $this->couponCode->where('coupon_code',$request->voucher)->first();
            if(!empty($getCouponDetail)){
                if($getCouponDetail->status == 1){

                    $getTodatDate = Carbon::parse(Carbon::now()->format('Y-m-d'));
                    if($getTodatDate->between($getCouponDetail->start_at,$getCouponDetail->end_at)){

                        $couponDetails = [
                                           'id'               =>$getCouponDetail->id ??'',
                                           'discount_percent' =>$getCouponDetail->discount_percentage ??'',
                                           'voucher'          =>$getCouponDetail->coupon_code ??'',
                                         ];
                        return response()->json([
                                                    'status_code'        => $this->success_code,
                                                    'status'             => $this->success,
                                                    'message'            => 'Voucher Applied Successfully.', 
                                                    'data'               => $couponDetails,
                                                ],$this->success_code);
                    }else{
                        return response()->json([
                                                    'status_code'        => $this->error_code,
                                                    'status'             => $this->error,
                                                    'message'            => 'Voucher is not valid.', 
                                                ],$this->error_code);
                    }
                    
                }else{
                    return response()->json([
                                                'status_code'        => $this->error_code,
                                                'status'             => $this->error,
                                                'message'            => 'Voucher is not valid.', 
                                            ],$this->error_code);
                }
                
            }else{
                return response()->json([
                                            'status_code'        => $this->error_code,
                                            'status'             => $this->error,
                                            'message'            => 'Voucher is not valid.', 
                                            'data'               => 1,
                                        ],$this->error_code);
            }  
            
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Voucher Applied Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
}
