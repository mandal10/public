<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryHistory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable= [
                           'slug',
                           'inventory_id',
                           'type',
                           'good_return_id',
                           'extra_fabric_id',
                           'in_date',
                           'out_date',
                           'qty',
                           'total_qty',
                           'amount',
                           'added_by',
                           'updated_by',
                           'deleted_by'
                        ];


}