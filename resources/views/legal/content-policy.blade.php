<x-layouts.app
    title="Política de Conteúdo"
    description="Regras que determinam qual conteúdo é permitido e o que é estritamente proibido na FANORA."
>
    <div class="mx-auto w-full max-w-prose">
        <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br from-brand-magenta/15 via-transparent to-brand-purple/15 p-8 backdrop-blur-sm">
            <div class="hero-glow pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="relative">
                <x-page-title>Política de Conteúdo</x-page-title>
                <p class="mt-3 text-sm text-brand-muted sm:text-base">A FANORA prioriza a segurança, o consentimento e a legalidade.</p>
            </div>
        </div>

        <div class="card mt-6 p-6 sm:p-8">
            <x-alert type="error">
                <strong class="font-semibold">Estritamente proibido:</strong>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>Conteúdo que envolva menores de idade.</li>
                    <li>Exploração sexual ou conteúdo sem consentimento.</li>
                    <li>Violência sexual ou sua promoção.</li>
                    <li>Qualquer conteúdo ilegal.</li>
                </ul>
            </x-alert>

            <h2 class="mt-8 text-xl font-bold tracking-tight text-white sm:text-2xl">1. Nosso compromisso</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                A FANORA se compromete a manter uma plataforma segura para maiores de 18 anos. Trabalhamos com
                moderação ativa e ferramentas de denúncia para retirar rapidamente o conteúdo que viole
                esta política.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">2. Conteúdo aceitável</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">É permitido publicar conteúdo original, consensuado e legal, incluindo:</p>
            <ul class="mt-4 list-disc space-y-2 pl-6 leading-relaxed text-brand-muted">
                <li>Fotografias, vídeos e textos exclusivos criados pelo próprio criador.</li>
                <li>Conteúdo para adultos consensuado entre adultos.</li>
                <li>Conversas, transmissões ao vivo e material exclusivo para assinantes.</li>
            </ul>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">3. Conteúdo estritamente proibido</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Qualquer conteúdo que envolva menores, exploração, violência sexual ou seja ilegal está
                estritamente proibido, com ou sem consentimento. Isso inclui:
            </p>
            <ul class="mt-4 list-disc space-y-2 pl-6 leading-relaxed text-brand-muted">
                <li>Material de abuso ou exploração sexual de menores.</li>
                <li>Conteúdo que promova violência sexual ou agressão.</li>
                <li>Conteúdo obtido sem consentimento ou que viole a intimidade de terceiros.</li>
                <li>Tráfico, drogas ou qualquer atividade ilegal.</li>
            </ul>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">4. Moderação</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Todo o conteúdo pode ser revisado pela nossa equipe de moderação, de forma preventiva ou
                posterior. Se for detectada uma infração, o conteúdo será retirado e a conta ficará sujeita a
                sanções.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">5. Denúncias</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Se encontrar conteúdo que viole esta política, denuncie pelo
                <a href="{{ route('contact') }}" class="rounded-sm font-medium text-brand-magenta underline decoration-brand-magenta/40 underline-offset-2 outline-brand-magenta hover:text-white hover:decoration-white focus-visible:outline-2">formulário de contato</a>,
                indicando o motivo e o link do conteúdo. Todas as denúncias são revisadas com prioridade.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">6. Suspensão de conta</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Dependendo da gravidade e da reincidência das infrações, a conta pode ser suspensa
                temporariamente ou definitivamente, e as cobranças pendentes são tratadas conforme os termos.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">7. Apelações</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Se considerar que a remoção do seu conteúdo ou a sanção foi um erro, você pode apresentar uma apelação
                pelo formulário de
                <a href="{{ route('contact') }}" class="rounded-sm font-medium text-brand-magenta underline decoration-brand-magenta/40 underline-offset-2 outline-brand-magenta hover:text-white hover:decoration-white focus-visible:outline-2">contato</a>
                com uma explicação detalhada.
            </p>
        </div>
    </div>
</x-layouts.app>
