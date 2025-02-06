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
        foreach ($request->orderItems as $item) {
            $rules = [
               $item['delivery_date']        => 'required',
               $item['stitching_amount']     => 'required',
               $item['embroidery_amount']    => 'required', 
               $item['qty']                  => 'required',
               $item['buttons']              => 'required',
               $item['extra_amount']         => 'required'
        
            ];
        }
        return [
            //
        ];
    }
}
