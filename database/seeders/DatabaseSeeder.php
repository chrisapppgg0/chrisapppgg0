<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            BrandSeeder::class,
            SubCategorySeeder::class,
            VendorShopSeeder::class,
            ProductSeeder::class,
            ProductImageSeeder::class,
            ProductOfferSeeder::class,
            CouponSeeder::class,
            OrderSeeder::class, // <-- Adicionado para gerar as vendas de teste
        ]);
    }
}
