<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Incentive extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable = [
                            'slug',
                            'type',
                            'order_type',
                            'beneficiary_id',
                            'order_id',
                            'order_detail_id',
                            'comment',
                            'transaction_type',
                            'tailor_amount',
                            'tailor_extra_amount',
                            'tailor_article_amount',
                            'amount',
                            'status',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                          ];
                          

    /**
     * @method Get order details
     * @param
     * @return relation
     */
    public function getOrderDetails():BelongsTo
    {
        return $this->belongsTo(Order::class,'order_id');
    }

    /**
     * @method Get order details
     * @param
     * @return relation
     */
    public function getOrderItemDetails():BelongsTo
    {
        return $this->belongsTo(OrderDetail::class,'order_detail_id');
    }


    /**
     * @method Get tailor details
     * @param
     * @return relation
     */
    public function getTailorDetails():BelongsTo
    {
        return $this->belongsTo(Tailor::class,'beneficiary_id');
    }

    /**
     * @method Get user info using beneficiary_id
     * @param
     * @return relation
     */
    public function beneficiaryInfo():BelongsTo
    {
        return $this->belongsTo(User::class,'beneficiary_id');
    }
}
