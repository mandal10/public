<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExtraFabric extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable= [
                            'slug',
                            'inventory_id',
                            'article_no',
                            'mfid',
                            'qty',
                            'note',
                            'status',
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
