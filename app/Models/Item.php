<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
                            'slug',
                            'image',
                            'name',
                            'customer_stiching_price',
                            'tailor_stiching_price',
                            'status',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                        ];

    /**
     * @method helps to define relation between item and inventory
     * @param
     * @return relation
     */
    public function getInventory():BelongsTo
    {
        return $this->belongsTo(Inventory::class,'id','item_id');
    }

     /**
     * @method helps to define relation between item and inventory
     * @param
     * @return relation
     */
    public function inventories()
    {
        return $this->hasMany(Inventory::class, 'item_id');
    }

}


