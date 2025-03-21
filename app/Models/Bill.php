<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bill extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable= [
                            'slug',
                            'vendor_id',
                            'bill_no',
                            'bill_date',
                            'receiving_date',
                            'gst',
                            'sub_total',
                            'discount',
                            'tax_amount',
                            'freight_amt',
                            'freight_id',
                            'total_freight_amt',
                            'other_charges',
                            'net_amount',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                        ];
    /**
     * @method Get vendor details
     * @param
     * @return detail
     */
    public function getVendor():HasOne
    {
        return $this->hasOne(Vendor::class,'id','vendor_id');
    } 
    
    /**
     * @method Get Bill Details 
     * @param
     * @return 
     */
    public function getBillDetails():HasMany
    {
       return $this->hasMany(BillDetail::class,'bill_id','id');
    }

    /**
     * @method Get Freight Amount Details 
     * @param
     * @return 
     */
    public function getFreightAmountDetails():BelongsTo
    {
       return $this->belongsTo(FreightAmount::class,'freight_id','id');
    }
}
