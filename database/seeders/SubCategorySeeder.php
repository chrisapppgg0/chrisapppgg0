<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubCategorySeeder extends Seeder
{
    public function run()
    {
        $subCategories = [
            // Categoria Eletrônicos (ID 1)
            [
                'sub_category_name' => 'Smartphones',
                'sub_category_slug' => 'smartphones',
                'category_id' => 1
            ],
            // Categoria Moda (ID 2)
            [
                'sub_category_name' => 'Calçados',
                'sub_category_slug' => 'calcados',
                'category_id' => 2
            ],
            // Categoria Casa e Decoração (ID 3)
            [
                'sub_category_name' => 'Iluminação',
                'sub_category_slug' => 'iluminacao',
                'category_id' => 3
            ],
        ];

        DB::table('sub_categories')->insert($subCategories);
    }
}
