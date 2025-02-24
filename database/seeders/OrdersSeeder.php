<?php

namespace Database\Seeders;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrdersSeeder extends Seeder
{
    protected $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $orderData = [
            [
                'customer_id'             => 1,
                'order_no'                => 'ORDER01',
                'slug'                    => str()->random(10),
                'order_type'              => 1,
                'measurment_assign_to'    => 1,
                'measurment_status'       => 1,
                'status'                  => 1,
                'total_item'              => 3,
                'advance_payment_status'  => 0,
                'added_by'                => 14,
                'created_at'              => Carbon::now()->toDateTimeString(),
                'updated_at'              => Carbon::now()->toDateTimeString(),
            ],
            [
                'customer_id'             => 1,
                'order_no'                => 'ORDER02',
                'slug'                    => str()->random(10),
                'order_type'              => 1,
                'measurment_assign_to'    => 1,
                'measurment_status'       => 1,
                'status'                  => 1,
                'total_item'              => 3,
                'advance_payment_status'  => 0,
                'added_by'                => 14,
                'created_at'              => Carbon::now()->toDateTimeString(),
                'updated_at'              => Carbon::now()->toDateTimeString(),
            ],
            [
                'customer_id'             => 1,
                'order_no'                => 'ORDER03',
                'slug'                    => str()->random(10),
                'order_type'              => 1,
                'measurment_assign_to'    => 1,
                'measurment_status'       => 1,
                'status'                  => 1,
                'total_item'              => 3,
                'advance_payment_status'  => 0,
                'added_by'                => 14,
                'created_at'              => Carbon::now()->toDateTimeString(),
                'updated_at'              => Carbon::now()->toDateTimeString(),
            ],
            [
                'customer_id'             => 2,
                'order_no'                => 'ORDER04',
                'order_type'              => 1,
                'slug'                    => str()->random(10),
                'measurment_assign_to'    => 1,
                'measurment_status'       => 1,
                'status'                  => 1,
                'total_item'              => 3,
                'advance_payment_status'  => 0,
                'added_by'                => 15,
                'created_at'              => Carbon::now()->toDateTimeString(),
                'updated_at'              => Carbon::now()->toDateTimeString(),
            ],
            [
                'customer_id'             => 2,
                'order_no'                => 'ORDER05',
                'order_type'              => 1,
                'slug'                    => str()->random(10),
                'measurment_assign_to'    => 1,
                'measurment_status'       => 1,
                'status'                  => 1,
                'total_item'              => 3,
                'advance_payment_status'  => 0,
                'added_by'                => 15,
                'created_at'              => Carbon::now()->toDateTimeString(),
                'updated_at'              => Carbon::now()->toDateTimeString(),
            ],
            [
                'customer_id'             => 2,
                'order_no'                => 'ORDER06',
                'order_type'              => 1,
                'slug'                    => str()->random(10),
                'measurment_assign_to'    => 1,
                'measurment_status'       => 1,
                'status'                  => 1,
                'total_item'              => 3,
                'advance_payment_status'  => 0,
                'added_by'                => 15,
                'created_at'              => Carbon::now()->toDateTimeString(),
                'updated_at'              => Carbon::now()->toDateTimeString(),
            ],
            [
                'customer_id'             => 3,
                'order_no'                => 'ORDER07',
                'order_type'              => 1,
                'slug'                    => str()->random(10),
                'measurment_assign_to'    => 1,
                'measurment_status'       => 1,
                'status'                  => 1,
                'total_item'              => 3,
                'advance_payment_status'  => 0,
                'added_by'                => 15,
                'created_at'              => Carbon::now()->toDateTimeString(),
                'updated_at'              => Carbon::now()->toDateTimeString(),
            ],
            [
                'customer_id'             => 3,
                'order_no'                => 'ORDER08',
                'order_type'              => 1,
                'slug'                    => str()->random(10),
                'measurment_assign_to'    => 3,
                'measurment_status'       => 1,
                'status'                  => 1,
                'total_item'              => 7,
                'advance_payment_status'  => 0,
                'added_by'                => 14,
                'created_at'              => Carbon::now()->toDateTimeString(),
                'updated_at'              => Carbon::now()->toDateTimeString(),
            ],
            [
                'customer_id'             => 3,
                'order_no'                => 'ORDER09',
                'order_type'              => 1,
                'slug'                    => str()->random(10),
                'measurment_assign_to'    => 3,
                'measurment_status'       => 1,
                'status'                  => 1,
                'total_item'              => 8,
                'advance_payment_status'  => 0,
                'added_by'                => 14,
                'created_at'              => Carbon::now()->toDateTimeString(),
                'updated_at'              => Carbon::now()->toDateTimeString(),
            ],
            [
                'customer_id'             => 4,
                'order_no'                => 'ORDER10',
                'order_type'              => 1,
                'slug'                    => str()->random(10),
                'measurment_assign_to'    => 1,
                'measurment_status'       => 1,
                'status'                  => 1,
                'total_item'              => 6,
                'advance_payment_status'  => 1,
                'added_by'                => 14,
                'created_at'              => Carbon::now()->toDateTimeString(),
                'updated_at'              => Carbon::now()->toDateTimeString(),
            ],
            [
                'customer_id'             => 4,
                'order_no'                => 'ORDER11',
                'order_type'              => 1,
                'slug'                    => str()->random(10),
                'measurment_assign_to'    => 2,
                'measurment_status'       => 1,
                'status'                  => 1,
                'total_item'              => 2,
                'advance_payment_status'  => 1,
                'added_by'                => 14,
                'created_at'              => Carbon::now()->toDateTimeString(),
                'updated_at'              => Carbon::now()->toDateTimeString(),
            ],
        ];
            foreach($orderData as $item)
            {
                $this->order->create($item);
            }
    }
}
