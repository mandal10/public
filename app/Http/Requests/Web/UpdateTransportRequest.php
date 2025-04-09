<?php

namespace App\Http\Requests\Web;

use App\Models\Transport;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class UpdateTransportRequest extends FormRequest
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
        $transport = Transport::where('slug', $request->slug)->first();
        $rules = [
            'name' => 'required',
            // 'email'   => 'required',
            // 'contact' => 'required|max:150',
            // 'address' => '',
        ];
        if ($transport && $transport->name != $request->name) {
            $rules['name'] = 'required|unique:transports,name|max:100';
        }
        return $rules;
    }
}
