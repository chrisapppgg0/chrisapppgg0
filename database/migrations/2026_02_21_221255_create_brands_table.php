<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('brands', function (Blueprint $table) {
            // No diagrama: brand_id int(11)
            $table->id();

            $table->string('brand_name', 150);
            $table->string('brand_image', 250)->nullable();
            $table->string('brand_slug', 150)->unique();

            $table->timestamps();
            $table->dateTime('deleted_at')->nullable()->default(null);
        });
    }

    public function down()
    {
        Schema::dropIfExists('brands');
    }
};
