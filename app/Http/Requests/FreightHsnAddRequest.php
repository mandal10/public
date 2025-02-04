<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FreightHsnAddRequest extends FormRequest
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
        $rules = [
                'hsn'                                => 'required|unique:freight_amounts,hsn|max:50',
                'percent'                            => 'required|integer|min:0',
        ];
        return $rules;
    }
    public function messages(){
        return [
                'hsn.required'                        => "The Hsn field is required",
                'hsn.unique'                          => "The Hsn Code has already been used",
                'percent.required'                    => "The percentage field is required.",
                'percent.integer'                     => "The percentage should be number",           
               ];
    }
}
