<x-layouts.app
    title="Cookies"
    description="Política de Cookies da FANORA: quais cookies utilizamos, para quê e como gerenciá-los."
>
    <div class="mx-auto w-full max-w-prose">
        <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br from-brand-magenta/15 via-transparent to-brand-purple/15 p-8 backdrop-blur-sm">
            <div class="hero-glow pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="relative">
                <x-page-title>Política de Cookies</x-page-title>
                <p class="mt-3 text-sm text-brand-muted sm:text-base">Última atualização: 1 de janeiro de 2026.</p>
            </div>
        </div>

        <div class="card mt-6 p-6 sm:p-8">
            <h2 class="text-xl font-bold tracking-tight text-white sm:text-2xl">1. O que são os cookies</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Os cookies são pequenos arquivos de texto armazenados no seu navegador quando você visita um
                site. Utilizamos cookies para que a plataforma funcione corretamente e para lembrar suas
                preferências.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">2. Tipos de cookies que utilizamos</h2>
            <ul class="mt-4 list-disc space-y-3 pl-6 leading-relaxed text-brand-muted">
                <li>
                    <strong class="font-semibold text-white">Essenciais de sessão</strong>: mantêm sua sessão
                    iniciada e protegem o acesso à sua conta. Sem eles, a plataforma não pode funcionar.
                </li>
                <li>
                    <strong class="font-semibold text-white">Preferências</strong>: lembram suas configurações
                    (tema, idioma, visualizações) para melhorar a experiência.
                </li>
                <li>
                    <strong class="font-semibold text-white">Analíticos</strong>: no futuro podemos utilizá-los
                    de forma agregada e anônima para melhorar a plataforma, sempre sem rastreamento indevido dos
                    usuários.
                </li>
            </ul>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">3. Como gerenciar os cookies</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Você pode aceitar, bloquear ou excluir os cookies nas configurações do seu navegador. Leve em
                conta que bloquear os cookies essenciais impede o login e o acesso ao conteúdo exclusivo.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">4. Consentimento</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Utilizamos apenas cookies essenciais para operar o serviço. Quando introduzirmos cookies de
                preferência ou analíticos, solicitaremos seu consentimento expresso antes de ativá-los, conforme a
                normativa aplicável.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">5. Privacidade</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Para saber como tratamos o restante dos seus dados pessoais, consulte nossa
                <a href="{{ route('privacy') }}" class="rounded-sm font-medium text-brand-magenta underline decoration-brand-magenta/40 underline-offset-2 outline-brand-magenta hover:text-white hover:decoration-white focus-visible:outline-2">Política de Privacidade</a>.
            </p>
        </div>
    </div>
</x-layouts.app>
