<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;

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
}
