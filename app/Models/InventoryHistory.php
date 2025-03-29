<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryHistory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable= [
                           'slug',
                           'inventory_id',
                           'type',
                           'order_type',
                           'item_id',
                           'customer_id',
                           'good_return_id',
                           'good_return_item_id',
                           'extra_fabric_id',
                           'in_date',
                           'out_date',
                           'qty',
                           'total_qty',
                           'amount',
                           'added_by',
                           'updated_by',
                           'deleted_by'
                        ];

    /**                    
     * @method Get Inventory details
     * @param
     * @return detail
     */
    public function getInventory():BelongsTo
    {
        return $this->belongsTo(Inventory::class,'inventory_id');
    } 
    
    /**                    
     * @method Get Cutomer details
     * @param
     * @return detail
     */
    public function getCutomer():BelongsTo
    {
        return $this->belongsTo(Customer::class,'customer_id','id');
    } 

}