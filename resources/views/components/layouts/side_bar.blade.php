<aside class="fixed left-0 top-0 h-screen w-53 bg-[var(--color-bg-main)] border-r border-zinc-200 overflow-y-auto z-40 flex flex-col transition-all duration-300">

    {{-- Header / Logo --}}
    <div class="h-16 flex items-center px-6 border-b border-zinc-200">
        <a href="{{ route('main.home') }}" class="flex items-center gap-3">
            <img src="{{ asset('assets/images/favicon.ico') }}" class="w-8 h-8" alt="Logo">
            <span class="title-1 text-lg uppercase tracking-widest text-zinc-900">{{ config('app.name') }}</span>
        </a>
    </div>

    {{-- Navigation Menu --}}
    <nav class="flex-1 px-4 py-6 space-y-1">

        <p class="px-2 text-[10px] font-bold uppercase tracking-[0.2em] text-zinc-400 mb-3">Usuário</p>

        {{-- Profile --}}
        <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-zinc-600 hover:text-cyan-600 hover:bg-cyan-50/50 transition-colors">
            <i class="fa-regular fa-user-circle text-lg w-5 text-center"></i>
            <span>Perfil</span>
        </a>

        {{-- Logout --}}
        <form action="#" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-zinc-600 hover:text-red-600 hover:bg-red-50/50 transition-colors cursor-pointer">
                <i class="fa-solid fa-arrow-right-from-bracket text-lg w-5 text-center"></i>
                <span>Sair</span>
            </button>
        </form>

        {{-- Admin Exclusive Menus --}}
        @can('admin')
            <div class="pt-6">
                <p class="px-2 text-[10px] font-bold uppercase tracking-[0.2em] text-zinc-400 mb-3">Gestão</p>

                <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-zinc-600 hover:text-cyan-600 hover:bg-cyan-50/50 transition-colors">
                    <i class="fa-solid fa-store text-lg w-5 text-center"></i>
                    <span>Lojas / Vendedores</span>
                </a>

                <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-zinc-600 hover:text-cyan-600 hover:bg-cyan-50/50 transition-colors">
                    <i class="fa-solid fa-tags text-lg w-5 text-center"></i>
                    <span>Marcas</span>
                </a>
            </div>
        @endcan

        {{-- Shared Menus (Admin and Vendor) --}}
        @can('admin_and_vendor')
            <div class="pt-6">
                <p class="px-2 text-[10px] font-bold uppercase tracking-[0.2em] text-zinc-400 mb-3">Catálogo</p>

                <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-zinc-600 hover:text-cyan-600 hover:bg-cyan-50/50 transition-colors">
                    <i class="fa-solid fa-box-open text-lg w-5 text-center"></i>
                    <span>Produtos</span>
                </a>

                <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-zinc-600 hover:text-cyan-600 hover:bg-cyan-50/50 transition-colors">
                    <i class="fa-solid fa-star text-lg w-5 text-center"></i>
                    <span>Categorias</span>
                </a>

                <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-zinc-600 hover:text-cyan-600 hover:bg-cyan-50/50 transition-colors">
                    <i class="fa-solid fa-list text-lg w-5 text-center"></i>
                    <span>Sub categorias</span>
                </a>

                <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-zinc-600 hover:text-cyan-600 hover:bg-cyan-50/50 transition-colors">
                    <i class="fa-solid fa-ticket text-lg w-5 text-center"></i>
                    <span>Cupons</span>
                </a>

            </div>
        @endcan

    </nav>
</aside>
