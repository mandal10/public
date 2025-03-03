<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Trait\StatusTrait;

class CreateTailorRequest extends FormRequest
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
                 'name'            => 'required|min:3|max:30',
                 'extra_amount'    => 'numeric',
                 'contact'         => 'numeric|digits:10',
                ];
    }

    public function messages()
    {
        return [
                  'name.required'                => "Name is required.",
                  'name.min'                     => "Name must be at least 3 characters long.",
                  'name.max'                     => "Name cannot exceed 30 characters.",
                  'extra_amount.required'        => "Extra amount is required.",
                  'extra_amount.numeric'         => "Extra amount must be numeric.",
                  'tailor_id.required'           => "Tailor is required.",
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
