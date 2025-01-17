<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable= [
                            'customer_id',
                            'order_no',
                            'order_type',
                            'status',
                            'total_item',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                        ];
}
