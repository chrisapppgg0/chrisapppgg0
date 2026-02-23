<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Product;
use App\Models\SubCategory;
use App\Models\VendorShop;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Em vez de criar, buscamos a primeira SubCategoria e Marca que já foram criadas pelos seeders anteriores
        $subCategory = SubCategory::first();
        $brand = Brand::first();

        // 2. Obter as lojas dos vendedores
        $shops = VendorShop::all();

        // Trava de segurança: se os seeders anteriores falharam e não há dados, aborta
        if (!$subCategory || !$brand || $shops->isEmpty()) {
            return;
        }

        foreach ($shops as $shop) {
            // Criar 2 produtos para cada loja/vendedor existente
            for ($i = 1; $i <= 2; $i++) {
                $name = "Produto {$i} da loja {$shop->shop_name}";
                Product::create([
                    'product_name' => $name,
                    'product_slug' => Str::slug($name) . '-' . Str::random(5),
                    'product_code' => 'PROD-' . Str::random(5),
                    'product_price' => rand(100, 5000),
                    'product_quantity' => rand(10, 50),
                    'product_status' => 1,
                    'sub_category_id' => $subCategory->id, // Usa o ID existente
                    'brand_id' => $brand->id,             // Usa o ID existente
                    'vendor_id' => $shop->id,
                ]);
            }
        }
    }
}
