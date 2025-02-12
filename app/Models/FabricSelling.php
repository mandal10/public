<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FabricSelling extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable= [
                           'slug',
                           'order_no',
                           'customer_name',
                           'contact',
                           'total_item',
                           'sub_total_amount',
                           'discount_voucher',
                           'discount',
                           'total_amount',
                           'status',
                           'payment_status',
                           'added_by',
                           'updated_by',
                           'deleted_by',
                         ];
}

