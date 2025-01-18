<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inventory extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
                            'slug',
                            'vendor_id',
                            'artical_name',
                            'mfid',
                            'artical_no',
                            'qr_code',
                            'qty',
                            'alert_level',
                            'buying_price',
                            'selling_price',
                            'margin_by_time',
                            'margin_by_amount',
                            'block_no',
                            'images',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                          ];
}
