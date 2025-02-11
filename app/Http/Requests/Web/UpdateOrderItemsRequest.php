<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class UpdateOrderItemsRequest extends FormRequest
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
            $rules = [
                'orderItems.*.delivery_date' => 'required',
                'orderItems.*.stitching_amount' => 'required',
                'orderItems.*.embroidery_amount' => 'required',
                'orderItems.*.qty' => 'required',
                'orderItems.*.buttons' => 'required',
                'orderItems.*.extra_amount' => 'required',
                'orderItems.*.length_value' => 'required',
            ];
        return $rules;
    }
}
