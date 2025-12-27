<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            // --- APPAREL ---
            [
                'name' => 'Jersey Racing Team X',
                'category' => 'apparel',
                'manufacture_type' => 'Printing Sublime',
                'order_type' => 'pre_order',
                'price' => 150000,
                'description' => 'Full print sublime dengan bahan dryfit premium.',
            ],
            [
                'name' => 'Kaos Oversize Streetwear',
                'category' => 'apparel',
                'manufacture_type' => 'Sablon/DTF',
                'order_type' => 'ready_stock',
                'price' => 120000,
                'description' => 'Cotton combed 24s dengan sablon DTF resolusi tinggi.',
            ],
            [
                'name' => 'Polo Shirt Corporate',
                'category' => 'apparel',
                'manufacture_type' => 'Bordir',
                'order_type' => 'pre_order',
                'price' => 135000,
                'description' => 'Bordir komputer presisi logo perusahaan.',
            ],

            // --- BAGS ---
            [
                'name' => 'Tactical Waistbag',
                'category' => 'bag',
                'manufacture_type' => 'weistbag',
                'order_type' => 'ready_stock',
                'price' => 85000,
                'description' => 'Tas pinggang anti air material cordura.',
            ],
            [
                'name' => 'Canvas Totebag Art',
                'category' => 'bag',
                'manufacture_type' => 'totebag',
                'order_type' => 'pre_order',
                'price' => 45000,
                'description' => 'Totebag kanvas tebal bisa custom gambar.',
            ],

            // --- FOOTWEAR ---
            [
                'name' => 'Custom Sneakers High',
                'category' => 'footwear',
                'manufacture_type' => 'sepatu',
                'order_type' => 'pre_order',
                'price' => 450000,
                'description' => 'Hand painted custom sneakers.',
            ],
        ];

        DB::table('products')->insert($products);
    }
}
