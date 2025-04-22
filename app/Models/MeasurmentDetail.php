<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class MeasurmentDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable= [
                            'measurment_id',
                            'customer_id',
                            'measurement_type',
                            'order_id',
                            'key',
                            'value',
                            'added_by',
                            'updated_by',
                            'deleted_by',
                            'order_id',
                            'measurement_type'
                        ];

    /**
     * @method helps to define realtion betweeen mesaurementDetail and customer
     */
    public function getCustomerMeas():BelongsTo
    {
        return $this->belongsTo(Customer::class,'id','customer_id');
    }

                        
}
