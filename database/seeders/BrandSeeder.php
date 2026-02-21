<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BrandSeeder extends Seeder
{
    public function run()
    {
        $brands = [
            [
                'brand_name' => 'Apple',
                'brand_slug' => 'apple',
                'brand_image' => 'apple.png'
            ],
            [
                'brand_name' => 'Samsung',
                'brand_slug' => 'samsung',
                'brand_image' => 'samsung.png'
            ],
            [
                'brand_name' => 'Nike',
                'brand_slug' => 'nike',
                'brand_image' => 'nike.png'
            ],
        ];

        DB::table('brands')->insert($brands);
    }
}
