<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderItemStatus extends Model
{
  use HasFactory, SoftDeletes;

  protected $fillable = [
                          'order_id',
                          'item_id',
                          'customer_id',
                          'salesman_id',
                          'item_qr',
                          'measurement_status',
                          'inventory_status',
                          'fabric_collector_status',
                          'pattern_cutter_status',
                          'trims_status',
                          'factory_head_status',
                          'quality_status',
                          'inhouse_status',
                          'trail_status',
                          'delivery_status',
                          'billing_status',
                          'item_current_status',
                          'inhouse_receiving_date'
                        ];

  public function customer()
  {
    return $this->belongsTo(Customer::class, 'customer_id');
  }
  public function salesman()
  {
    return $this->belongsTo(User::class, 'salesman_id');
  }

  public function item()
  {
    return $this->belongsTo(OrderDetail::class, 'item_id'); // Assuming an item relationship exists
  }
  public function ordersdetail()
  {
    return $this->belongsTo(Order::class, 'order_id'); // Assuming an item relationship exists
  }

}
