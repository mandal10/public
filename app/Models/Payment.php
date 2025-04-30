<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable = [
                            'slug',
                            'order_id',
                            'fabric_selling_order_id',
                            'customer_id',
                            'item_id',
                            'credit_coupon_id',
                            'bill_no',
                            'gst_amount',
                            'paid_amount',
                            'payment_status',
                            'payment_type',
                            'amount_with_payment_type',
                            'payment_category_status',
                            'bill_pdf',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                          ];
    /**                    
     * @method Get Order details
     * @param
     * @return detail
     */
    public function getOrder(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
    /**
    * @method Get Credit coupon details
    * @param
    * @return detail
    */
   public function getCreditCoupon(): BelongsTo
   {
       return $this->belongsTo(CreditCoupon::class, 'credit_coupon_id');
   }
    /**
     * @method helps to define relation between customer and its order related payments
     * @param
     * @return relation
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
     /**
     * @method helps to define relation between payment and fabric selling order related payments
     * @param
     * @return relation
     */
    public function fabricSellingOrder():BelongsTo
    {
        return $this->belongsTo(FabricSelling::class,'fabric_selling_order_id');
    }

}
