<?php

namespace Database\Seeders;

use App\Models\OrderDetail;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderDetailSeeder extends Seeder
{
    protected $orderDetail;

    public function __construct(OrderDetail $orderDetail)
    {
        $this->orderDetail = $orderDetail;
    }
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $orderDetailData = [
            [
                'order_id'         => 1,
                'vendor_id'        => 1,
                'inventory_id'     => 1,
                'item_name'        => 'Coat',
                'artical_no'       => "ART01",
                'qty'              => 6,
                'garment_type'     => 'Coat',
                'total_amount'     => 6700,
                'slug'             => str()->random(10),
                'stitching_amount' => 1230,
                'booking_date'     => date('Y-m-d'),
                'delivery_date'    => date('Y-m-d'),
                'tailor_amount'    => 2344,
            ],
            [
                'order_id'         => 1,
                'vendor_id'        => 1,
                'inventory_id'     => 1,
                'item_name'        => 'coat',
                'garment_type'     => 'Coat',
                'artical_no'       => "ART01",
                'total_amount'     => 6700,
                'qty'              => 6,
                'slug'             => str()->random(10),
                'stitching_amount' => 1230,
                'booking_date'     => date('Y-m-d'),
                'delivery_date'    => date('Y-m-d'),
                'tailor_amount'    => 2344,
            ],
            [
                'order_id'  => 1,
                'vendor_id' => 1,
                'inventory_id' => 1,
                'item_name'    => 'pant',
                'artical_no'   => "ART01",
                'qty'      => 6,
                'total_amount'     => 8700,
                'garment_type'     => 'pant',
                'stitching_amount' => 1230,
                'slug'             => str()->random(10),
                'booking_date'     => date('Y-m-d'),
                'delivery_date'    => date('Y-m-d'),
                'tailor_amount'    => 2344,
            ],
            [
                'order_id'  => 2,
                'vendor_id' => 1,
                'inventory_id' => 8,
                'item_name'    => 'pant',
                'artical_no'   => "ART01",
                'qty'      => 6,
                'garment_type'     => 'pant',
                'total_amount'     => 1700,
                'stitching_amount' => 1230,
                'slug'             => str()->random(10),
                'booking_date'     => date('Y-m-d'),
                'delivery_date'    => date('Y-m-d'),
                'tailor_amount'    => 2344,
            ],
            [
                'order_id'  => 2,
                'vendor_id' => 1,
                'inventory_id' => 9,
                'item_name'    => 'shirt',
                'artical_no'   => "ART01",
                'qty'      => 6,
                'total_amount'     => 6000,
                'garment_type'     => 'shirt',
                'stitching_amount' => 1230,
                'slug'             => str()->random(10),
                'booking_date'     => date('Y-m-d'),
                'delivery_date'    => date('Y-m-d'),
                'tailor_amount'    => 2344,
            ],
            [
                'order_id'  => 3,
                'vendor_id' => 1,
                'inventory_id' => 9,
                'item_name'    => 'zareeShirt',
                'artical_no'   => "ART01",
                'qty'      => 6,
                'garment_type'     => 'zareeShirt',
                'stitching_amount' => 1230,
                'slug'             => str()->random(10),
                'total_amount'     => 3700,
                'booking_date'     => date('Y-m-d'),
                'delivery_date'    => date('Y-m-d'),
                'tailor_amount'    => 2344,
            ],
            [
                'order_id'  => 3,
                'vendor_id' => 1,
                'inventory_id' => 10,
                'item_name'    => 'zareeShirt',
                'artical_no'   => "ART01",
                'qty'      => 6,
                'total_amount'     => 1700,
                'garment_type'     => 'zareeShirt',
                'stitching_amount' => 1230,
                'slug'             => str()->random(10),
                'booking_date'     => date('Y-m-d'),
                'delivery_date'    => date('Y-m-d'),
                'tailor_amount'    => 2344,
            ],
            [
                'order_id'  => 4,
                'vendor_id' => 1,
                'inventory_id' => 10,
                'item_name'    => 'suit',
                'artical_no'   => "ART01",
                'qty'      => 6,
                'total_amount'     => 9700,
                'garment_type'     => 'suit',
                'slug'             => str()->random(10),
                'stitching_amount' => 1230,
                'booking_date'     => date('Y-m-d'),
                'delivery_date'    => date('Y-m-d'),
                'tailor_amount'    => 2344,
            ],
            [
                'order_id'  => 4,
                'vendor_id' => 1,
                'inventory_id' => 11,
                'item_name'    => 'jacket',
                'artical_no'   => "ART01",
                'qty'      => 6,
                'garment_type'     => 'jacket',
                'total_amount'     => 6500,
                'stitching_amount' => 1230,
                'slug'             => str()->random(10),
                'booking_date'     => date('Y-m-d'),
                'delivery_date'    => date('Y-m-d'),
                'tailor_amount'    => 2344,
            ],
            [
                'order_id'  => 5,
                'vendor_id' => 1,
                'inventory_id' => 11,
                'item_name'    => 'jacket',
                'artical_no'   => "ART01",
                'qty'      => 6,
                'total_amount'     => 6200,
                'slug'             => str()->random(10),
                'garment_type'     => 'jacket',
                'stitching_amount' => 1230,
                'booking_date'     => date('Y-m-d'),
                'delivery_date'    => date('Y-m-d'),
                'tailor_amount'    => 2344,
            ],
            [
                'order_id'         => 5,
                'vendor_id'        => 1,
                'inventory_id'     => 12,
                'item_name'        => 'coat',
                'artical_no'       => "ART01",
                'qty'              => 6,
                'slug'             => str()->random(10),
                'garment_type'     => 'coat',
                'stitching_amount' => 1230,
                'total_amount'     => 5700,
                'booking_date'     => date('Y-m-d'),
                'delivery_date'    => date('Y-m-d'),
                'tailor_amount'    => 2344,
            ],
            [
                'order_id'         => 6,
                'vendor_id'        => 1,
                'inventory_id'     => 12,
                'slug'             => str()->random(10),
                'item_name'        => 'coat',
                'artical_no'       => "ART01",
                'qty'              => 6,
                'garment_type'     => 'coat',
                'stitching_amount' => 1230,
                'total_amount'     => 6790,
                'booking_date'     => date('Y-m-d'),
                'delivery_date'    => date('Y-m-d'),
                'tailor_amount'    => 2344,
            ],
        ];
        foreach($orderDetailData as $item)
        {
            $this->orderDetail->create($item);
        }
    }
}
