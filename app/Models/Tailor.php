<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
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
}
