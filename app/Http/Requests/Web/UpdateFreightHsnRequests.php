<?php

namespace App\Http\Requests\Web;

use App\Models\FreightAmount;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class UpdateFreightHsnRequests extends FormRequest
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
       $freightHsn =  FreightAmount::firstWhere('slug',$request->slug);
        $rules = [
                'hsn'                                => 'required|integer|min:0',
                'percent'                            => 'required|integer|min:0',
        ];
        if ($freightHsn && $freightHsn->hsn != $request->hsn) {
            $rules['hsn'] = 'required|unique:freight_amounts,hsn|max:50';
        }
        return $rules;
    }
    public function messages(){
        return [
                'hsn.required'                        => "The Hsn field is required",
                'hsn.integer'                         => "The Hsn Code must be numeric",
                'percent.required'                    => "The percentage field is required.",
                'hsn.unique'                          => "The Hsn Code has already been used",
                'percent.integer'                     => "The percentage should be number",           
               ];
    }
}
