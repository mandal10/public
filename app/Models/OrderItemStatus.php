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
                          'fabric_collector_assign_date',
                          'fabric_collector_received_date',
                          'pattern_cutter_status',
                          'pattern_cutter_assign_date',
                          'pattern_cutter_received_date',
                          'trims_status',
                          'trims_assign_date',
                          'trims_received_date',
                          'factory_head_status',
                          'factory_head_assign_date',
                          'factory_head_received_date',
                          'quality_status',
                          'quality_assign_date',
                          'quality_received_date',
                          'inhouse_status',
                          'inhouse_assign_date',
                          'inhouse_receiving_date',
                          'trail_status',
                          'trail_request_date',
                          'trail_received_date',
                          'delivery_status',
                          'delivery_request_date',
                          'delivery_assign_date',
                          'delivery_received_date',
                          'billing_status',
                          'billing_assign_date',
                          'billing_complete_date',
                          'item_current_status',
                          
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
