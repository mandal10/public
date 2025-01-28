<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MeasurmentTime extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
                            'slug',
                            'body_type',
                            'time',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                          ];
}
