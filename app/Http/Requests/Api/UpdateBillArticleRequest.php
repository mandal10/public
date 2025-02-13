<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Trait\StatusTrait;


class UpdateBillArticleRequest extends FormRequest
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
                'artical_no'              => 'required',
                'qty'                     => 'required|numeric|min:0',
                'buying_price'            => 'required|numeric|min:0',
                'sub_total_amount'        => 'required|numeric|min:0',
                'discount'                => 'required|numeric|min:0',
                'amount_after_discount'   => 'required|numeric|min:0',
                'sgst'                    => 'required|numeric',
                'cgst'                    => 'required|numeric',
                'total_amount'            => 'required|numeric|min:0',
                'hsn_code'                => 'required|numeric|min:0',
              ];
    }
    
    public function messages()
    {
        return [    
                    'artical_no.required'            => "Article no field is required",
                    'qty.required'                   => "Qty field is required.",
                    'buying_price.required'          => "Buying price field is required.",
                    'sub_total_amount.required'      => "Total amount field is required.",
                    'discount.required'              => "Discount field is required.",
                    'amount_after_discount.required' => "Amount after discount is required.",
                    'sgst.required'                  => "SGST field is required. ",
                    'cgst.required'                  => "CGST field is required. ",
                    'total_amount.required'          => "Total amount field is required.",
                    'hsn_code.required'              => "Hsn code field is required.",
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
