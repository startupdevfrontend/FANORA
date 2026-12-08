<x-layouts.app
    title="Privacidade"
    description="Política de Privacidade da FANORA: como coletamos, tratamos e protegemos seus dados pessoais."
>
    <div class="mx-auto w-full max-w-prose">
        <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br from-brand-magenta/15 via-transparent to-brand-purple/15 p-8 backdrop-blur-sm">
            <div class="hero-glow pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="relative">
                <x-page-title>Política de Privacidade</x-page-title>
                <p class="mt-3 text-sm text-brand-muted sm:text-base">Última atualização: 1 de janeiro de 2026.</p>
            </div>
        </div>

        <div class="card mt-6 p-6 sm:p-8">
            <h2 class="text-xl font-bold tracking-tight text-white sm:text-2xl">1. Controlador de dados</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                A FANORA é o controlador dos dados pessoais tratados por meio desta plataforma. Para qualquer
                questão relacionada ao tratamento dos seus dados, você pode entrar em contato conosco em
                <a href="{{ route('contact') }}" class="rounded-sm font-medium text-brand-magenta underline decoration-brand-magenta/40 underline-offset-2 outline-brand-magenta hover:text-white hover:decoration-white focus-visible:outline-2">contato</a>.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">2. Dados que coletamos</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">Coletamos apenas os dados necessários para o funcionamento do serviço:</p>
            <ul class="mt-4 list-disc space-y-2 pl-6 leading-relaxed text-brand-muted">
                <li>Dados de cadastro: nome, usuário, e-mail, data de nascimento e senha criptografada.</li>
                <li>Dados de perfil: biografia, avatar, conteúdo publicado e configurações.</li>
                <li>Dados de pagamento: gerenciados pelo gateway de pagamento; a FANORA não armazena números de cartão.</li>
                <li>Dados técnicos: endereço IP, navegador e uso básico da plataforma.</li>
            </ul>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">3. Finalidade e base legal</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Tratamos seus dados conforme a Lei Geral de Proteção de Dados (LGPD) com as seguintes bases
                legais: execução do contrato (criar a conta, gerenciar assinaturas), consentimento expresso
                (tratamento de dados opcionais) e obrigação legal (verificação de maioridade e prevenção
                de fraude).
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">4. Consentimento</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                A FANORA mantém um registro de consentimentos: quando foi concedido, sua finalidade e sua versão.
                Você pode retirar seu consentimento a qualquer momento, exceto quando o tratamento for necessário
                para obrigações legais ou contratuais.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">5. Dados sensíveis e documentos de verificação</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Os documentos enviados para a verificação de identidade (DNI, passaporte ou similar) são tratados como
                dados sensíveis. São armazenados com acesso restrito durante o tempo estritamente necessário
                para a verificação e depois excluídos, aplicando o princípio da retenção mínima.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">6. Cookies</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Utilizamos cookies essenciais para o funcionamento da sessão e, no futuro, cookies de
                preferências. Consulte nossa
                <a href="{{ route('cookies') }}" class="rounded-sm font-medium text-brand-magenta underline decoration-brand-magenta/40 underline-offset-2 outline-brand-magenta hover:text-white hover:decoration-white focus-visible:outline-2">política de cookies</a>
                para mais detalhes.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">7. Comunicação com terceiros</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Para processar pagamentos utilizamos um gateway de pagamento que atua como operador de tratamento. Só é
                compartilhada a informação necessária para concluir a transação; a FANORA nunca recebe nem armazena
                dados completos de cartões.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">8. Direitos do titular</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">Como titular dos dados, você tem direito a:</p>
            <ul class="mt-4 list-disc space-y-2 pl-6 leading-relaxed text-brand-muted">
                <li><strong class="font-semibold text-white">Acesso</strong>: solicitar uma cópia dos seus dados.</li>
                <li><strong class="font-semibold text-white">Retificação</strong>: corrigir dados inexatos.</li>
                <li><strong class="font-semibold text-white">Supressão</strong>: solicitar a exclusão dos seus dados.</li>
                <li><strong class="font-semibold text-white">Portabilidade</strong>: receber seus dados em formato legível.</li>
            </ul>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">9. Exclusão de conta</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Você pode solicitar a exclusão da sua conta nas configurações. Depois de excluída, seu perfil e seu
                conteúdo público deixarão de ser visíveis e seus dados pessoais serão apagados, salvo conservação
                obrigatória por lei.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">10. Segurança</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Aplicamos medidas técnicas e organizativas para proteger seus dados: criptografia de senhas,
                conexão segura (HTTPS), controle de acesso baseado em papéis e auditorias periódicas.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">11. Conservação de dados</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Conservamos os dados apenas durante o tempo necessário: dados da conta enquanto estiver ativa,
                dados de pagamento conforme a legislação fiscal e registros técnicos por um período limitado.
            </p>

            <h2 class="mt-10 text-xl font-bold tracking-tight text-white sm:text-2xl">12. Contato</h2>
            <p class="mt-4 leading-relaxed text-brand-muted">
                Para exercer seus direitos ou resolver qualquer questão de privacidade, utilize o
                <a href="{{ route('contact') }}" class="rounded-sm font-medium text-brand-magenta underline decoration-brand-magenta/40 underline-offset-2 outline-brand-magenta hover:text-white hover:decoration-white focus-visible:outline-2">formulário de contato</a>.
            </p>
        </div>
    </div>
</x-layouts.app>
