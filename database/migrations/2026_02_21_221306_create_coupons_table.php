<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id('coupon_id'); // No diagrama: coupon_id int(11)

            $table->string('coupon_code', 250)->unique();
            $table->smallInteger('discount_amount');
            $table->timestamp('expiration_date')->nullable();
            $table->tinyInteger('coupon_status')->default(1);

            // Chave Estrangeira para Vendor_shop
            $table->unsignedBigInteger('vendor_id');

            $table->timestamps();

            $table->foreign('vendor_id')
                  ->references('vendor_id')
                  ->on('vendor_shop')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('coupons');
    }
};
