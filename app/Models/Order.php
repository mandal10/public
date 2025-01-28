<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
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
                            'status',
                            'measurment_assign_to',
                            'measurment_status',
                            'total_item',
                            'advance_payment_status',
                            'total_payment',
                            'advance_payment',
                            'delivery_date',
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
}
