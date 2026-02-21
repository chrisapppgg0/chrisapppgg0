<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id('product_id');
            $table->string('product_name', 250);
            $table->string('product_code', 250)->nullable();
            $table->string('product_tags', 250)->nullable();
            $table->string('product_colors', 250)->nullable();
            $table->text('product_short_description')->nullable();
            $table->text('product_long_description')->nullable();
            $table->string('product_slug', 250)->unique();
            $table->double('product_price', 15, 2);
            $table->string('product_thumbnail', 250)->nullable();
            // CORREÇÃO: Alterado de binary para tinyInteger para aceitar valor padrão e representar status (0/1)
            $table->tinyInteger('product_status')->default(1);
            $table->integer('product_quantity');

            $table->unsignedBigInteger('sub_category_id');
            $table->unsignedBigInteger('brand_id');
            $table->unsignedBigInteger('vendor_id');

            $table->timestamps();

            $table->foreign('sub_category_id')->references('sub_category_id')->on('sub_categories')->onDelete('cascade');
            $table->foreign('brand_id')->references('brand_id')->on('brands')->onDelete('cascade');
            $table->foreign('vendor_id')->references('vendor_id')->on('vendor_shop')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
};
