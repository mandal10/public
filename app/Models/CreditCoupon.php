<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CreditCoupon extends Model
{
    use HasFactory,SoftDeletes;

    protected $table = 'credit_coupons';
    protected $fillable = [
        'slug',
        'coupon_code',
        'customer_id',
        'order_id',
        'credit_amount',
        'status',
        'remark',
        'added_by',
        'updated_by',
        'deleted_by',
    ];
}
