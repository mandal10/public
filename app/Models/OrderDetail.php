<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OrderDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable= [
                           'order_id',
                           'vendor_id',
                           'item_name',
                           'inventory_id',
                           'artical_no',
                           'garment_type',
                           'qty',
                           'stitching_amount',
                           'fabric_amount',
                           'buttons',
                           'quality',
                           'embroidery_amount',
                           'extra_amount',
                           'total_amount',
                           'booking_date',
                           'delivery_date',
                           'item_qr',
                           'tailor_amount',
                           'assign_to',
                           'assign_by',
                           'status',
                           'discount_voucher',
                           'discount_amount',
                           'garment_photo',
                           'garment_video',
                           'garment_audio',
                           'added_by',
                           'updated_by'
                        ];
    
    /**                    
     * @method Get Inventory details
     * @param
     * @return detail
     */
    public function getInventory():HasOne
    {
        return $this->hasOne(Inventory::class,'id','inventory_id');
    } 

    /**                    
     * @method Get Inventory details
     * @param
     * @return detail
     */
    public function getCustomer():HasOne
    {
        return $this->hasOne(Customer::class,'id','inventory_id');
    } 

    /**                    
     * @method Get Order details
     * @param
     * @return detail
     */
    public function getOrder():BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    
    } 


}










