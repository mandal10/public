<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Trait\StatusTrait;

class InventoryImageRequest extends FormRequest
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
                 'article_image'  =>'required|file|mimes:jpeg,jpg,png|max:2000',
                 'type'           =>'required|max:50'
               ];
    }

    public function messages()
    {
        return [
                  'article_image.required'  => "Article image is required",
                  'article_image.max'       => "Article image allowed upto 2 MB",
                  'article_image.mimes'     => "Article image must be .jpeg,.jpg,.png formate",
                  'type.required'           => "Image type is required",
                  'type.max'                => "Image type cant't exceed 50 characters",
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
