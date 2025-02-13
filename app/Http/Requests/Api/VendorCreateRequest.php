<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Trait\StatusTrait;

class VendorCreateRequest extends FormRequest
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
                    'company_name'       =>'required|min:3|max:100',
                    'account_head_name'  =>'required|min:3|max:60',
                    'gstin'              =>'required|min:15|max:15',
                    'contact_no'         =>'required|digits:10',
                    'address'            =>'required|min:3|max:500',
                    'state'              =>'required|min:2|max:20',
                    'city'               =>'required|min:3|max:20',
                    'gst_state'          =>'required|min:1|max:20',
                    'pan'                =>'required|min:10|max:10',
                    'registration_date'  =>'required',
              ];
    }
    
    public function messages()
    {
        return [
                    'company_name.required'           => "Company name field is required.",
                    'company_name.min'                => "Company name must be of at least 3 characters",
                    'company_name.max'                => "Company name must not exceed 100 characters.",
                    'account_head_name.required'      => "Account head name field is required.",
                    'account_head_name.min'           => "Account head name must be of at least 3 characters",
                    'account_head_name.max'           => "Account head must not exceed 60 characters.",
                    'gstin.required'                  => "Gstin field is required.",
                    'gstin.min'                       => "Gstin must be of at least 15 characters",
                    'gstin.max'                       => "Gstin must not exceed 15 characters.",
                    'contact_no.required'             => "Contact no. field is required.",
                    'contact_no.digits'               => "Contact no. must be of 10 digits.",
                    'address.required'                => "Address must be of at least 3 characters",
                    'address.min'                     => "Address field is required.",
                    'address.max'                     => "Address must not exceed 500 characters.",
                    'state.required'                  => "State field is required.",
                    'state.min'                       => "State must be of at least 3 characters",
                    'state.max'                       => "State must not exceed 20 characters.",
                    'city.required'                   => "City field is required.",
                    'city.min'                        => "City must be of at least 3 characters",
                    'city.max'                        => "City must not exceed 20 characters.",
                    'gst_state.required'              => "Gst state field is required.",
                    'gst_state.numeric'               => "Gst state field must be numeric.",
                    'gst_state.min'                   => "Gst state must be of at least 3 characters",
                    'gst_state.max'                   => "Gst state must not exceed 20 characters.",
                    'pan.required'                    => "Pan field is required",
                    'pan.min'                         => "Pan must be of at least 10 characters",
                    'pan.max'                         => "Pan must not exceed 10 characters.",
                    'registration_date.required'      => "Registration date field is required.",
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

