<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'category_name' => 'Eletrônicos',
                'category_slug' => 'eletronicos',
                'category_image' => 'eletronicos.jpg'
            ],
            [
                'category_name' => 'Moda',
                'category_slug' => 'moda',
                'category_image' => 'moda.jpg'
            ],
            [
                'category_name' => 'Casa e Decoração',
                'category_slug' => 'casa-decoracao',
                'category_image' => 'casa.jpg'
            ],
        ];

        DB::table('categories')->insert($categories);
    }
}
