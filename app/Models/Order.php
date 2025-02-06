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

    protected $fillable = [
        'customer_id',
        'order_no',
        'order_type',
        'status',
        'measurment_assign_to',
        'measurment_status',
        'total_item',
        'added_by',
        'updated_by',
        'deleted_by'
    ];

    public function customer()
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
        return $this->belongsTo(User::class,'added_by','id');
    }
}
