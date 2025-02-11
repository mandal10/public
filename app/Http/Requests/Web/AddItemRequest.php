<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class AddItemRequest extends FormRequest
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
                'name'                               => 'required|unique:items,name|max:100',
                'profile'                            => 'required|file|image|mimes:jpeg,jpg,png|max:1000',
        ];
        return $rules;
    }
    public function messages(){
        return [
                'name.required'                       => "The name field is required",
                'profile.required'                    => "Profile image is required",
                'profile.max'                         => "The profile image allowed upto 1 MB",
                'profile.mimes'                       => "The profile image type must be .jpeg.jpg.png",
                'profile.image'                       => "The profile image type must be .jpeg.jpg.png",
               ];
    }
}
