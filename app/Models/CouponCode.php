<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CouponCode extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $table = "coupon_codes";
    protected $fillable = [
                            'slug',
                            'coupon_code',
                            'discount_percentage',
                            'start_at',
                            'valid_at',
                            'status',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                          ];

    /**
     * @method helps to define relationship between coupon and orders
     * @param
     * @return relation
     */
    public function couponInOrder():HasMany
    {
        return $this->hasMany(Order::class,'discount_coupon','coupon_code');
    }

}
