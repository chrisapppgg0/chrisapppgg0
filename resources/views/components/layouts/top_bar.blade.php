{{--
    A margem 'ml-53' (ou 55, de acordo com o seu layout) empurra a barra para a direita para não sobrepor a Sidebar fixa.
--}}
<header class="fixed top-0 right-0 left-55 h-16 bg-white border-b border-zinc-200 z-30 flex items-center justify-between px-8 transition-all duration-300">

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
            {{-- Indicador visual de nova notificação --}}
            <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
        </button>

        {{-- Divider --}}
        <div class="h-6 w-px bg-zinc-200"></div>

        {{-- User Profile & Dropdown --}}
        <div class="relative group">

            {{-- Dropdown Trigger --}}
            <div class="flex items-center gap-3 cursor-pointer py-2">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-zinc-900 leading-tight group-hover:text-cyan-600 transition-colors">
                        {{ auth()->user()->name ?? 'Visitante' }}
                    </p>
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-zinc-500">
                        {{ auth()->user()->role ?? 'Perfil' }}
                    </p>
                </div>

                {{-- Ícone de seta para indicar que é um menu --}}
                <i class="fa-solid fa-chevron-down text-[10px] text-zinc-400 group-hover:text-cyan-600 transition-colors"></i>
            </div>

            {{-- Dropdown Menu --}}
            {{-- Fica invisível por padrão e aparece no hover do grupo --}}
            <div class="absolute right-0 top-full mt-1 w-48 bg-white border border-zinc-200 rounded-xl shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 overflow-hidden">
                <div class="py-1">

                    {{-- Link Meu Perfil --}}
                    <a href="#" class="flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-zinc-600 hover:bg-zinc-50 hover:text-cyan-600 transition-colors">
                        <i class="fa-regular fa-user w-4 text-center"></i>
                        Meu Perfil
                    </a>

                    {{-- Divisor interno --}}
                    <div class="h-px w-full bg-zinc-100 my-1"></div>

                    {{-- Botão Sair (Usa formulário para segurança POST) --}}
                    <form action="{{ route('logout') }}" method="POST" class="block">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-red-600 hover:bg-red-50 transition-colors cursor-pointer text-left">
                            <i class="fa-solid fa-arrow-right-from-bracket w-4 text-center"></i>
                            Sair
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</header>
