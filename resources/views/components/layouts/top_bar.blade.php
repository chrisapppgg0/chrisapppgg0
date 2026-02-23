{{--
    A margem 'ml-64' empurra a barra para a direita para não sobrepor a Sidebar fixa.
--}}
<header class="fixed top-0 right-0 left-53 h-16 bg-white border-b border-zinc-200 z-30 flex items-center justify-between px-8 transition-all duration-300">

    {{-- Search Area (Mockup visual conforme imagem) --}}
    <div class="flex-1 max-w-xl">
        <div class="relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-zinc-400">
                <i class="fa-solid fa-magnifying-glass"></i>
            </span>
            <input type="text"
                   class="w-full bg-zinc-50 border border-zinc-200 text-zinc-900 text-sm rounded-lg pl-10 pr-3 py-2 outline-none focus:bg-white focus:border-zinc-300 transition-colors placeholder:text-zinc-400 mr-2"
                   placeholder="Pesquisar...">
        </div>
    </div>

    {{-- User Area & Notifications --}}
    <div class="flex items-center gap-6">

        {{-- Notification Bell --}}
        <button class="relative text-zinc-500 hover:text-zinc-900 transition-colors cursor-pointer">
            <i class="fa-regular fa-bell text-xl ml-6"></i>
            {{-- Indicador visual de nova notificação (Opcional) --}}
            <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
        </button>

        {{-- Divider --}}
        <div class="h-6 w-px bg-zinc-200"></div>

        {{-- User Profile Dropdown Trigger --}}
        <div class="flex items-center gap-3 cursor-pointer group">
            <div class="text-right hidden sm:block">
                <p class="text-sm font-bold text-zinc-900 leading-tight group-hover:text-cyan-600 transition-colors">
                    {{ auth()->user()->name ?? 'Visitante' }}
                </p>
                <p class="text-[10px] font-semibold uppercase tracking-wider text-zinc-500">
                    {{ auth()->user()->role ?? 'Perfil' }}
                </p>
            </div>

            {{-- Foto de Perfil --}}
            <img src="{{ auth()->user()->photo ? asset('storage/' . auth()->user()->photo) : asset('assets/images/user_default_image.png') }}"
                 alt="User Avatar"
                 class="h-9 w-9 rounded-full object-cover border border-zinc-200">
        </div>
    </div>
</header>
