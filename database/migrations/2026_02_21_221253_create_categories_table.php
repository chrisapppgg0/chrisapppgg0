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
        Schema::create('categories', function (Blueprint $table) {
            // No diagrama está como int(11), usamos increments ou id customizado
            $table->id();

            $table->string('category_name', 150);
            $table->string('category_image', 250)->nullable();
            $table->string('category_slug', 150)->unique();

            // Timestamps não estão no diagrama para esta tabela,
            // mas são recomendados para controle do Laravel.
            $table->timestamps();
            $table->dateTime('deleted_at')->nullable()->default(null);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('categories');
    }
};
