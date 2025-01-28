<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GarmentPreparationTime extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
                            'slug',
                            'item_id',
                            'no_item',
                            'till_booked_date',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                          ];
}
