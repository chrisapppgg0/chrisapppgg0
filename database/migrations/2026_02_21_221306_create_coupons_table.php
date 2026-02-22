<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('coupon_code', 250)->unique();
            $table->smallInteger('discount_amount');
            $table->timestamp('expiration_date')->nullable();
            $table->tinyInteger('coupon_status')->default(1);

            // CORREÇÃO: Apontando para o 'id' da tabela vendor_shop
            $table->foreignId('vendor_id')->constrained('vendor_shop')->onDelete('cascade');

            $table->timestamps();
            $table->dateTime('deleted_at')->nullable()->default(null);
        });
    }

    public function down()
    {
        Schema::dropIfExists('coupons');
    }
};
