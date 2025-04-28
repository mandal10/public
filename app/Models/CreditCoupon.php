<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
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
                            'fabric_selling_order_id',
                            'credit_amount',
                            'status',
                            'remark',
                            'added_by',
                            'updated_by',
                            'deleted_by',
                        ];
    /**
     * @method helps to define relationship between coupon and orders
     * @param
     * @return relation
     */
    public function getCustomer():BelongsTo
    {
        return $this->belongsTo(Customer::class,'customer_id','id');
    }

    /**
     * @method helps to define relationship between coupon and orders
     * @param
     * @return relation
     */
    public function getOrder():BelongsTo
    {
        return $this->belongsTo(Order::class,'order_id','id');
    }

     /**
     * @method helps to define relationship between coupon and fabric orders
     * @param
     * @return relation
     */
    public function getFabricOrder():BelongsTo
    {
        return $this->belongsTo(FabricSelling::class,'fabric_selling_order_id','id');
    }
}
