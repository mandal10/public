<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
                            'type',
                            'inventory_id',
                            'order_id',
                            'order_item_id',
                            'assign_to',
                            'assign_by',
                            'description',
                            'is_read',
                          ];
}
