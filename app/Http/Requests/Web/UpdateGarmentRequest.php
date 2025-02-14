<?php

namespace App\Http\Requests\Web;

use App\Models\Garments;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class UpdateGarmentRequest extends FormRequest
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
        $getItem = Garments::where('slug', $request->slug)->first();
        $rules = [
                'name'                               => 'max:100',
                'customer_stiching_price'            => 'required|integer',
                'tailor_stiching_price'              => 'required|integer',
                'body_type'                          => 'required',
                'profile'                            =>  $getItem->image ? 'file|image|mimes:jpeg,jpg,png|max:1000' : 'required|file|image|mimes:jpeg,jpg,png|max:1000',
        ];
        if ($getItem && $getItem->name != $request->name && ($getItem->image || !$getItem->image)) {
            $rules['name'] = 'required|unique:garments,name|max:100';
        }
        return $rules;
    }
    public function messages(){
        return [
                'name.required'                       => "The name field is required",
                'body_type.required'                  => "Please select body type",
                'profile.required'                    => "Garment image is required",
                'profile.max'                         => "The garment image allowed upto 1 MB",
                'profile.mimes'                       => "The garment image type must be .jpeg.jpg.png",
                'profile.image'                       => "The garment image type must be .jpeg.jpg.png",
                'customer_stiching_price.required'    => "The customer stiching price is required",
                'customer_stiching_price.integer'     => "Fill price in numbers",
                'tailor_stiching_price.required'      => "The tailor stiching price is required",
                'tailor_stiching_price.integer'       => "Fill price in numbers",
               ];
    }
}
