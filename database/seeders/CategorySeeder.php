<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('category_product')->insert([
            [
                'name_category' => 'Makanan US',
                'desc_category' => 'Berisikan list makanan sedap khas Amerika',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_category' => 'Makanan Asia',
                'desc_category' => 'Berisikan list makanan sedap khas Asia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_category' => 'Makanan Ringan',
                'desc_category' => 'Berisikan list makanan ringan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}