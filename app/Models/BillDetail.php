<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BillDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable= [
                            'bill_id',
                            'artical_no',
                            'qty',
                            'buying_price',
                            'sub_total_amount',
                            'discount',
                            'amount_after_discount',
                            'sgst',
                            'cgst',
                            'total_amount',
                            'hsn_code',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                        ];
}

