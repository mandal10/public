<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable= [
                           'order_id',
                           'vendor_id',
                           'item_name',
                           'artical_no',
                           'garment_type',
                           'qty',
                           'stitching_amount',
                           'fabric_amount',
                           'buttons',
                           'quality',
                           'embroidery_amount',
                           'extra_amount',
                           'total_amount',
                           'booking_date',
                           'delivery_date',
                           'item_qr',
                           'tailor_amount',
                           'assign_to',
                           'assign_by',
                           'status',
                           'discount_voucher',
                           'discount_amount',
                           'garment_photo',
                           'garment_video',
                           'garment_audio'
                        ];
}










