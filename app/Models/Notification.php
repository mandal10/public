<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
                            'slug',
                            'artical_no',
                            'left_qty',
                            'description',
                            'mfid',
                          ];
}




