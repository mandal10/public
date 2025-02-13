<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;

class AddCouponRequest extends FormRequest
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
            'coupon_code'         => 'required|unique:coupon_codes,coupon_code|max:100',
            'discount_percentage' => 'required|integer|min:0',
            'start_at'            => 'required|date',
            'end_at'              => 'required|date|after:start_at' 
        ];
    }
}
