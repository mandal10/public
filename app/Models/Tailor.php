<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tailor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
                            'slug',
                            'name',
                            'email',
                            'contact',
                            'adhaar',
                            'pan',
                            'address',
                            'status',
                            'extra_amount',
                            'balance',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                          ];
}
