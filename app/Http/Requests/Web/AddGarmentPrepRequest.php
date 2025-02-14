<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;

class AddGarmentPrepRequest extends FormRequest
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
                'garment_id'       => 'required|unique:garment_preparation_times,garment_id',
                'total_garment'    => 'required|integer|min:0',
                'till_booked_date' => 'required', 
               ];
    }

    public function messages(){
        return [
                'garment_id.unique'         => 'This garment name has already been taken',
                'garment_id.required'       => 'Please select garment name',
                'total_garment.required'    => 'Please fill the total garment field',
                'total_garment.integer'     => 'Please fill in numbers only',
                'till_booked_date.required' => "Please select the date",
               ];
    }
}
