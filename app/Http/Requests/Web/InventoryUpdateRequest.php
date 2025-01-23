<?php

namespace App\Http\Requests\Web;

use App\Models\Inventory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class InventoryUpdateRequest extends FormRequest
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
        $getInventory          = Inventory::where('slug', $request->slug)->first();
        $existingImages        = isset($getInventory->images) ? json_decode($getInventory->images,true) : [];
        $deletedIndexesArray   = json_decode($request->deletedIndexes,true);
        $rules = [
            'company_name'      => 'required|max:100',
            'article_name'      => 'required|max:100',
            'mfid'              => 'required',
            'article_no'        => 'required|max:100',
            'qty'               => 'required|integer|min:0',
            'alert_level'       => 'required|integer|min:0',
            'buying_price'      => 'required|integer|min:0',
            'selling_price'     => 'required|integer|min:0',
            'margin_by_time'    => 'required|integer|min:0',
            'block_no'          => 'required|integer|min:0',
            'margin_by_amount'  => 'required|integer|min:0',
            'totalValue'        => 'required|integer|min:0',
            'image'           => $getInventory->images && count($existingImages) != count($deletedIndexesArray) ? 'nullable|array' : 'required|array', 
            'image.*'         => 'file|image|mimes:jpeg,jpg,png|max:1000', 
        ];
        return $rules;
    }
    public function messages()
    {
        return [
            'image.required' => 'The image field is required .',
            'image.array'    => 'The image field must be an array.',
            'image.*.file'   => 'Each file must be a valid file.',
            'image.*.image'  => 'Each file must be an image.',
            'image.*.mimes'  => 'Each image must be a jpeg, jpg, or png file.',
            'image.*.max'    => 'Each image must not exceed 1MB in size.',
        ];
    }
}
