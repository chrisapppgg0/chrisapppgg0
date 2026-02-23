<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');

            // A Regra de Ouro: Vínculo direto com a loja do vendedor
            $table->foreignId('vendor_id')->constrained('vendor_shop')->onDelete('cascade');

            $table->integer('quantity');
            $table->decimal('price', 15, 2); // Snapshot do preço no momento da compra
            $table->decimal('total', 15, 2);

            $table->string('item_status')->default('pending'); // Ex: Aprovado, Separado, Enviado
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
