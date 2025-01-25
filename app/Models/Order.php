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
                            'measurment_assign_to',
                            'measurment_status',
                            'total_item',
                            'advance_payment_status',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                        ];
}
