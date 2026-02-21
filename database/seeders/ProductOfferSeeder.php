<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductOfferSeeder extends Seeder
{
    public function run()
    {
        $offers = [
            [
                'hot_deal' => 1,
                'featured_product' => 1,
                'special_offer' => 0,
                'special_deal' => 1,
                'offer_product_id' => 1
            ],
            [
                'hot_deal' => 0,
                'featured_product' => 1,
                'special_offer' => 1,
                'special_deal' => 0,
                'offer_product_id' => 2
            ],
        ];

        DB::table('product_offers')->insert($offers);
    }
}
