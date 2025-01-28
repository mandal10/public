<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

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
                            'deleted_by'
                         ];
}


