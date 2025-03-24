<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Trait\StatusTrait;

class UpdateBillRequest extends FormRequest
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
                'id'                              => 'required',
                'vendor_id'                       => 'required',
                'bill_no'                         => 'required|min:3|max:60',
                'bill_date'                       => 'required|date',
                'receiving_date'                  => 'required|date',
                'gst'                             => 'required|min:15|max:15',
                //'sgst'                          => 'required|numeric',
                //'cgst'                          => 'required|numeric',
                'sub_total'                       => 'required|numeric|min:0',  
                'discount'                        => 'required|numeric|min:0',
                'tax_amount'                      => 'required|numeric|min:0',
                'freight_amt'                     => 'required|numeric|min:0',
                'freight_id'                      => 'required',
                'total_freight_amt'               => 'required|numeric|min:0',
                'other_charges'                   => 'required|numeric|min:0',
                'net_amount'                      => 'required|numeric|min:0',
                'article.*.artical_no'            =>'required',
                'article.*.total_qty'             =>'required',
                'article.*.buying_price'          =>'required',
                'article.*.sgst'                  =>'required',
                'article.*.cgst'                  =>'required',
                'article.*.hsn_code'              =>'required',
                'article.*.bill_detail_id'        =>'required',
                'article.*.discount'              =>'required',
              ];
    }
    
    public function messages()
    {
        return [
                    'id.required'                              => "Bill id is required.",
                    'vendor_id.required'                       => "Company name field is required.",
                    'bill_no.required'                         => "Bill no. field is required.",
                    'bill_no.min'                              => "Bill no. must be of at least 3 characters",
                    'bill_no.max'                              => "Bill no. must not exceed 60 characters.",
                    'bill_date.required'                       => "Bill date field is required.",
                    'receiving_date.required'                  => "Receiving date field is required.",
                    'gst.required'                             => "Gst field is required. ",
                    'gst.min'                                  => "Gst must be of atleast 15 digits",
                    'gst.max'                                  => "Gst must be of atleast 15 digits",
                    //'sgst.required'                            => "SGST field is required. ",
                    //'cgst.required'                            => "CGST field is required. ",
                    'sub_total.required'                       => "Sub-total field is required. ",
                    'sub_total.min'                            => "Sub-total must be of at least 0",
                    'discount.required'                        => "Discount field is required. ",
                    'tax_amount.required'                      => "Total amount field is required.",
                    'tax_amount.min'                           => "Total amount must be atleast 0",
                    'freight_amt.required'                     => "Freight amount field is required.",
                    'freight_amt.min'                          => "Freight amount must be at least 0",
                    'freight_id.required'                      => "Freight Hsn field is required.",
                    'total_freight_amt.required'               => "Total Freight amount field is required.",
                    'total_freight_amt.min'                    => "Total Freight amount must be at least 0",
                    'other_charges.required'                   => "Other charges field is required.",
                    'other_charges.min'                        => "Other charges must be atleast 0",
                    'net_amount.required'                      => "Net amount field is required.",
                    'net_amount.min'                           => "Net amount must be atleast 0",
                    'article.*.artical_no.required'            => 'Article no is required.',
                    'article.*.total_qty.required'             => 'Total quantity is required.',
                    'article.*.buying_price.required'          => 'Buying Price is required.',
                    'article.*.sgst.required'                  => 'Sgst is required.',
                    'article.*.cgst.required'                  => 'Cgst is required.',
                    'article.*.hsn_code.required'              => 'Hsn Code is required.',
                    'article.*.bill_detail_id.required'        => 'Bill Detail id is required.',
                    'article.*.discount.required'              => 'Article Discount is required.',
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
