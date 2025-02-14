<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Trait\StatusTrait;

class CreateExtraFabricRequest extends FormRequest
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
                    'inventory_id'         =>'required',
                    'mfid'                 =>'required',
                    'article_no'           =>'required',
                    'qty'                  =>'required|numeric|min:0',
                    'note'                 =>'required|max:10000',
              ];
    }

    public function messages()
    {
        return [
                    'inventory_id.required'            => "Inventory id is required.",
                    'mfid.required'                    => "MFID field is required.",
                    'article_no.required'              => "Article no field is required.",
                    'qty.required'                     => "Quantity field is required. ",
                    'qty.numeric'                      => "Quantity must be a number.",
                    'qty.min'                          => "Quantity must be atleast 0.",
                    'note.required'                    => "Note field is required. ",
                    'note.max'                         => "Note field Can't exceed 10000 characters. ",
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
