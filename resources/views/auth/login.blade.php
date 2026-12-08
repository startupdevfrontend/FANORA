<x-layouts.app
    title="Entrar"
    description="Acesse sua conta FANORA para ver conteúdo exclusivo de seus criadores favoritos."
>
    <div class="relative mx-auto w-full max-w-md py-12">
        <div class="hero-glow pointer-events-none absolute inset-0" aria-hidden="true"></div>
        <div class="card glass-card relative p-8 shadow-2xl shadow-brand-magenta/5">
            <div class="flex items-center justify-center font-black tracking-tighter text-4xl text-white mb-2" aria-hidden="true">
                FAN<span class="text-brand-magenta">ORA</span>
            </div>
            <x-page-title>Entrar</x-page-title>
            <p class="mt-2 text-sm text-brand-muted">Acesse sua conta para não perder nenhum conteúdo exclusivo.</p>

            <form method="post" action="{{ route('login') }}" class="mt-6 space-y-5">
                @csrf

                <x-input name="email" label="E-mail" type="email" placeholder="seu@email.com" required />
                <x-input name="password" label="Senha" type="password" autocomplete="current-password" placeholder="••••••••" required />

                <div class="flex items-center gap-2.5">
                    <input id="remember" type="checkbox" name="remember" value="1" class="h-4 w-4 accent-brand-magenta outline-brand-magenta outline-offset-2 focus-visible:outline-2">
                    <label for="remember" class="text-sm text-brand-muted">Lembrar de mim</label>
                </div>

                <x-button type="submit" block>Entrar</x-button>
            </form>

            <div class="mt-6 flex flex-col gap-2 text-sm sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('password.request') }}" class="rounded-sm font-medium text-brand-muted outline-brand-magenta outline-offset-2 hover:text-white focus-visible:outline-2">Esqueceu sua senha?</a>
                <a href="{{ route('register') }}" class="rounded-sm font-medium text-brand-magenta outline-brand-magenta outline-offset-2 hover:text-white focus-visible:outline-2">Criar conta →</a>
            </div>
        </div>
    </div>
</x-layouts.app>
