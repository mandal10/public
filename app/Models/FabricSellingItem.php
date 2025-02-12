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
                            'added_by',
                            'updated_by',
                            'deleted_by',
                         ];
    /**
     * @method Get inventory Details
     * @param
     * @return detail
     */
    public function getInventory():BelongsTo
    {
        return $this->belongsTo(Inventory::class, 'inventory_id');
    }
}
