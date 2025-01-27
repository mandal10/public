<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;

class GoodReturn extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
                            'slug',
                            'inventory_id',
                            'vendor_id',
                            'hsn_code',
                            'article_no',
                            'qty',
                            'rate',
                            'total_amount',
                            'discount',
                            'gst',
                            'sub_total_after_gst',
                            'freight_amt',
                            'other_charges',
                            'packing',
                            'sub_total_before_gst',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                          ];
}






