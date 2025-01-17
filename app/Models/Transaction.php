<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
                            'slug',
                            'order_id',
                            'item_id',
                            'user_id',
                            'amount',
                            'description',
                            'status',
                            'transaction_type',
                            'transaction_for',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                          ];
}
