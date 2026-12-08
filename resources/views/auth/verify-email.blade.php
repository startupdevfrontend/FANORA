<x-layouts.app
    title="Verifique seu e-mail"
    description="Confirme seu e-mail para ativar sua conta FANORA e desbloquear todo o conteúdo."
>
    <div class="relative mx-auto w-full max-w-md py-12">
        <div class="hero-glow pointer-events-none absolute inset-0" aria-hidden="true"></div>
        <div class="card glass-card relative p-8 text-center shadow-2xl shadow-brand-magenta/5">
            <img src="{{ asset('img/logo-text-dark.png') }}" alt="FANORA" class="mx-auto h-20 w-auto mb-2 drop-shadow-lg">
            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-magenta/20 to-brand-purple/20 ring-1 ring-brand-magenta/30" aria-hidden="true">
                <svg class="h-8 w-8 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <x-page-title>Verifique seu e-mail</x-page-title>
            <p class="mt-3 text-sm text-brand-muted">
                Enviamos um link de confirmação para <span class="font-medium text-white">{{ auth()->user()->email }}</span>.
                Clique no link que recebeu para ativar sua conta. Se não chegou, verifique a caixa de spam.
            </p>

            @if (session('status'))
                <div class="mt-4">
                    <x-alert type="success">{{ session('status') }}</x-alert>
                </div>
            @endif

            <form method="post" action="{{ route('verification.send') }}" class="mt-6">
                @csrf

                <x-button type="submit" block>Reenviar e-mail de confirmação</x-button>
            </form>
        </div>
    </div>
</x-layouts.app>
