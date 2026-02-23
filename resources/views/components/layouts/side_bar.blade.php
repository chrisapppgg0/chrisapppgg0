<aside class="fixed left-0 top-0 h-screen w-55 bg-[var(--color-bg-main)] border-r border-zinc-200 overflow-y-auto z-40 flex flex-col transition-all duration-300">

    {{-- Header / Logo --}}
    <div class="h-16 flex items-center px-6 border-b border-zinc-200">
        <a href="{{ route('vendor.home') }}" class="flex items-center gap-3">
            <img src="{{ asset('assets/images/favicon.ico') }}" class="w-8 h-8" alt="Logo">
            <span class="title-1 text-lg uppercase tracking-widest text-zinc-900">{{ config('app.name') }}</span>
        </a>
    </div>

    {{-- Navigation Menu --}}
    <nav class="flex-1 px-4 py-6 space-y-1">

        {{-- ADMIN DOMAIN --}}
        @can('admin_and_vendor')
            <div class="pt-2">
                <p class="px-2 text-[10px] font-bold uppercase tracking-[0.2em] text-zinc-400 mb-3">admin</p>

                <a href="{{ route('vendor.home') }}" class="btn-acess">
                    <i class="fa-solid fa-chart-pie btn-format"></i>
                    <span>Dashboard Geral</span>
                </a>

                <a href="#" class="btn-acess">
                    <i class="fa-solid fa-store btn-format"></i>
                    <span>Lojas ativas</span>
                </a>

                <a href="#" class="btn-acess">
                    <i class="fa-solid fa-star btn-format"></i>
                    <span>Marcas</span>
                </a>

                <a href="#" class="btn-acess">
                    <i class="fa-solid fa-list btn-format"></i>
                    <span>Categorias</span>
                </a>

                <a href="#" class="btn-acess">
                    <i class="fa-solid fa-tags btn-format"></i>
                    <span>Subcategorias</span>
                </a>
            </div>
        @endcan

        {{-- VENDOR DOMAIN --}}
        @can('admin_and_vendor')
            <div class="pt-6">
                <p class="px-2 text-[10px] font-bold uppercase tracking-[0.2em] text-zinc-400 mb-3">vendor</p>

                <a href="{{ route('vendor.home') }}" class="btn-acess">
                    <i class="fa-solid fa-chart-line btn-format"></i>
                    <span>Meu Painel</span>
                </a>

                <a href="#" class="btn-acess">
                    <i class="fa-solid fa-cart-flatbed btn-format"></i>
                    <span>Vendas</span>
                </a>

                <a href="#" class="btn-acess">
                    <i class="fa-solid fa-box btn-format"></i>
                    <span>Produtos</span>
                </a>

                <a href="#" class="btn-acess">
                    <i class="fa-solid fa-ticket btn-format"></i>
                    <span>Cupons de desconto</span>
                </a>

                <a href="#" class="btn-acess">
                    <i class="fa-solid fa-wallet btn-format"></i>
                    <span>Financeiro</span>
                </a>

                <a href="#" class="btn-acess">
                    <i class="fa-solid fa-gear btn-format"></i>
                    <span>Configurações</span>
                </a>
            </div>
        @endcan

        {{-- USER DOMAIN --}}
        @can('admin_and_vendor')
            <div class="pt-6">
                <p class="px-2 text-[10px] font-bold uppercase tracking-[0.2em] text-zinc-400 mb-3">cliente</p>

                <a href="{{ route('vendor.home') }}" class="btn-acess">
                    <i class="fa-solid fa-house-user btn-format"></i>
                    <span>Resumo da Conta</span>
                </a>

                <a href="#" class="btn-acess">
                    <i class="fa-solid fa-bag-shopping btn-format"></i>
                    <span>Meus Pedidos</span>
                </a>

                <a href="#" class="btn-acess">
                    <i class="fa-solid fa-heart btn-format"></i>
                    <span>Favoritos</span>
                </a>

                <a href="#" class="btn-acess">
                    <i class="fa-solid fa-location-dot btn-format"></i>
                    <span>Endereços</span>
                </a>

                <a href="#" class="btn-acess">
                    <i class="fa-regular fa-user btn-format"></i>
                    <span>Meu Perfil</span>
                </a>
            </div>
        @endcan

    </nav>
</aside>




