<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Enquiry extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable = [
                            'slug',
                            'user_id',
                            'enq_photo',
                            'enq_audio',
                            'enq_description',
                            'res_photo',
                            'res_audio',
                            'res_description',
                            'updated_by',
                            'deleted_by'
                          ];
}
