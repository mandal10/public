<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inventory extends Model
{
    use HasFactory, SoftDeletes;
   
    /**
     * @method helps to cast image json to array
     * @param nothing
     * @return array of image json
     */

    protected $fillable = [
                            'slug',
                            'vendor_id',
                            'item_id',
                            'mfid',
                            'article_no',
                            'qr_code',
                            'qty',
                            'alert_level',
                            'alert_status',
                            'buying_price',
                            'selling_price',
                            'margin_by_time',
                            'margin_by_amount',
                            'block_no',
                            'images',
                            'total_price',
                            'status',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                          ];
                          
     /**
     * @method helps to define relation between vendor and inventory
     * @param
     * @return relation
     */
    public function vendor():HasOne
    {
        return $this->hasOne(Vendor::class,'id','vendor_id');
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
 
     /**
     * @method helps to define relation between inventory and inventory stocks
     * @param
     * @return relation
     */
    public function inventoryStocks():HasMany
    {
        return $this->hasMany(InventoryStock::class,'inventory_id','id');
    }

    /**
     * @method Get vendor details
     * @param
     * @return details
     */
    public function getItem():HasOne
    {
        return $this->hasOne(Item::class,'id','item_id');
    } 


    /**
     * @method made it for has many relation ship
     * @param
     * @return detail
     */
    public function item():BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }


}
