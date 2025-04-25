<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable= [
                            'slug',
                            'customer_id',
                            'order_no',
                            'order_type',
                            'order_add_from',
                            'status',
                            'measurment_assign_to',
                            'measurment_status',
                            'total_item',
                            'advance_payment_status',
                            'advance_payment',
                            'fabric_amount',
                            'stitching_amount',
                            'discount_coupon',
                            'discount_amount',
                            'credit_coupon',
                            'credit_coupon_amount',
                            'delivery_date',
                            'total_payment',
                            'inhouse_order_block_no',
                            'inhouse_item_storage_status',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                        ];


     /**
     * @method get Customer detail
     * @param
     * @return relation
     */
    public function getCustomer():HasOne
    {
        return $this->hasOne(Customer::class,'id','customer_id');
    }  
   
    /**
     * @method helps to define relation between order and order detail
     * @param
     * @return relation
     */
    public function orderDetail():HasMany
    {
       return $this->hasMany(OrderDetail::class,'order_id','id');
    }  
 
      /**
     * @method helps to modify the created at date
     * @param
     * @return date
     */
    public function getCreatedAtAttribute($date)
    {
        return Carbon::parse($date)->format('Y-m-d');
    }
 
    /**
     * @method helps to define relation between added_by with user
     * @param
     * @return relation
     */
    public function salesman():BelongsTo
    {
        return $this->belongsTo(User::class,'added_by');
    }

    /**
     * @method helps to define relation between customer and its order
     * @param
     * @return relation
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
      /**
     * @method helps to define relation between Order and payment
     * @param nothing
     * @return relation
     */
    public function getPayments():HasMany
    {
        return $this->hasMany(Payment::class,'order_id','id');
    }

    /**
     * @method helps to define relation between Order and order item status
     * @param nothing
     * @return relation
     */
    public function orderItemStatus():HasMany
    {
        return $this->hasMany(OrderItemStatus::class,'order_id','id');
    }

    /**
     * @method helps to define relation between orders and its salesman incentive
     * @param nothing
     * @return relation 
     */
    public function getIncentive():HasOne
    {
        return $this->hasOne(Incentive::class,'order_id','id');
    }

   

}
