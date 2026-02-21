<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CouponSeeder extends Seeder
{
    public function run()
    {
        $coupons = [
            [
                'coupon_code' => 'TECH10',
                'discount_amount' => 10,
                'expiration_date' => Carbon::now()->addDays(30),
                'coupon_status' => 1,
                'vendor_id' => 1
            ],
            [
                'coupon_code' => 'FASHION20',
                'discount_amount' => 20,
                'expiration_date' => Carbon::now()->addDays(15),
                'coupon_status' => 1,
                'vendor_id' => 2
            ],
        ];

        DB::table('coupons')->insert($coupons);
    }
}
