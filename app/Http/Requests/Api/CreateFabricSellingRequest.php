<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Trait\StatusTrait;

class CreateFabricSellingRequest extends FormRequest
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
        return  [
                 'customer_name'                   => 'required|min:3|max:50',
                 'contact'                         => 'required|digits:10',
                 'total_item'                      => 'required',
                 'sub_total_amount'                => 'required',
                 'total_amount'                    => 'required',
                 'fabricItems.*.qty'               => 'required',
                 'fabricItems.*.fabric_amt'        => 'required',
                ];
    }
    
    public function messages()
    {
        return [
                    'name.required'                      => "Customer name field is required.",
                    'name.min'                           => "Customer name can not be smaller then 3 characters.",
                    'name.max'                           => "Customer name can not be larger then 50 characters.",
                    'contact.required'                   => "Contact field is required",
                    'contact.digits'                     => "Contact must be 10 digits number",
                    'total_item.required'                => "Total item field is required",
                    'sub_total_amount.required'          => "Sub total amount field is required",
                    'fabricItems.*.qty.required'         => "Quantity field is required",
                    'fabricItems.*.fabric_amt.required'  => "Fabric amount field is required",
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
       // $errors = $validator->errors();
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
