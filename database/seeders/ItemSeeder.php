<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Item;
use Illuminate\Support\Str;

class ItemSeeder extends Seeder
{
    protected $item;

    public function __construct(Item $item)
    {
        $this->item = $item;
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $itemDetails =  [
                            [
                                'slug'    => Str::random(10)??'',
                                'image'   => ""??'',
                                'name'    => "Shirt"??'',
                                'added_by'=> 1 ??'',
                            ],
                            [
                                'slug'    => Str::random(10)??'',
                                'image'   => ""??'',
                                'name'    => "Pant"??'',
                                'added_by'=> 1 ??'',
                            ],
                            [
                                'slug'    => Str::random(10)??'',
                                'image'   => ""??'',
                                'name'    => "Coat"??'',
                                'added_by'=> 1 ??'',
                            ],
                            [
                                'slug'    => Str::random(10)??'',
                                'image'   => ""??'',
                                'name'    => "Suit"??'',
                                'added_by'=> 1 ??'',
                            ]
                        ];
        foreach($itemDetails as $itemDetail){
            $this->item->create($itemDetail);
        }
    }
}
