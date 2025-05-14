<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrderDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable= [
                           'slug',
                           'item_no',
                           'order_id',
                           'vendor_id',
                           'item_name',
                           'inventory_id',
                           'artical_no',
                           'mfid',
                           'garment_type',
                           'qty',
                           'stitching_amount',
                           'fabric_amount',
                           'buttons',
                           'quality',
                           'good_quality',
                           'kacha_quality',
                           'embroidery_amount',
                           'extra_amount',
                           'total_amount',
                           'booking_date',
                           'delivery_date',
                           'item_qr',
                           'item_receive_status',
                           'tailor_amount',
                           'assign_to',
                           'assign_by',
                           'assign_to_tailor_date',
                           'receiving_date_from_tailor',
                           'receive_status_from_tailor',
                           'received_from_tailor',
                           'pattern_cutter_assign_to',
                           'trim_assign_to',
                           'altration_assign_to',
                           'altration_assign_by',
                           'altration_amount',
                           'alteration_assign_date',
                           'receiving_from_alteration_date',
                           'receive_status_from_alteration',
                           'received_from_alteration',
                           'status',
                           'discount_voucher',
                           'discount_amount',
                           'garment_photo',
                           'garment_video',
                           'garment_audio',
                           'fabric_image',
                           'qc_audio',
                           'qc_images',
                           'trial_audio',
                           'trial_images',
                           'alteration_images',
                           'alteration_audio',
                           'added_by',
                           'updated_by'
                        ];
                                            
                        
    /**                    
     * @method Get Inventory details
     * @param
     * @return detail
     */
    public function getInventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class, 'inventory_id');
    }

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
     * @method Get Garment details from grament table
     * @param
     * @return detail
     */
    public function getGarments():BelongsTo
    {
        return $this->belongsTo(Garments::class, 'garment_type');
    } 

     /**                    
     * @method helps to define relation between measureDetail and orderDetail using order id
     * @param
     * @return detail
     */
    public function measurementData():BelongsTo
    {
        return $this->belongsTo(MeasurmentDetail::class, 'order_id');
    } 
    
    /**
     * @method Get item added by
     * @param
     * @return relation
     */
    public function getUserDetails():BelongsTo
    {
        return $this->belongsTo(User::class,'added_by','id');
    }
    public function getUserpatternCutterDetail():BelongsTo
    {
        return $this->belongsTo(User::class,'pattern_cutter_assign_to','id');
    }
    public function getTrailer():BelongsTo
    {
        return $this->belongsTo(Tailor::class,'assign_to','id');
    }
    public function allterationassingby():BelongsTo
    {
        return $this->belongsTo(User::class,'altration_assign_by','id');
    }
    
    /**                    
     * @method Get Item detail status
     * @param
     * @return detail
     */
    public function getOrderDetailStatus(): HasOne
    {
        return $this->hasOne(OrderItemStatus::class, 'item_id');
    }

    

    public function getGarmentscount(): BelongsTo
    {
        return $this->belongsTo(Garments::class, 'garment_type', 'id');
    }

    /**
     * @method  Get tailor information
     */
    public function getTailor():BelongsTo
    {
        return $this->belongsTo(Tailor::class,'assign_to','id');
    }

    /**
     * @method helps to define relation between order item id and its tailor incentive
     */
    public function tailorIncentive():HasOne
    {
        return $this->hasOne(Incentive::class,'order_detail_id','id')->where(['type' => 1 ,'transaction_type' => 1]);
    }
    
    /**
     * @method  Get Altration information
     */
    public function getAltrationAssignTo():BelongsTo
    {
        return $this->belongsTo(User::class,'altration_assign_to');
    }

    //helps to check non expiry items 
    public function scopeNonExpiryItems($query)
    {
        return $query->whereHas('getOrderDetailStatus', function($subQuery) {
                $subQuery->whereBetween('item_current_status',[8,12])
                        ->whereRaw('inhouse_receiving_date = DATE_SUB(order_details.delivery_date, INTERVAL 2 DAY)');
        })->where('status', '!=', 0);
    }

    //helps to check  expiry items 
    public function scopeExpiryItems($query)
    {
        return $query->whereHas('getOrderDetailStatus', function($subQuery) {
            $subQuery->whereBetween('item_current_status',[8,12])
                    ->whereRaw('inhouse_receiving_date != DATE_SUB(order_details.delivery_date, INTERVAL 2 DAY)');
        })->where('status', '!=', 0);
    }
    
    /**
     * @method helps to define relation between item and its status
     * @param 
     * @return relationsip
     */
    public function itemHistory():HasMany
    {
        return $this->hasMany(OrderHistory::class,'item_id','id');
    }
}
