<?php

namespace App\Http\Requests\Web;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class UserProfileRequest extends FormRequest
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
   
        $getUser = User::where('slug', $request->slug)->first();
        if ($getUser->username != $request->username && ($getUser->avatr != '' || $getUser->avatr != null)) {
            return [
                'name'                               => 'required|max:30|alpha_num',
                'contact'                            => 'required|digits:10|starts_with:1,2,3,4,5,6,7,8,9',
                // 'email'                              => 'required|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/|unique:users,email',
                'username'                           => 'required|max:20',
                'profile'                            => 'file|image|mimes:jpeg,jpg,png|max:1000'
               ];
        }else if($getUser->avatr != '' || $getUser->avatr != null)
        {
               return [
                'name'                               => 'required|max:30|alpha_num',
                'contact'                            => 'required|digits:10|starts_with:1,2,3,4,5,6,7,8,9',
                // 'email'                              => 'required|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/|email',
                'username'                           => 'required|max:20',
                'profile'                            => 'file|image|mimes:jpeg,jpg,png|max:1000'
               ];
        }
        else{
        return [
                'name'                               => 'required|max:30|alpha_num',
                'contact'                            => 'required|digits:10|starts_with:1,2,3,4,5,6,7,8,9',
                'username'                           => 'required|max:20',
                'profile'                            => 'required|file|image|mimes:jpeg,jpg,png|max:1000'
               ];
            }
    }

    public function messages(){
        return [
                'name.required'                       => "The user name is required",
                'contact.required'                    => "The contact field is required.",
                'contact.digits'                      => "The contact field must be 10 digits.",
                'contact.starts_with'                 => "The contact field can't start with zero",
                'username.required'                   => "The username field is required.",
                'username.regex'                      => "Enter valid username",
                'profile.required'                    => "Profile image is required",
                'profile.max'                         => "The profile image allowed upto 1 MB",
                'profile.mimes'                       => "The profile image type must be .jpeg.jpg.png",
                'profile.image'                       => "The profile image type must be .jpeg.jpg.png",
               ];
    }
}
