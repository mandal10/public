<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FabricSelling extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable= [
                           'slug',
                           'order_no',
                           'customer_id',
                           'total_item',
                           'sub_total_amount',
                           'discount_voucher',
                           'discount',
                           'credit_coupon',
                           'credit_coupon_amount',
                           'total_amount',
                           'status',
                           'payment_status',
                           'added_by',
                           'updated_by',
                           'deleted_by',
                         ];

    /**
     * @method helps to define relation between added_by key with users
     * @param
     * @return relation
     */
    public function getSalesman():BelongsTo
    {
      return $this->belongsTo(User::class,'added_by');
    }

    /**
     * @method helps to define relation between added_by key with users
     * @param
     * @return relation
     */
      public function getFabricSellingItems():HasMany
      {
        return $this->hasMany(FabricSellingItem::class,'fabric_selling_id','id');
      }

        /**
       * @method helps to define relation between fabric Selling and payment
       * @param nothing
       * @return relation
       */
      public function getPayments():HasMany
      {
          return $this->hasMany(Payment::class,'fabric_selling_order_id','id');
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
     * @method helps to define relation between fabric selling order and fabric selling item  detail
     * @param
     * @return relation
     */
    public function fbOrderDetail():HasMany
    {
       return $this->hasMany(FabricSellingItem::class,'fabric_selling_id','id');
    }
}

