<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Models\VendorShop;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pegar todos os clientes disponíveis
        $customers = User::where('role', 'user')->get();
        // 2. Pegar todas as lojas
        $shops = VendorShop::all();

        if ($customers->isEmpty() || $shops->isEmpty()) {
            return;
        }

        // 3. Loop: Para cada loja, vamos gerar 3 vendas exclusivas
        foreach ($shops as $shop) {

            // Pegar os produtos APENAS desta loja para não vender produto do concorrente
            $shopProducts = Product::where('vendor_id', $shop->id)->get();
            if ($shopProducts->isEmpty()) continue;

            // Criar 3 vendas separadas
            for ($i = 0; $i < 3; $i++) {

                $customer = $customers->random(); // Puxa um cliente aleatório
                $product = $shopProducts->random(); // Puxa um produto aleatório da loja
                $quantity = rand(1, 3);
                $itemTotal = $product->product_price * $quantity;
                $shipping = 15.00;

                // Simular datas diferentes (entre 1 e 30 dias atrás) para o gráfico do Dashboard ficar bonito
                $randomDate = Carbon::now()->subDays(rand(1, 30));

                // A. Criar a Capa do Pedido
                $order = Order::create([
                    'user_id' => $customer->id,
                    'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                    'total_amount' => $itemTotal + $shipping,
                    'shipping_amount' => $shipping,
                    'payment_status' => 'paid',
                    'order_status' => 'delivered',
                    'shipping_address' => 'Endereço Simulado, ' . rand(10, 999),
                    'created_at' => $randomDate,
                    'updated_at' => $randomDate,
                ]);

                // B. Criar o Item vinculado ao Vendedor
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'vendor_id' => $shop->id, // Aqui está a mágica do Multi-Vendor
                    'quantity' => $quantity,
                    'price' => $product->product_price,
                    'total' => $itemTotal,
                    'item_status' => 'delivered',
                    'created_at' => $randomDate,
                    'updated_at' => $randomDate,
                ]);

                // C. Criar a Transação
                Transaction::create([
                    'order_id' => $order->id,
                    'user_id' => $customer->id,
                    'transaction_id' => 'STRIPE_TX_' . Str::random(10),
                    'payment_method' => 'stripe',
                    'amount' => $order->total_amount,
                    'currency' => 'BRL',
                    'status' => 'success',
                    'payload' => ['gateway_response' => 'Payment Authorized'],
                    'created_at' => $randomDate,
                    'updated_at' => $randomDate,
                ]);
            }
        }
    }
}
