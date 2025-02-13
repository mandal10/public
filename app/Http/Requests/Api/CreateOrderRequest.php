<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Trait\StatusTrait;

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
    public function rules(): array
    {
        return [
                'total_item'                       => 'required|numeric|min:0',
                'fabric_amount'                    => 'required|numeric|min:0',
                'stitching_amount'                 => 'required|numeric|min:0',
                'discount_amount'                  => 'numeric',
                //'delivery_date'                    => 'required|date_format:Y-m-d',
                'total_payment'                    => 'required|numeric|min:0',
                'item.*.vendor_id'                 => 'required|numeric|min:0',
                'item.*.inventory_id'              => 'required|numeric|min:0',
                'item.*.artical_no'                => 'required|numeric|min:0',
                'item.*.mfid'                      => 'required|numeric|min:0',
                'item.*.garment_type'              => 'required|numeric|min:0',
                'item.*.qty'                       => 'required|numeric|min:0',
                'item.*.stitching_amount'          => 'required|numeric|min:0',
                'item.*.buttons'                   => 'required|numeric|min:0',
                'item.*.quality'                   => 'required|numeric|min:0',
                'item.*.embroidery_amount'         => 'required|numeric|min:0',
                'item.*.extra_amount'              => 'required|numeric|min:0',
                'item.*.fabric_amount'             => 'required|numeric|min:0',
                'item.*.total_amount'              => 'required|numeric|min:0',
                'item.*.delivery_date'             => 'required|numeric|min:0',
                'item.*.garment_photo'             => 'required|numeric|min:0',
                'item.*.garment_video'             => 'required|numeric|min:0',
                'item.*.garment_audio'             => 'required|numeric|min:0',

              ];
    }
    

    public function messages()
    {
        return  [
                    'total_item.required'              => "Total item field is required.",
                    'total_item.numeric'               => "Total item field must be number.",
                    'fabric_amount.required'           => "Fabric amount field is required.",
                    'stitching_amount.numeric'         => "Stitching amount must be number.",
                    'discount_amount.numeric'          => "Discount amount must be number.",
                    'delivery_date.required'           => "Delivery date field is required.",
                    'total_payment.required'           => "Total payment field is required.",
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
