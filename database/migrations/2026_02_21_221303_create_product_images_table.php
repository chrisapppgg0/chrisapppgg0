<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->string('product_image', 250);

            // CORREÇÃO: Apontando para o 'id' da tabela products
            $table->foreignId('image_product_id')->constrained('products')->onDelete('cascade');

            $table->timestamps();
            $table->dateTime('deleted_at')->nullable()->default(null);
        });
    }

    public function down()
    {
        Schema::dropIfExists('product_images');
    }
};
