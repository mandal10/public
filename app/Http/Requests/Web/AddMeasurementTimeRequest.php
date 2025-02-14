<?php

namespace App\Http\Requests\Web;

use App\Rules\Web\UniqueBodyTypePerTailor;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class AddMeasurementTimeRequest extends FormRequest
{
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
    public function rules(Request $request): array
    {
        return [
            'tailor_id' => 'required',
            'body_type' => 'required',
            'time'      => 'required|integer|min:0',
        ];
    }
    
    public function messages(){
        return [
                'tailor_id.required'         => 'Please select tailor name', 
                'body_type.required'         => 'Please select measurment type',
                'time.required'              => 'Please fill the no. of minutes',
                'time.integer'               => 'Please fill in numbers only',
               ];
    }
}
