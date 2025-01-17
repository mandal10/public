<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryStock extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
                            'slug',
                            'inventory_id',
                            'vendor_id',
                            'bill_no',
                            'mfid',
                            'artical_no',
                            'qty',
                            'alert_level',
                            'buying_price',
                            'selling_price',
                            'margin_by_time',
                            'margin_by_amount',
                            'block_no',
                            'total_amount',
                            'block_no',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                          ];
}
