<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('product_offers', function (Blueprint $table) {
            $table->id('offer_id'); // No diagrama: offer_id int(11)

            // Flags de ofertas conforme diagrama
            $table->tinyInteger('hot_deal')->default(0);
            $table->tinyInteger('featured_product')->default(0);
            $table->tinyInteger('special_offer')->default(0);
            $table->tinyInteger('special_deal')->default(0);

            // Chave Estrangeira para Product
            $table->unsignedBigInteger('offer_product_id');

            $table->timestamps();

            $table->foreign('offer_product_id')
                  ->references('product_id')
                  ->on('products')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('product_offers');
    }
};
