<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePettyCashRequest extends FormRequest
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
            'update_amount'          => 'required|integer',
            'update_payment_method'  => 'required',
            'update_remarks'         => 'required|max:150'
      ];
    }
    public function messages()
    {
        return [
            'update_amount.required'         => "The amount field is required",
            'update_payment_method.required' => "Please choose one of the payment option",
            'update_remarks.required'        => "The remark field is required",
            'update_remarks.max'             => "The remark must be less than 150 characters"
        ];
    }
}
