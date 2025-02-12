<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FabricSelling extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable= [
                           'slug',
                           'order_no',
                           'customer_name',
                           'contact',
                           'total_item',
                           'sub_total_amount',
                           'discount_voucher',
                           'discount',
                           'total_amount',
                           'status',
                           'payment_status',
                           'added_by',
                           'updated_by',
                           'deleted_by',
                         ];

            /**
             * @method helps to define relation between added_by key with users
             * @param
             * @return relation
             */
            public function getSalesman():BelongsTo
            {
              return $this->belongsTo(User::class,'added_by');
            }

            /**
             * @method helps to define relation between added_by key with users
             * @param
             * @return relation
             */
             public function getFabricSellingItems():HasMany
             {
               return $this->hasMany(FabricSellingItem::class,'fabric_selling_id','id');
             }
}

