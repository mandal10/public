<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
                            'status',
                            'deleted_by'
                          ];
    /**
     * @method Get User
     * @param
     * @return user details
     */
    public function getUser():BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

      /**
     * @method helps to modify the created at date
     * @param
     * @return date
     */
    public function getCreatedAtAttribute($date)
    {
        return Carbon::parse($date)->format('Y-m-d');
    }
  
}
