<x-layouts.app
    title="Contato"
    description="Fale conosco: dúvidas, denúncias, suporte e pedidos de privacidade."
>
    <div class="mx-auto w-full max-w-prose">
        <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br from-brand-magenta/15 via-transparent to-brand-purple/15 p-8 backdrop-blur-sm">
            <div class="hero-glow pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="relative">
                <x-page-title>Contato</x-page-title>
                <p class="mt-3 text-sm text-brand-muted sm:text-base">
                    Tem dúvidas, sugestões ou precisa reportar um problema? Envie uma mensagem e responderemos
                    o mais breve possível.
                </p>
            </div>
        </div>

        <div class="card mt-6 p-6 sm:p-8">
            @if (session('status'))
                <div class="mb-6">
                    <x-alert type="success">{{ session('status') }}</x-alert>
                </div>
            @endif

            <form method="post" action="{{ route('contact.submit') }}" class="space-y-5">
                @csrf

                <x-input name="name" label="Nome" placeholder="Seu nome" required />
                <x-input name="email" label="E-mail" type="email" placeholder="seu@email.com" required />
                <x-input name="subject" label="Assunto" placeholder="Sobre o que você escreve?" required />
                <x-textarea name="message" label="Mensagem" rows="6" placeholder="Escreva sua mensagem…" :maxlength="3000" required />

                <x-button type="submit" block>Enviar mensagem</x-button>
            </form>
        </div>
    </div>
</x-layouts.app>
