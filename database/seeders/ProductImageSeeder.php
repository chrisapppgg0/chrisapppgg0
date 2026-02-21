<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductImageSeeder extends Seeder
{
    public function run()
    {
        $images = [
            ['product_image' => 'iphone_angle_1.jpg', 'image_product_id' => 1],
            ['product_image' => 'iphone_angle_2.jpg', 'image_product_id' => 1],
            ['product_image' => 'nike_sole_view.jpg', 'image_product_id' => 2],
        ];

        DB::table('product_images')->insert($images);
    }
}
