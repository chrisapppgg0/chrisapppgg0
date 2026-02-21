<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'product_name' => 'iPhone 15 Pro Max',
                'product_code' => 'APP-IPH15PM',
                'product_tags' => 'smartphone, apple, ios',
                'product_colors' => 'Titanium, Black, Blue',
                'product_short_description' => 'O iPhone mais poderoso com chip A17 Pro.',
                'product_long_description' => 'Experiência completa com câmera de 48MP e acabamento em titânio aeroespacial.',
                'product_slug' => Str::slug('iPhone 15 Pro Max'),
                'product_price' => 9899.00,
                'product_thumbnail' => 'iphone15.jpg',
                'product_status' => 1, // Ativo
                'product_quantity' => 50,
                'sub_category_id' => 1, // Smartphones
                'brand_id' => 1,        // Apple
                'vendor_id' => 1,       // Tech Master Store
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Tênis Air Max 270',
                'product_code' => 'NK-AM270',
                'product_tags' => 'calçados, esporte, nike',
                'product_colors' => 'White, Black/Red',
                'product_short_description' => 'Conforto e estilo para o seu dia a dia.',
                'product_long_description' => 'O Nike Air Max 270 traz uma unidade Air visível no calcanhar para amortecimento leve.',
                'product_slug' => Str::slug('Tênis Air Max 270'),
                'product_price' => 799.90,
                'product_thumbnail' => 'airmax.jpg',
                'product_status' => 1,
                'product_quantity' => 120,
                'sub_category_id' => 2, // Calçados
                'brand_id' => 3,        // Nike
                'vendor_id' => 2,       // Fashion Hub
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('products')->insert($products);
    }
}
