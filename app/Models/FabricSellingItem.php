<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FabricSellingItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable= [
                            'slug',
                            'fabric_selling_id',
                            'inventory_id',
                            'mfid',
                            'article_no',
                            'qty',
                            'fabric_amt',
                            'receive_by_inventory',
                            'receive_by_delivery',
                            'item_qr',
                            'added_by',
                            'updated_by',
                            'deleted_by',
                         ];
                         
    /**
     * @method helps to define relation between inventory_id key with inventory
     * @param
     * @return relation
     */
    public function getInventory():BelongsTo
    {
        return $this->belongsTo(Inventory::class,'inventory_id','id');
    }

    /**
     * @method Get fabric selling details  
     * @param
     * @return relation
     */
    public function getFabricSelling():BelongsTo
    {
        return $this->belongsTo(FabricSelling::class,'fabric_selling_id','id');
    }

}
