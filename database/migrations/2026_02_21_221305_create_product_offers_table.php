<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('product_offers', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('hot_deal')->default(0);
            $table->tinyInteger('featured_product')->default(0);
            $table->tinyInteger('special_offer')->default(0);
            $table->tinyInteger('special_deal')->default(0);

            // CORREÇÃO: Apontando para o 'id' da tabela products
            $table->foreignId('offer_product_id')->constrained('products')->onDelete('cascade');

            $table->timestamps();
            $table->dateTime('deleted_at')->nullable()->default(null);
        });
    }

    public function down()
    {
        Schema::dropIfExists('product_offers');
    }
};
