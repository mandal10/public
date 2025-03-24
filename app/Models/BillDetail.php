<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BillDetail extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable= [
                            'bill_id',
                            'artical_no',
                            'no_of_thaan',
                            'thaan_per_qty',
                            'total_qty',
                            'buying_price',
                            'sub_total_amount',
                            'discount',
                            'amount_after_discount',
                            'sgst',
                            'cgst',
                            'total_amount',
                            'hsn_code',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                        ];
    
    /**
     * @method Get Bill details
     * @param
     * @return
     **/ 
    public function getBillDetail()
    {
        return $this->belongsTo(Bill::class,'bill_id','id');
    }
}

