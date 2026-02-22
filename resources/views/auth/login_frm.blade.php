<x-layouts.guest-layout subtitle="Login">

    <main class="min-h-screen flex flex-col pt-20 md:pt-18 items-center px-1 bg-[var(--color-bg-main)]">

        {{-- logo and app name --}}
            <div class="flex justify-center items-center mb-8">
                <img src="{{ asset('assets/images/favicon.ico') }}" class="w-10 h-10 me-2" alt="Logo">
                <h3 class="text-3xl uppercase">{{ config('app.name') }}</h3>
            </div>

        {{-- div card form --}}
        <div class="main-card w-full max-w-[600px] p-10">

            {{-- title form --}}
            <header class="mb-8 text-left">
                <h1 class="title-1 text-2xl">Bem-vindo</h1>
                <p class="title-4">Acesse sua conta para continuar</p>
            </header>

            {{-- form and route --}}
            <form action="{{ route('login.submit') }}" method="POST" class="space-y-5">
                @csrf

                {{-- username --}}
                <div>
                    <label for="username" class="label">Usuário ou E-mail</label>
                    <input type="text" name="username" id="username" class="input" placeholder="nome@email.com" value="{{ old('username') }}" required autofocus>
                </div>

                {{-- password and forgote password--}}
                <div>
                    <div class="flex justify-between items-center mb-1.5">
                        <label for="password" class="label">Senha</label>
                        <a href="#" class="link1">Esqueceu?</a>
                    </div>
                    <input type="password" name="password" id="password" class="input" placeholder="••••••••" required>
                </div>

                {{-- mantain connected --}}
                <div class="flex items-center pt-2">
                    <input id="remember" name="remember" type="checkbox" class="w-4 h-4 rounded border-zinc-300 text-zinc-900 focus:ring-0">
                    <label for="remember" class="ml-2 text-sm text-zinc-500">Manter conectado</label>
                </div>

                {{-- button sig in --}}
                <div class="pt-4">
                    <button type="submit" class="btn btn-primary w-full py-3.5 text-sm uppercase tracking-widest">
                        Entrar
                    </button>
                </div>
            </form>

            {{-- don´t have --}}
            <footer class="mt-8 pt-8 border-t border-zinc-100 text-center">
                <p class="text-sm text-zinc-500">
                    Não tem conta?
                    <a href="#" class="link2">Criar agora</a>
                </p>
            </footer>
        </div>

    </main>

</x-layouts.guest-layout>
