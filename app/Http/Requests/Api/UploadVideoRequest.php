<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Trait\StatusTrait;

class UploadVideoRequest extends FormRequest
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
                 'video'  => 'required|file|mimes:mp4,avi,mkv,webm,flv,mov|max:30240',
                 'type'   => 'required|max:50'
               ];
    }

    public function messages()
    {
        return [
                  'video.required'  => "Video field is required",
                  'video.max'       => "Video allowed upto 30 MB",
                  'video.mimes'     => "Video must be mp4, avi, mkv, webm, flv, mov formate",
                  'type.required'   => "Video type is required",
                  'type.max'        => "Video type cant't exceed 50 characters",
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
