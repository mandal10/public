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
                'item_id'          => 'required',
                'no_item'          => 'required|integer|min:0',
                'till_booked_date' => 'required', 
               ];
    }

    public function messages(){
        return [
                'item_id.required'          => 'Please select garment name',
                'no_item.required'          => 'Please fill the no of items per day',
                'no_item.integer'           => 'Please fill in numbers only',
                'till_booked_date.required' => "Please select the date",
               ];
    }
}
