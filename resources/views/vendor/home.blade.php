<x-layouts.auth-layout subtitle="{{ empty($subtitle) ? '' : $subtitle }}">

    {{-- Header Content --}}
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="title-1 text-2xl">Olá, {{ $shopName ?? auth()->user()->name }}</h1>
            <p class="title-4">Aqui está o resumo do desempenho da sua loja.</p>
        </div>
    </div>

    {{-- Metrics Grid (4 Cards) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-10">

        {{-- Card 1: Faturamento --}}
        <div class="main-card p-6 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-4">
                <span class="title-4 !mt-0 uppercase tracking-widest text-xs font-semibold">Faturamento</span>
                <div class="w-10 h-10 rounded-full bg-cyan-50 flex items-center justify-center text-cyan-600">
                    <i class="fa-solid fa-brazilian-real-sign"></i>
                </div>
            </div>
            <div>
                <h3 class="title-1 text-3xl">
                    R$ {{ number_format($metrics['total_revenue'] ?? 0, 2, ',', '.') }}
                </h3>
            </div>
        </div>

        {{-- Card 2 Faturamento --}}
        <div class="main-card p-6 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-4">
                <span class="title-4 !mt-0 uppercase tracking-widest text-xs font-semibold">Quantidade de vendas</span>
                <div class="w-10 h-10 rounded-full bg-cyan-50 flex items-center justify-center text-cyan-600">
                    <i class="fa-solid fa-cart-flatbed"></i>
                </div>
            </div>
            <div>
                <h3 class="title-1 text-3xl">{{ $metrics['total_quantity'] ?? 0 }}</h3>
            </div>
        </div>

        {{-- Card 2: Pedidos Pendentes --}}
        <div class="main-card p-6 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-4">
                <span class="title-4 !mt-0 uppercase tracking-widest text-xs font-semibold">Pendentes</span>
                {{-- Alerta sutil em laranja para itens que precisam de atenção --}}
                <div class="w-10 h-10 rounded-full bg-orange-50 flex items-center justify-center text-orange-500">
                    <i class="fa-solid fa-box-open"></i>
                </div>
            </div>
            <div>
                <h3 class="title-1 text-3xl">{{ $metrics['pending_orders'] ?? 0 }}</h3>
            </div>
        </div>

        {{-- Card 3: Produtos Ativos --}}
        <div class="main-card p-6 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-4">
                <span class="title-4 !mt-0 uppercase tracking-widest text-xs font-semibold">Produtos disponíveis</span>
                <div class="w-10 h-10 rounded-full bg-cyan-50 flex items-center justify-center text-cyan-600">
                    <i class="fa-solid fa-tags"></i>
                </div>
            </div>
            <div>
                <h3 class="title-1 text-3xl">{{ $metrics['active_products'] ?? 0 }}</h3>
            </div>
        </div>

        {{-- Card 4: Cupons Ativos --}}
        <div class="main-card p-6 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-4">
                <span class="title-4 !mt-0 uppercase tracking-widest text-xs font-semibold">Cupons</span>
                <div class="w-10 h-10 rounded-full bg-cyan-50 flex items-center justify-center text-cyan-600">
                    <i class="fa-solid fa-ticket"></i>
                </div>
            </div>
            <div>
                <h3 class="title-1 text-3xl">{{ $metrics['active_coupons'] ?? 0 }}</h3>
            </div>
        </div>
    </div>

    {{-- Data Section (Recent Orders & Low Stock) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Recent Orders Table --}}
        <div class="main-card p-6 lg:col-span-2">
            <div class="mb-6">
                <h2 class="title-2">Últimos Pedidos</h2>
                <p class="title-4">Suas 5 vendas mais recentes.</p>
            </div>

            @if($recentOrders->isEmpty())
                <div class="py-8 text-center border border-dashed border-zinc-200 rounded-xl bg-zinc-50">
                    <p class="title-4">Nenhum pedido recente encontrado.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-zinc-200">
                                <th class="pb-3 text-xs font-semibold uppercase tracking-wider text-zinc-500">Pedido</th>
                                <th class="pb-3 text-xs font-semibold uppercase tracking-wider text-zinc-500">Produto</th>
                                <th class="pb-3 text-xs font-semibold uppercase tracking-wider text-zinc-500 text-center">Qtd</th>
                                <th class="pb-3 text-xs font-semibold uppercase tracking-wider text-zinc-500 text-right">Total</th>
                                <th class="pb-3 text-xs font-semibold uppercase tracking-wider text-zinc-500 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm text-zinc-700">
                            @foreach($recentOrders as $item)
                                <tr class="border-b border-zinc-100 last:border-0 hover:bg-zinc-50/50 transition-colors">
                                    <td class="py-4 font-medium text-zinc-900">{{ $item->order->order_number ?? 'N/A' }}</td>
                                    <td class="py-4 text-zinc-600 truncate max-w-[200px]">{{ $item->product->product_name ?? 'Produto Indisponível' }}</td>
                                    <td class="py-4 text-center">{{ $item->quantity }}</td>
                                    <td class="py-4 text-right font-medium">R$ {{ number_format($item->total, 2, ',', '.') }}</td>
                                    <td class="py-4 text-right">
                                        <span class="inline-flex items-center px-2 py-1 rounded-md text-[11px] font-semibold uppercase tracking-wider bg-zinc-100 text-zinc-600">
                                            {{ $item->item_status }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Low Stock Alerts --}}
        <div class="main-card p-6 lg:col-span-1">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h2 class="title-2">Atenção ao Estoque</h2>
                    <p class="title-4">Produtos acabando.</p>
                </div>
                <div class="text-orange-500 bg-orange-50 px-3 py-1 rounded-lg text-xs font-bold">
                    <= 10 unid
                </div>
            </div>

            @if($lowStockItems->isEmpty())
                <div class="py-8 text-center border border-dashed border-zinc-200 rounded-xl bg-zinc-50">
                    <p class="title-4 text-emerald-600"><i class="fa-solid fa-check-circle mr-1"></i> Estoque normalizado.</p>
                </div>
            @else
                <ul class="space-y-4">
                    @foreach($lowStockItems as $product)
                        <li class="flex items-center justify-between pb-4 border-b border-zinc-100 last:border-0 last:pb-0">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded bg-zinc-100 flex items-center justify-center text-zinc-400">
                                    <i class="fa-solid fa-box"></i>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-sm font-medium text-zinc-900 truncate max-w-[150px]" title="{{ $product->product_name }}">
                                        {{ $product->product_name }}
                                    </span>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-red-600 bg-red-50 px-2 py-1 rounded-md">
                                {{ $product->product_quantity }} restantes
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

    </div>

</x-layouts.auth-layout>
