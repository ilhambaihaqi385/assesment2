<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'name_product' => 'Grilled Cheese',
                'stock_product' => 29,
                'price_product' => 95699,
                'desc_product' => 'BBQ sauce',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_product' => 'Little Bacon Burger',
                'stock_product' => 41,
                'price_product' => 65086,
                'desc_product' => 'Chili sauce',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_product' => 'Little Cheeseburger',
                'stock_product' => 34,
                'price_product' => 73472,
                'desc_product' => 'Chili sauce',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}