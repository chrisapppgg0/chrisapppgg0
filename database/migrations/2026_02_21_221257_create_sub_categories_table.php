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
            $table->id();
            $table->string('sub_category_name', 150);
            $table->string('sub_category_image', 250)->nullable();
            $table->string('sub_category_slug', 150)->unique();

            // CORREÇÃO: Cria a coluna category_id (FK) e aponta automaticamente para a coluna 'id' da tabela 'categories'
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');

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
        Schema::dropIfExists('sub_categories');
    }
};
