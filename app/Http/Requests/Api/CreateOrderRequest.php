<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Trait\StatusTrait;
use Illuminate\Http\Request;

class CreateOrderRequest extends FormRequest
{
    use StatusTrait;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(Request $request): array
    {
        #1 For order from salesman and 2 for order from measurment
        if($request->order_type == 1){
            return [
                    'total_item'                       => 'required|numeric|min:0',
                    'fabric_amount'                    => 'required|numeric|min:0',
                    'stitching_amount'                 => 'required|numeric|min:0',
                    'discount_amount'                  => 'numeric',
                    'total_payment'                    => 'required|numeric',
                    'final_delivery_date'              => 'required|date_format:Y-m-d',
                    'item.*.vendor_id'                 => 'required',
                    'item.*.inventory_id'              => 'required',
                    'item.*.artical_no'                => 'required',
                    'item.*.mfid'                      => 'required',
                    'item.*.garment_type'              => 'required',
                    'item.*.qty'                       => 'required|numeric',
                    'item.*.stitching_amount'          => 'required|numeric',
                    'item.*.buttons'                   => 'required|numeric',
                    //'item.*.quality'                   => 'required',
                    'item.*.good_quality'              => 'required',
                    'item.*.kacha_quality'             => 'required',
                    'item.*.embroidery_amount'         => 'required|numeric',
                    'item.*.extra_amount'              => 'required|numeric',
                    'item.*.fabric_amount'             => 'required|numeric',
                    'item.*.total_amount'              => 'required|numeric',
                    #'item.*.delivery_date'             => 'required|date_format:Y-m-d',
                    'item.*.delivery_date'             => 'nullable|date_format:Y-m-d',
                    'item.*.garment_photo'             => 'required',
                  ];
        }else{
            return [
                    'total_item'                       => 'required|numeric|min:0',
                    'stitching_amount'                 => 'required|numeric|min:0',
                    'discount_amount'                  => 'numeric',
                    'total_payment'                    => 'required|numeric',
                    'final_delivery_date'              => 'required|date_format:Y-m-d',
                    'item.*.garment_type'              => 'required',
                    'item.*.qty'                       => 'required|numeric',
                    'item.*.stitching_amount'          => 'required|numeric',
                    'item.*.buttons'                   => 'required|numeric',
                    //'item.*.quality'                   => 'required',
                    'item.*.good_quality'              => 'required',
                    'item.*.kacha_quality'             => 'required',
                    'item.*.embroidery_amount'         => 'required|numeric',
                    'item.*.extra_amount'              => 'required|numeric',
                    'item.*.total_amount'              => 'required|numeric',
                    'item.*.delivery_date'             => 'nullable|date_format:Y-m-d',
                    'item.*.garment_photo'             => 'required',
                    'item.*.fabric_image'              => 'required',
                  ];
        }
        
    }
    

    public function messages()
    {
        return  [
                    'total_item.required'               => "Total item field is required.",
                    'total_item.numeric'                => "Total item field must be number.",
                    'fabric_amount.required'            => "Fabric amount field is required.",
                    'stitching_amount.numeric'          => "Stitching amount must be number.",
                    'discount_amount.numeric'           => "Discount amount must be number.",
                    'total_payment.required'            => "Total payment field is required.",
                    'final_delivery_date.required'      => "Final Delivery date field is required.",
                    'final_delivery_date.date_format'   => "Final Delivery date format must be Y-m-d",
                    'item.*.vendor_id.required'         => "Vendor id is required.",
                    'item.*.inventory_id.required'      => "Inventory id is required.",
                    'item.*.vendor_id.required'         => "Vendor id is required.",
                    'item.*.artical_no.required'        => "Artical no is required.",
                    'item.*.mfid.required'              => "Mfid is required.",
                    'item.*.garment_type.required'      => "Garment type no is required.",
                    'item.*.qty.required'               => "Quantity is required.",
                    'item.*.qty.numeric'                => "Quantity must be numeric.",
                    'item.*.stitching_amount.required'  => "Stitching amount is required.",
                    'item.*.stitching_amount.numeric'   => "Stitching amount must be numeric.",
                    'item.*.buttons.required'           => "Buttons field is required.",
                    'item.*.buttons.numeric'            => "Buttons must be numeric.",
                    //'item.*.quality.required'           => "Quality field is required.",
                    'item.*.good_quality.required'      => "Good Quality field is required.",
                    'item.*.kacha_quality.required'     => "Kacha try field is required.",
                    'item.*.embroidery_amount.required' => "Embroidery amount field required.",
                    'item.*.embroidery_amount.numeric'  => "Embroidery amount must be numeric.",
                    'item.*.extra_amount.required'      => "Extra amount field is required.",
                    'item.*.extra_amount.numeric'       => "Extra amount must be numeric.",
                    'item.*.fabric_amount.required'     => "Fabric amount field is required.",
                    'item.*.fabric_amount.numeric'      => "Fabric amount must be numeric.",
                    'item.*.total_amount.required'      => "Total amount field is required.",
                    'item.*.total_amount.numeric'       => "Total amount must be numeric.",
                    'item.*.delivery_date.required'     => "Delivery date field is required.",
                    'item.*.delivery_date.date_format'  => "Delivery date format must be Y-m-d",
                    'item.*.garment_photo.required'     => "Garment photo field is required.",
                    'item.*.fabric_image.required'      => "Fabric image field is required.",
                ];
    }

    /**
     * @method
     * @param
     * @return
     */
    protected function failedValidation(Validator $validator)
    {
        $getFirstError = $validator->errors()->first();
        //$errors = $validator->errors();
        $response = response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => $getFirstError,
                                        'errors'       => $getFirstError,
                                     ],$this->error_code); 

        //Throw the validation exception with the custom response
        throw new ValidationException($validator, $response);
    }
}
