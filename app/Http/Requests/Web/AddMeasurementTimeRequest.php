<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;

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
    public function rules(): array
    {
        return [
                'body_type'           => 'required',
                'time'                => 'required|integer|min:0',
               ];
    }
    public function messages(){
        return [
                'body_type.required'         => 'Please select measurment type',
                'time.required'              => 'Please fill the no. of minutes',
                'time.integer'               => 'Please fill in numbers only',
               ];
    }
}
