<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable = [
                            'slug',
                            'customer_id',
                            'name',
                            'email',
                            'contact',
                            'city',
                            'state',
                            'avtar',
                            'physique_image',
                            'address',
                            'status',
                            'measurment_assign_to',
                            'measurment_assign_by',
                            'measurment_status',
                            'is_measurment_done_once',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                          ];

    /**
     * @method helps to format created at 
     */

    public function getCreatedAtAttribute($date)
    {
        return Carbon::parse($date)->format('d/m/Y');
    }

    /**
     * @method helps to define rekation between customer and order
     * @param nothing
     * @return relation
     */
    public function orders():HasMany
    {
        return $this->hasMany(Order::class,'customer_id','id');
    }

    /**
     * @method helps to define relation between customer and payment
     * @param nothing
     * @return relation
     */
    public function getPayments():HasMany
    {
        return $this->hasMany(Payment::class,'customer_id','id');
    }
      /**
     * @method helps to define relation between customer and credit coupon
     * @param nothing
     * @return relation
     */
    public function getCreditCoupon():HasMany
    {
        return $this->hasMany(CreditCoupon::class,'customer_id','id');
    }

    public function getsalesManDetails():BelongsTo
    {
        return $this->belongsTo(User::class,'measurment_assign_by','id');
    }


    
    public function getmeasurementManDetails():BelongsTo
    {
        return $this->belongsTo(User::class,'measurment_assign_to','id');
    }

    /**
     * @method helps to get all fabric orders of customer
     */
    public function fabricOrders() : HasMany
    {
        return $this->hasMany(FabricSelling::class,'customer_id','id');
    }

    public function getLengthMeasurement(): HasMany
    {
        return $this->hasMany(MeasurmentDetail::class, 'customer_id', 'id')->where('measurement_type',1); 
    }
  
}
