<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GoodReturnDetails extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
                            'good_return_id',
                            'inventory_id',
                            'bill_id',
                            'bill_no',
                            'hsn_code',
                            'article_no',
                            'qty',
                            'buying_price',
                            'sub_total_amount',
                            'discount',
                            'amount_after_discount',
                            'cgst',
                            'sgst',
                            'tax_amount',
                            'total_amount',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                          ];
}
