<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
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
                            'added_by',
                            'updated_by',
                            'deleted_by'
                          ];

    public function getCreatedAtAttribute($date)
    {
        return Carbon::parse($date)->format('d/m/Y');
    }

}
