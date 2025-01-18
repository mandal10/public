<?php

namespace Database\Seeders;

use App\Models\Inventory;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    protected $inventory;

    public function __construct(Inventory $inventory)
    {
        $this->inventory = $inventory;
    }
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $inventoryData = [
            [
                'slug'             => str()->random(6),
                'vendor_id'        => 2,
                'artical_name'     => "Suit",
                'artical_no'       => "2",
                'qr_code'          => null,
                'qty'              => 5,
                'alert_level'      => 0,
                'buying_price'     => 3453,
                'selling_price'    => 4567,
                'margin_by_time'   => 0,
                'margin_by_amount' => 0,
                'block_no'         => 6,
                'images'           => null,
                'added_by'         => 4,
                'updated_by'       => 5,
                'created_at'       => Carbon::now()->toDateTimeString(),
                'updated_at'       => Carbon::now()->toDateTimeString(),
            ],
            [
                'slug'             => str()->random(6),
                'vendor_id'        => 2,
                'artical_name'     => "Coat",
                'artical_no'       => "2",
                'qr_code'          => null,
                'qty'              => 5,
                'alert_level'      => 0,
                'buying_price'     => 3453,
                'selling_price'    => 4567,
                'margin_by_time'   => 0,
                'margin_by_amount' => 0,
                'block_no'         => 6,
                'images'           => null,
                'added_by'         => 4,
                'updated_by'       => 5,
                'created_at'       => Carbon::now()->toDateTimeString(),
                'updated_at'       => Carbon::now()->toDateTimeString(),

            ],
            [
                'slug'             => str()->random(6),
                'vendor_id'        => 2,
                'artical_name'     => "Pant",
                'artical_no'       => "2",
                'qr_code'          => null,
                'qty'              => 5,
                'alert_level'      => 0,
                'buying_price'     => 3453,
                'selling_price'    => 4567,
                'margin_by_time'   => 0,
                'margin_by_amount' => 0,
                'block_no'         => 6,
                'images'           => null,
                'added_by'         => 4,
                'updated_by'       => 5,
                'created_at'       => Carbon::now()->toDateTimeString(),
                'updated_at'       => Carbon::now()->toDateTimeString(),

            ],
            [
                'slug'             => str()->random(6),
                'vendor_id'        => 2,
                'artical_name'     => "Kurta",
                'artical_no'       => "2",
                'qr_code'          => null,
                'qty'              => 5,
                'alert_level'      => 0,
                'buying_price'     => 3453,
                'selling_price'    => 4567,
                'margin_by_time'   => 0,
                'margin_by_amount' => 0,
                'block_no'         => 6,
                'images'           => null,
                'added_by'         => 4,
                'updated_by'       => 5,
                'created_at'       => Carbon::now()->toDateTimeString(),
                'updated_at'       => Carbon::now()->toDateTimeString(),

            ],
            [
                'slug'             => str()->random(6),
                'vendor_id'        => 2,
                'artical_name'     => "Jacket",
                'artical_no'       => "2",
                'qr_code'          => null,
                'qty'              => 5,
                'alert_level'      => 0,
                'buying_price'     => 3453,
                'selling_price'    => 4567,
                'margin_by_time'   => 0,
                'margin_by_amount' => 0,
                'block_no'         => 6,
                'images'           => null,
                'added_by'         => 4,
                'updated_by'       => 5,
                'created_at'       => Carbon::now()->toDateTimeString(),
                'updated_at'       => Carbon::now()->toDateTimeString(),

            ],
            [
                'slug'             => str()->random(6),
                'vendor_id'        => 2,
                'artical_name'     => "Suit",
                'artical_no'       => "2",
                'qr_code'          => null,
                'qty'              => 5,
                'alert_level'      => 0,
                'buying_price'     => 3453,
                'selling_price'    => 4567,
                'margin_by_time'   => 0,
                'margin_by_amount' => 0,
                'block_no'         => 6,
                'images'           => null,
                'added_by'         => 4,
                'updated_by'       => 5,
                'created_at'       => Carbon::now()->toDateTimeString(),
                'updated_at'       => Carbon::now()->toDateTimeString(),

            ],
            [
                'slug'             => str()->random(6),
                'vendor_id'        => 2,
                'artical_name'     => "Suit",
                'artical_no'       => "2",
                'qr_code'          => null,
                'qty'              => 5,
                'alert_level'      => 0,
                'buying_price'     => 3453,
                'selling_price'    => 4567,
                'margin_by_time'   => 0,
                'margin_by_amount' => 0,
                'block_no'         => 6,
                'images'           => null,
                'added_by'         => 4,
                'updated_by'       => 5,
                'created_at'       => Carbon::now()->toDateTimeString(),
                'updated_at'       => Carbon::now()->toDateTimeString(),

            ],
            [
                'slug'             => str()->random(6),
                'vendor_id'        => 2,
                'artical_name'     => "Suit",
                'artical_no'       => "2",
                'qr_code'          => null,
                'qty'              => 5,
                'alert_level'      => 0,
                'buying_price'     => 3453,
                'selling_price'    => 4567,
                'margin_by_time'   => 0,
                'margin_by_amount' => 0,
                'block_no'         => 6,
                'images'           => null,
                'added_by'         => 4,
                'updated_by'       => 5,
                'created_at'       => Carbon::now()->toDateTimeString(),
                'updated_at'       => Carbon::now()->toDateTimeString(),

            ],
            [
                'slug'             => str()->random(6),
                'vendor_id'        => 2,
                'artical_name'     => "Suit",
                'artical_no'       => "2",
                'qr_code'          => null,
                'qty'              => 5,
                'alert_level'      => 0,
                'buying_price'     => 3453,
                'selling_price'    => 4567,
                'margin_by_time'   => 0,
                'margin_by_amount' => 0,
                'block_no'         => 6,
                'images'           => null,
                'added_by'         => 4,
                'updated_by'       => 5,
                'created_at'       => Carbon::now()->toDateTimeString(),
                'updated_at'       => Carbon::now()->toDateTimeString(),

            ],
            [
                'slug'             => str()->random(6),
                'vendor_id'        => 2,
                'artical_name'     => "Suit",
                'artical_no'       => "2",
                'qr_code'          => null,
                'qty'              => 5,
                'alert_level'      => 0,
                'buying_price'     => 3453,
                'selling_price'    => 4567,
                'margin_by_time'   => 0,
                'margin_by_amount' => 0,
                'block_no'         => 6,
                'images'           => null,
                'added_by'         => 4,
                'updated_by'       => 5,
                'created_at'       => Carbon::now()->toDateTimeString(),
                'updated_at'       => Carbon::now()->toDateTimeString(),

            ],
            [
                'slug'             => str()->random(6),
                'vendor_id'        => 2,
                'artical_name'     => "Suit",
                'artical_no'       => "2",
                'qr_code'          => null,
                'qty'              => 5,
                'alert_level'      => 0,
                'buying_price'     => 3453,
                'selling_price'    => 4567,
                'margin_by_time'   => 0,
                'margin_by_amount' => 0,
                'block_no'         => 6,
                'images'           => null,
                'added_by'         => 4,
                'updated_by'       => 5,
                'created_at'       => Carbon::now()->toDateTimeString(),
                'updated_at'       => Carbon::now()->toDateTimeString(),

            ],
            [
                'slug'             => str()->random(6),
                'vendor_id'        => 2,
                'artical_name'     => "Suit",
                'artical_no'       => "2",
                'qr_code'          => null,
                'qty'              => 5,
                'alert_level'      => 0,
                'buying_price'     => 3453,
                'selling_price'    => 4567,
                'margin_by_time'   => 0,
                'margin_by_amount' => 0,
                'block_no'         => 6,
                'images'           => null,
                'added_by'         => 4,
                'updated_by'       => 5,
                'created_at'       => Carbon::now()->toDateTimeString(),
                'updated_at'       => Carbon::now()->toDateTimeString(),

            ],
        ];
        foreach($inventoryData as $item)
        {
            $this->inventory->create($item);
        }
    }
}
