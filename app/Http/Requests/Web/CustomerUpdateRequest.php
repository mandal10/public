<?php

namespace App\Http\Requests\Web;

use App\Models\Customer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class CustomerUpdateRequest extends FormRequest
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
   
        $getCustomer = Customer::firstWhere(['slug' => $request->slug]);
    
        $rules = [
            'name'        => 'required|max:30',
            'contact'     => 'required|digits:10|starts_with:1,2,3,4,5,6,7,8,9',
            'profile'     => $getCustomer->avtar ? 'file|image|mimes:jpeg,jpg,png|max:1000' : 'required|file|image|mimes:jpeg,jpg,png|max:1000',
        ];
        return $rules;
    }
    public function messages(){
        return [
                'name.required'                       => "The user name is required",
                'contact.required'                    => "The contact field is required.",
                'contact.digits'                      => "The contact field must be 10 digits.",
                'contact.starts_with'                 => "The contact field can't start with zero",
                'profile.required'                    => "Profile image is required",
                'profile.max'                         => "The profile image allowed upto 1 MB",
                'profile.mimes'                       => "The profile image type must be .jpeg.jpg.png",
                'profile.image'                       => "The profile image type must be .jpeg.jpg.png",
               ];
    }
}
