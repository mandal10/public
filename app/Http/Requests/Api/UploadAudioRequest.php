<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Trait\StatusTrait;

class UploadAudioRequest extends FormRequest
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
                 'audio'  => 'required|file|mimes:mp3,wav,ogg,aac|max:10240',
                 'type'   => 'required|max:50'
               ];
    }

    public function messages()
    {
        return [
                  'audio.required'  => "Audio field is required",
                  'audio.max'       => "Audio allowed upto 10 MB",
                  'audio.mimes'     => "Audio must be .mp3,.wav,.ogg,.aac formate",
                  'type.required'   => "Audio type is required",
                  'type.max'        => "Audio type cant't exceed 50 characters",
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
