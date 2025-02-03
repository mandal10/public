<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FreightAmount extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
                            'slug',
                            'hsn',
                            'percent',
                            'status',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                          ];
}
