<x-layouts.app
    title="Recuperar senha"
    description="Informe seu e-mail e enviaremos um link para redefinir a senha da sua conta FANORA."
>
    <div class="relative mx-auto w-full max-w-md py-12">
        <div class="hero-glow pointer-events-none absolute inset-0" aria-hidden="true"></div>
        <div class="card glass-card relative p-8 shadow-2xl shadow-brand-magenta/5">
            <img src="{{ asset('img/logo-text-dark.png') }}" alt="FANORA" class="mx-auto h-20 w-auto mb-2 drop-shadow-lg">
            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-magenta/20 to-brand-purple/20 ring-1 ring-brand-magenta/30" aria-hidden="true">
                <svg class="h-8 w-8 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </div>
            <x-page-title>Recuperar senha</x-page-title>
            <p class="mt-2 text-sm text-brand-muted">
                Informe o e-mail associado à sua conta e enviaremos um link para redefinição. Você poderá
                definir uma nova senha em poucos minutos.
            </p>

            @if (session('status'))
                <div class="mt-4">
                    <x-alert type="success">{{ session('status') }}</x-alert>
                </div>
            @endif

            <form method="post" action="{{ route('password.email') }}" class="mt-6 space-y-5">
                @csrf

                <x-input name="email" label="E-mail" type="email" placeholder="seu@email.com" required />

                <x-button type="submit" block>Enviar link de redefinição</x-button>
            </form>

            <p class="mt-6 text-sm text-brand-muted">
                Lembra a senha? <a href="{{ route('login') }}" class="rounded-sm font-medium text-brand-magenta outline-brand-magenta outline-offset-2 hover:text-white focus-visible:outline-2">Entrar</a>
            </p>
        </div>
    </div>
</x-layouts.app>
