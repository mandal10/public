<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MeasurmentTime extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
                            'slug',
                            'tailor_id',
                            'body_type',
                            'time',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                          ];
    /**
     * @method Get user details
     * @param
     * @return response
     */
    public function getUserDetail():BelongsTo
    {
        return $this->belongsTo(User::class,'tailor_id');
    }

      /**
       * @method helps to define relation between tailor and measurement time
       * @param nothing
       * @return relation
       */
      public function measurmentPerson():BelongsTo
      {
        return $this->belongsTo(User::class,'tailor_id');
      }
}
