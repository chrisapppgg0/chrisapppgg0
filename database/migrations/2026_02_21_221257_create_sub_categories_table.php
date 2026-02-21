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
        Schema::create('sub_categories', function (Blueprint $table) {
            // Conforme diagrama: sub_category_id int(11)
            $table->id('sub_category_id');

            $table->string('sub_category_name', 150); //
            $table->string('sub_category_image', 250)->nullable(); //
            $table->string('sub_category_slug', 150)->unique(); //

            // Chave Estrangeira para Categories
            // Nota: Usamos unsignedBigInteger para compatibilidade com o id() do Laravel
            $table->unsignedBigInteger('category_id');

            $table->timestamps(); // Presente no diagrama como created_at

            // Definição da constraint de integridade
            $table->foreign('category_id')
                  ->references('category_id')
                  ->on('categories')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sub_categories');
    }
};
