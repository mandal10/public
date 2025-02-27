<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Trait\StatusTrait;

class AssignTailorRequest extends FormRequest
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
                 'receiving_date'  => 'required|date_format:Y-m-d',
                 'extra_amount'    => 'required|numeric',
                 'tailor_id'       => 'required',
                ];
    }

    public function messages()
    {
        return [
                  'receiving_date.required'      => "Receiving date is required.",
                  'receiving_date.date_format'   => "Receiving date date format must be  Y-m-d.",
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
