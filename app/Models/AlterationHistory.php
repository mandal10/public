<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AlterationHistory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable= [
                            'alterman_id',
                            'order_id',
                            'item_id',
                            'customer_id',
                            'description',
                            'altration_amount',
                            'alteration_assign_date',
                            'receiving_from_alteration_date',
                            'alteration_images',
                            'alteration_audio',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                        ];
}
