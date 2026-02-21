<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VendorShopSeeder extends Seeder
{
    public function run()
    {
        $shops = [
            [
                'shop_name' => 'Tech Master Store',
                'shop_description' => 'Especialistas em eletrônicos de última geração.',
                'user_id' => 2 // Referencia o Vendor1
            ],
            [
                'shop_name' => 'Fashion Hub',
                'shop_description' => 'As melhores tendências da moda mundial.',
                'user_id' => 3 // Referencia o Vendor2
            ],
        ];

        DB::table('vendor_shop')->insert($shops);
    }
}
