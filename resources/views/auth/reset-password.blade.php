<x-layouts.app
    title="Redefinir senha"
    description="Defina uma nova senha para sua conta FANORA."
>
    <div class="relative mx-auto w-full max-w-md py-12">
        <div class="hero-glow pointer-events-none absolute inset-0" aria-hidden="true"></div>
        <div class="card glass-card relative p-8 shadow-2xl shadow-brand-magenta/5">
            <img src="{{ asset('img/logo-text-dark.png') }}" alt="FANORA" class="mx-auto h-20 w-auto mb-2 drop-shadow-lg">
            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-magenta/20 to-brand-purple/20 ring-1 ring-brand-magenta/30" aria-hidden="true">
                <svg class="h-8 w-8 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            <x-page-title>Redefinir senha</x-page-title>
            <p class="mt-2 text-sm text-brand-muted">Escolha uma nova senha segura para sua conta.</p>

            <form method="post" action="{{ route('password.store') }}" class="mt-6 space-y-5">
                @csrf

                <input type="hidden" name="token" value="{{ $request->query('token') }}">
                <x-input name="email" label="E-mail" type="email" placeholder="seu@email.com" required />
                <x-input name="password" label="Nova senha" type="password" autocomplete="new-password" required />
                <x-input name="password_confirmation" label="Confirmar nova senha" type="password" autocomplete="new-password" required />

                <x-button type="submit" block>Redefinir senha</x-button>
            </form>
        </div>
    </div>
</x-layouts.app>
