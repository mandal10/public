<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Garments extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
                            'slug',
                            'image',
                            'name',
                            'body_type',
                            'customer_stiching_price',
                            'tailor_stiching_price',
                            'status',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                        ];

     /**                    
     * @method helps to get define relation between Garment's name and measurementDetail key
     * @param
     * @return detail
     */
    public function lengthMeasurement(): HasOne
    {
        return $this->hasOne(MeasurmentDetail::class, 'key', 'name');
    }

    /**
     * @method helps to define relation between orderDetail and garments
     */
    public function itemDetail():HasMany
    {
        return $this->hasMany(OrderDetail::class,'garment_type','id');
    }
}
