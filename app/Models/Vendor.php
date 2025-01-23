<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vendor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
                            'slug',
                            'company_name',
                            'account_head_name',
                            'gstin',
                            'contact_no',
                            'address',
                            'state',
                            'city',
                            'gst_state',
                            'pan',
                            'status',
                            'registration_date',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                          ];
    public function getCreatedAtAttribute($date)
    {
        return Carbon::parse($date)->format('d/m/Y');
    }
}



