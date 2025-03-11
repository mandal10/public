<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PettyCash extends Model
{
    use HasFactory;
    protected $fillable = [
        'slug',
        'amount',
        'payment_type',
        'remark',
        'status',
        'added_by',
        'updated_by',
    ];
}
