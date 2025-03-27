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
                    'vendor_id'                 =>'required',
                    'sub_total_before_gst'      =>'required|numeric|min:0',
                    'tax_amount'                =>'required|numeric|min:0',
                    'sub_total_after_gst'       =>'required|numeric|min:0',
                    'freight_amt'               =>'nullable|numeric|min:0',
                    'freight_id'                =>'nullable',
                    'total_freight_amt'         =>'nullable|numeric|min:0',
                    'other_charges'             =>'required|numeric|min:0',
                    'packing'                   =>'required|numeric|min:0',
                    'net_amount'                =>'required|numeric|min:0',
                    'article.*.bill_id'         =>'required',
                    'article.*.bill_no'         =>'required',
                    'article.*.cgst'            =>'required|numeric|min:0',
                    'article.*.sgst'            =>'required|numeric|min:0',
                    'article.*.hsn_code'        =>'required|numeric|min:0',
                    'article.*.article_no'      =>'required',
                    'article.*.qty'             =>'required|numeric|min:0',
                    'article.*.buying_price'    =>'required|numeric|min:0',
                    'article.*.discount'        =>'required|numeric|min:0',
                    'article.*.total_amount'    =>'required|numeric|min:0',
              ];
    }
  
    
    public function messages()
    {
        return [
                    'vendor_id.required'                         => "Company name field is required.",
                    'gst.required'                               => "Gst field is required.",
                    'gst.numeric'                                => "Gst field must be number.",
                    'sub_total_after_gst.required'               => "Sub total after gst field is required.",
                    'sub_total_after_gst.numeric'                => "Sub total after gst field must be number.",
                    'freight_amt.required'                       => "Freight amount field is required.",
                    'freight_amt.numeric'                        => "Freight amount field must be number.",
                    'freight_id.required'                        => "Freight id field is required.",
                    'total_freight_amt.required'                 => "Total Freight amount field is required.",
                    'other_charges.required'                     => "Other Charges field is required.",
                    'other_charges.numeric'                      => "Other Charges field must be number.",
                    'packing.required'                           => "Packing field is required.",
                    'packing.numeric'                            => "Packing field must be number.",
                    'sub_total_before_gst.required'              => "Sub Total Before Gst field is required.",
                    'sub_total_before_gst.numeric'               => "Sub Total Before Gst field must be number.",
                    'article.*.inventory_id.required'            => "Please provide inventory id .",
                    'article.*.bill_id.required'                 => "Please provide Bill id .",
                    'article.*.bill_no.required'                 => "Please provide Bill No.",
                    'article.*.hsn_code.required'                => "Hsn code field is required.",
                    'article.*.hsn_code.numeric'                 => "Hsn code must be number.",
                    'article.*.cgst.required'                    => "Cgst field is required.",
                    'article.*.cgst.numeric'                     => "Cgst must be number.",
                    'article.*.sgst.required'                    => "Sgst field is required.",
                    'article.*.sgst.numeric'                     => "Sgst must be number.",
                    'article.*.article_no.required'              => "Article no field is required.",
                    'article.*.qty.required'                     => "Quantity field is required. ",
                    'article.*.qty.numeric'                      => "Quantity must be number.",
                    'article.*.qty.min'                          => "Quantity must be number.",
                    'article.*.buying_price.required'            => "Buying price field is required. ",
                    'article.*.buying_price.numeric'             => "Buying price must be number.",
                    'article.*.total_amount.required'            => "Total amount field is required.",
                    'article.*.total_amount.numeric'             => "Total amount must be number.",
                    'article.*.discount.required'                => "Discount field is required.",
                    'article.*.discount.numeric'                 => "Discount field must be number.",
                    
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
