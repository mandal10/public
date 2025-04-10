<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tailor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
                            'slug',
                            'name',
                            'email',
                            'contact',
                            'adhaar',
                            'pan',
                            'address',
                            'status',
                            'extra_amount',
                            'balance',
                            'avtar',
                            'adhaar_img',
                            'machine_no',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                          ];

      /**
     * @method helps to modify the created at date
     * @param
     * @return date
     */
    public function getCreatedAtAttribute($date)
    {
        return Carbon::parse($date)->format('d/m/Y');
    }
    /**
     * @method helps to define relation between orderDetail and tailors
     */
    public function getItemDetail():HasMany
    {
        return $this->hasMany(OrderDetail::class,'assign_to','id');
    }
    
    /**
     * @method helps to define relation between incentive and tailors
     */
    public function getIncentive():HasMany
    {
        return $this->hasMany(Incentive::class,'beneficiary_id','id')->where('type',1);
    }
}
