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
        Schema::create('vendor_shop', function (Blueprint $table) {
            // No diagrama: vendor_id int(11)
            $table->id();

            $table->string('shop_name', 200);
            $table->text('shop_description')->nullable();

            // Chave Estrangeira para Users (Relacionamento 1:1 ou 1:N)
            // O tipo deve ser o mesmo da tabela original (bigint unsigned)
            $table->unsignedBigInteger('user_id');

            $table->timestamps();
            $table->dateTime('deleted_at')->nullable()->default(null);

            // Constraint ligando à tabela users existente
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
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
        Schema::dropIfExists('vendor_shop');
    }
};
