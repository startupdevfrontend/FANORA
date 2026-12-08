<x-layouts.app
    title="Termos de Uso"
    description="Termos e condições que regulam o uso da plataforma FANORA para criadores e assinantes."
>
    <div class="mx-auto w-full max-w-prose">
        <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br from-brand-magenta/15 via-transparent to-brand-purple/15 p-8 backdrop-blur-sm">
            <div class="hero-glow pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="relative">
                <x-page-title>Termos de Uso</x-page-title>
                <p class="mt-3 text-sm text-brand-muted sm:text-base">Última atualização: 1 de janeiro de 2026. Leia atentamente antes de criar uma conta.</p>
            </div>
        </div>

        <div class="card mt-6 p-6 sm:p-8">
            <h2 class="text-xl font-bold tracking-tight text-white sm:text-2xl">1. Aceitação</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Ao criar uma conta ou utilizar qualquer recurso da FANORA, você aceita estes Termos de Uso e nossa
                Política de Privacidade. Se não estiver de acordo, não utilize a plataforma.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">2. Elegibilidade</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                A FANORA é uma plataforma para maiores de 18 anos. Somente pessoas maiores de idade podem criar
                uma conta, publicar conteúdo ou assinar criadores. Ao se cadastrar, você confirma sua maioridade legal.
                A plataforma pode verificar sua idade a qualquer momento.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">3. Contas e segurança</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Você é responsável por manter a segurança da sua conta e credenciais. Não compartilhe sua senha
                e notifique imediatamente qualquer acesso não autorizado. A conta é pessoal e intransferível.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">4. Conteúdo do criador</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                O criador é o único responsável pelo conteúdo que publica. A FANORA poderá remover conteúdo que
                viole estes termos. É estritamente proibido publicar material que envolva menores,
                exploração sexual, violência sexual ou qualquer conteúdo ilegal. Da mesma forma, o criador não pode
                publicar conteúdo de terceiros sem autorização.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">5. Assinaturas e cobranças</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                As assinaturas são cobradas de forma recorrente pelo método de pagamento cadastrado. Ao assinar,
                você autoriza as cobranças periódicas até cancelar a assinatura. O preço é exibido com clareza
                antes de confirmar a assinatura.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">6. Comissão FANORA</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                A FANORA retém uma comissão sobre as cobranças realizadas na plataforma. A comissão vigente é
                configurável e sempre será comunicada com transparência antes de cada cobrança, tanto para criadores
                como para assinantes.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">7. Conduta do usuário</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">Espera-se respeito dentro da comunidade. É proibido:</p>
            <ul class="mt-4 list-disc space-y-2 pl-6 leading-relaxed text-brand-muted">
                <li>Assédio, ameaças ou discurso de ódio contra outros usuários ou criadores.</li>
                <li>Doxxing ou publicação de dados privados sem consentimento.</li>
                <li>Spam, bots ou manipulação de métricas.</li>
                <li>Compartilhar conteúdo exclusivo pago fora da plataforma.</li>
            </ul>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">8. Verificação de criadores</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Os criadores podem solicitar verificação de identidade e maioridade para acessar funções
                avançadas. A verificação requer a apresentação de documentos oficiais e a aprovação manual
                por parte da plataforma. A verificação é gratuita.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">9. Moderação e denúncias</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Todo o conteúdo publicado é moderado, de forma ativa e mediante denúncias dos usuários.
                Se vir algo que viole estes termos, denuncie usando nosso formulário de
                <a href="{{ route('contact') }}" class="rounded-sm font-medium text-brand-magenta underline decoration-brand-magenta/40 underline-offset-2 outline-brand-magenta hover:text-white hover:decoration-white focus-visible:outline-2">contato</a>.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">10. Propriedade intelectual</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Os criadores mantêm os direitos do seu próprio conteúdo. Não é permitido baixar, reproduzir,
                distribuir ou reutilizar conteúdo exclusivo sem autorização expressa do criador.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">11. Cancelamento e reembolsos</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Você pode cancelar sua assinatura a qualquer momento nas configurações da conta, sem penalidades.
                Os reembolsos são processados conforme a legislação aplicável e as condições do método de pagamento.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">12. Privacidade</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Para saber como tratamos seus dados pessoais, finalidades e seus direitos, consulte nossa
                <a href="{{ route('privacy') }}" class="rounded-sm font-medium text-brand-magenta underline decoration-brand-magenta/40 underline-offset-2 outline-brand-magenta hover:text-white hover:decoration-white focus-visible:outline-2">Política de Privacidade</a>.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">13. Responsabilidade da plataforma</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                A FANORA atua como intermediária entre criadores e assinantes. A plataforma não é responsável pelo
                conteúdo publicado por terceiros, dentro dos limites estabelecidos pela legislação aplicável,
                mas atuará com diligência para remover conteúdo ilícito.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">14. Modificação dos termos</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Podemos modificar estes termos para melhorar o serviço ou nos adaptarmos a mudanças legais. As mudanças
                serão notificadas com antecedência e entrarão em vigor na data indicada.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">15. Jurisdição e contato</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Estes termos são regidos pela legislação aplicável à plataforma. Para qualquer consulta ou
                controvérsia, entre em contato conosco pela página de
                <a href="{{ route('contact') }}" class="rounded-sm font-medium text-brand-magenta underline decoration-brand-magenta/40 underline-offset-2 outline-brand-magenta hover:text-white hover:decoration-white focus-visible:outline-2">contato</a>.
            </p>
        </div>
    </div>
</x-layouts.app>
