<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable = [
                            'slug',
                            'order_id',
                            'customer_id',
                            'paid_amount',
                            'payment_status',
                            'payment_type',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                          ];

}
