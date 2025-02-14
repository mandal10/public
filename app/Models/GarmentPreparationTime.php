<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class GarmentPreparationTime extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
                            'slug',
                            'garment_id',
                            'total_garment',
                            'till_booked_date',
                            'status',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                          ];

      /**
     * @method Get Item details
     * @param
     * @return details
     */
    public function getGarment():HasOne
    {
        return $this->hasOne(Garments::class,'id','garment_id');
    } 
}
