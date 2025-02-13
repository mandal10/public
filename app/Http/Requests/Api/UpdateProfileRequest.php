<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Trait\StatusTrait;

class UpdateProfileRequest extends FormRequest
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
                'name'    =>'required|min:3|max:50',
                'contact' =>'required|digits:10',
                'avtar'   =>'file|mimes:jpeg,jpg,png|max:2000',
        ];
    }
    
    public function messages()
    {
        return [
                    'name.required'           => "Name field is required.",
                    'name.min'                => "Name must be of at least 3 characters",
                    'name.max'                => "Name must not exceed 100 characters.",
                    'contact.required'        => "Contact field is required.",
                    //'avtar.required'          => "Avtar field is required.",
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
