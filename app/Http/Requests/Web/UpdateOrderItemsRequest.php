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
        // dd($request->orderItems);
        $rules = [];

        // foreach ($request->orderItems as $index => $item) {
        //     $rules["orderItems.{$index}.delivery_date"] = 'required';
        //     $rules["orderItems.{$index}.stitching_amount"] = 'required';
        //     $rules["orderItems.{$index}.embroidery_amount"] = 'required';
        //     $rules["orderItems.{$index}.qty"] = 'required';
        //     $rules["orderItems.{$index}.buttons"] = 'required';
        //     $rules["orderItems.{$index}.extra_amount"] = 'required';
        // }
    
        return $rules;
    }
}
