<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('product_name', 250);
            $table->string('product_code', 250)->nullable();
            $table->string('product_tags', 250)->nullable();
            $table->string('product_colors', 250)->nullable();
            $table->text('product_short_description')->nullable();
            $table->text('product_long_description')->nullable();
            $table->string('product_slug', 250)->unique();
            $table->decimal('product_price', 15, 2); // RECOMENDAÇÃO: Alterado para decimal para precisão financeira
            $table->string('product_thumbnail', 250)->nullable();
            $table->tinyInteger('product_status')->default(1);
            $table->integer('product_quantity');

            // CORREÇÃO: Utilizando foreignId para mapear automaticamente para o campo 'id' das tabelas alvo
            $table->foreignId('sub_category_id')->constrained('sub_categories')->onDelete('cascade');
            $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade');
            $table->foreignId('vendor_id')->constrained('vendor_shop')->onDelete('cascade');

            $table->timestamps();
            $table->dateTime('deleted_at')->nullable()->default(null);
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
};
