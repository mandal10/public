<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GoodReturn extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
                            'slug',
                            'gr_number',
                            'vendor_id',
                            'transport_id',
                            'e_way_bill',
                            'vendor_state',
                            'freight_outward',
                            'invoice_number',
                            'invoice_fy',
                            'sub_total_before_gst',
                            'tax_amount',
                            'sub_total_after_gst',
                            'freight_amt',
                            'freight_id',
                            'total_freight_amt',
                            'other_charges',
                            'packing',
                            'net_amount',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                          ];

    /**
     * @method Get inventory Details
     * @param
     * @return detail
     */
    public function getInventory():BelongsTo
    {
        return $this->belongsTo(Inventory::class, 'inventory_id');
    }

    /**
     * @method Get vendor Details
     * @param
     * @return detail
     */
    public function getVendor():BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    /**
     * @method helps to define relation between Good return and Good return details
     * @param
     * @return relation
     */
    public function goodReturnDetail():HasMany
    {
       return $this->hasMany(GoodReturnDetails::class,'good_return_id','id');
    } 

    /**
     * @method Get transporter Details
     * @param
     * @return detail
     */
    public function getTransport():BelongsTo
    {
        return $this->belongsTo(Transport::class, 'transport_id');
    }
}






