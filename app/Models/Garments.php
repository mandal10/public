<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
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
}
