<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Trait\StatusTrait;


class CreateGoodReturnRequest extends FormRequest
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
                'vendor_id'            =>'required',
                'hsn_code'             =>'required|numeric',
                'article_no'           =>'required',
                'qty'                  =>'required|numeric|min:0',
                'rate'                 =>'required|numeric|min:1',
                'total_amount'         =>'required|numeric|min:0',
                'discount'             =>'required|numeric|min:0',
                'gst'                  =>'required|numeric|min:0',
                'sub_total_after_gst'  =>'required|numeric|min:0',
                'freight_amt'          =>'required|numeric|min:0',
                'freight_id'           =>'required',
                'total_freight_amt'    =>'required|numeric|min:0',
                'other_charges'        =>'required|numeric|min:0',
                'packing'              =>'required|numeric|min:0',
                'sub_total_before_gst' =>'required|numeric|min:0',
              ];
    }
    
    
    public function messages()
    {
        return [
                    'vendor_id.required'               => "Company name field is required.",
                    'hsn_code.required'                => "Hsn code field is required.",
                    'hsn_code.numeric'                 => "Hsn code must be number.",
                    'article_no.required'              => "Article no field is required.",
                    'qty.required'                     => "Quantity field is required. ",
                    'qty.numeric'                      => "Quantity must be number.",
                    'qty.min'                          => "Quantity must be number.",
                    'rate.required'                    => "Rate field is required. ",
                    'rate.numeric'                     => "Rate must be number.",
                    'total_amount.required'            => "Total amount field is required.",
                    'total_amount.numeric'             => "Total amount must be number.",
                    'discount.required'                => "Discount field is required.",
                    'discount.numeric'                 => "Discount field must be number.",
                    'gst.required'                     => "Gst field is required.",
                    'gst.numeric'                      => "Gst field must be number.",
                    'sub_total_after_gst.required'     => "Sub total after gst field is required.",
                    'sub_total_after_gst.numeric'      => "Sub total after gst field must be number.",
                    'freight_amt.required'             => "Freight amount field is required.",
                    'freight_amt.numeric'              => "Freight amount field must be number.",
                    'freight_id.required'              => "Freight id field is required.",
                    'total_freight_amt.required'       => "Total Freight amount field is required.",
                    'other_charges.required'           => "Other Charges field is required.",
                    'other_charges.numeric'            => "Other Charges field must be number.",
                    'packing.required'                 => "Packing field is required.",
                    'packing.numeric'                  => "Packing field must be number.",
                    'sub_total_before_gst.required'    => "Sub Total Before Gst field is required.",
                    'sub_total_before_gst.numeric'     => "Sub Total Before Gst field must be number.",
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
