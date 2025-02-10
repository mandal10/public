<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\MeasurmentDetail;

class Measurment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable= [
                            'order_id',
                            'customer_id',
                            'user_id',
                            'measurment_type',
                            'value',
                            'file',
                            'added_by',
                            'updated_by',
                            'deleted_by',
                            'order_id'
                         ];

     /**                    
     * @method Get measurement relation with measurement details
     * @param
     * @return detail
     */
    public function measurementDetail():HasMany
    {
        return $this->hasMany(MeasurmentDetail::class,'measurment_id','id');
    }
                         public function details()
{
    return $this->hasMany(MeasurmentDetail::class, 'measurment_id');
}
}


