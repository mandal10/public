<?php

namespace App\Http\Requests\Api;

use App\Models\Inventory;
use App\Models\OrderDetail;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Trait\StatusTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class InventoryUpdateRequest extends FormRequest
{
    use StatusTrait;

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
        $this->checkArticleNoExists('31195');
        $rules = [
            'vendor_id'        =>'required',
            'bill_no'          =>'required',
            'item_id'          =>'required',
            #'mfid'             =>'required|min:3|max:20',
            'article_no'       =>'required|min:0',
            'qty'              =>'required|numeric|min:0',
            'alert_level'      =>'required|numeric|min:1',
            'buying_price'     =>'required|numeric|min:0',
            'selling_price'    =>'required|numeric|min:0',
            'margin_by_time'   =>'required|numeric|min:0',
            'margin_by_amount' =>'required|numeric|min:0',
            'block_no'         =>'required|numeric|min:1',
            'total_amount'     =>'required|numeric|min:0',
            'article_image'    =>'required',
        ];
        return $rules;
    }
    
    public function messages()
    {
        return [
                    'vendor_id.required'              => "Company name field is required.",
                    'bill_no.required'                => "Bill no. field is required.",
                    'item_id.required'                => "Item id field is required.",
                    'mfid.required'                   => "MFID field is required.",
                    'mfid.min'                        => "MFID must be of at least 3 characters",
                    'mfid.max'                        => "MFID must not exceed 20 characters.",
                    'article_no.required'             => "Article no. field is required.",
                    'article_no.min'                  => "Article no. must be of at least 3 characters",
                    'qty.required'                    => "Quantity field is required. ",
                    'qty.min'                         => "Quantity must be of at least 1",
                    'alert_level.required'            => "Alert Level field is required. ",
                    'alert_level.min'                 => "Alert Level must be of at least 1",
                    'buying_price.required'           => "Buying Price field is required. ",
                    'buying_price.min'                => "Buying Price must be of at least 1",
                    'selling_price.required'          => "Selling Price field is required. ",
                    'selling_price.min'               => "Selling Price must be of at least 1",
                    'margin_by_time.required'         => "Margin By Time field is required. ",
                    'margin_by_time.min'              => "Margin By Time must be of at least 0",
                    'margin_by_amount.required'       => "Margin By Amount field is required. ",
                    'margin_by_amount.min'            => "Margin By Amount must be of at least 0",
                    'block_no.required'               => "Block no. field is required. ",
                    'block_no.min'                    => "Block no. must be of at least 1",
                    'total_amount.required'           => "Total amount field is required.",
                    'total_amount.min'                => "Total amount must be of at least 0",
                ];
    }

    /**
     * @method
     * @param
     * @return
     */
    protected function failedValidation(Validator $validator)
    {
        $getFirstError = $validator->errors()->first();
        //$errors = $validator->errors();
        $response = response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => $getFirstError,
                                        'errors'       => $getFirstError,
                                     ],$this->error_code); 

        //Throw the validation exception with the custom response
        throw new ValidationException($validator, $response);
    }
    /**
     * @method helps to check article no Exists in others table or not
     * @param $request
     * @return bool
     */
    protected function checkArticleNoExists($value)
    {
        $tables  = DB::connection()->getDoctrineSchemaManager()->listTableNames();
        $results = [];
        
        foreach ($tables as $table) {
            if (!Schema::hasColumn($table, 'article_no') || in_array($table,['inventories','inventory_stocks']))
                {
                    continue;
                }
                
             $count = DB::table($table)
                    ->where('article_no', $value)
                    // ->orWhere('artical_no',$value)
                    ->count();
            
            if ($count > 0) {
                $results[$table] = $count;
            }
        }
        if (empty($results)) {
            return "The value '{$value}' was not found in any tables.";
        }
        
        $output = "Found '{$value}' in:\n";
        foreach ($results as $table => $count) {
            $output .= "- {$table}: {$count} occurrence(s)\n";
        }
        dd($output);
        return $output;
    }
}
