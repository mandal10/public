<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inventory extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
                            'slug',
                            'vendor_id',
                            'item_id',
                            'mfid',
                            'article_no',
                            'qr_code',
                            'qty',
                            'alert_level',
                            'buying_price',
                            'selling_price',
                            'margin_by_time',
                            'margin_by_amount',
                            'block_no',
                            'images',
                            'added_by',
                            'updated_by',
                            'deleted_by'
                          ];
                          
    // inventory having hasOne relation with vendor
    public function vendor():HasOne
    {
        return $this->hasOne(Vendor::class,'id','vendor_id');
    } 
    // for customizing the created date
    public function getCreatedAtAttribute($date)
    {
        return Carbon::parse($date)->format('d/m/Y');
    }
    // inventory is having HasMany relation with inventory_stocks
    public function inventoryStocks():HasMany
    {
        return $this->hasMany(InventoryStock::class,'inventory_id','id');
    }

    /**
     * @method Get vendor details
     * @param
     * @return detail
     */
    public function getItem():HasOne
    {
        return $this->hasOne(Vendor::class,'id','item_id');
    } 


}
