<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class History extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
                            'order_id',
                            'item_id',
                            'customer_id',
                            'user_id',
                            'artical_no',
                            'inventory_date',
                            'fabric_cut_date'
                          ];
}

