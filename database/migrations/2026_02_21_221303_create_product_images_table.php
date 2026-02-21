<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->id('image_id'); // No diagrama: image_id int(11)
            $table->string('product_image', 250);

            // Chave Estrangeira para Product
            $table->unsignedBigInteger('image_product_id');

            $table->timestamps();

            $table->foreign('image_product_id')
                  ->references('product_id')
                  ->on('products')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('product_images');
    }
};
