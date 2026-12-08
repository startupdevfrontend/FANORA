<x-layouts.app
    title="Criar conta"
    description="Crie sua conta FANORA e descubra conteúdo exclusivo de criadores. Plataforma para maiores de 18 anos."
>
    <div class="relative mx-auto w-full max-w-md py-12">
        <div class="hero-glow pointer-events-none absolute inset-0" aria-hidden="true"></div>
        <div class="card glass-card relative p-8 shadow-2xl shadow-brand-magenta/5">
            <div class="flex items-center justify-center font-black tracking-tighter text-4xl text-white mb-2" aria-hidden="true">
                FAN<span class="text-brand-magenta">ORA</span>
            </div>
            <x-page-title>Criar conta</x-page-title>
            <p class="mt-2 text-sm text-brand-muted">Leva menos de um minuto. Somente maiores de 18 anos.</p>

            <form method="post" action="{{ route('register') }}" class="mt-6 space-y-5">
                @csrf

                <x-input name="name" label="Nome" placeholder="Seu nome completo ou nome artístico" hint="Como você será chamado(a) na plataforma." required />
                <x-input name="username" label="Usuário" placeholder="seunome" hint="Deve ser único, minúsculo e sem espaços." required />
                <x-input name="email" label="E-mail" type="email" placeholder="seu@email.com" hint="Usado para login e notificações de vendas." required />
                <x-input name="birth_date" label="Data de nascimento" type="date" hint="Você deve ter pelo menos 18 anos completos." required />
                <x-input name="password" label="Senha" type="password" autocomplete="new-password" hint="No mínimo 8 caracteres." required />
                <x-input name="password_confirmation" label="Confirmar senha" type="password" autocomplete="new-password" required />

                <div class="relative overflow-hidden rounded-xl border-2 border-amber-500/70 bg-gradient-to-r from-amber-500/15 via-orange-500/10 to-amber-500/15 p-4 backdrop-blur-sm">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-amber-500/20 text-2xl ring-1 ring-amber-500/40" aria-hidden="true">
                            🔞
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-amber-300">Conteúdo para maiores de 18 anos</p>
                            <p class="mt-1 text-xs leading-relaxed text-amber-200/90">Somente maiores de 18 anos. Ao criar uma conta você confirma sua maioridade legal.</p>
                        </div>
                    </div>
                    <div class="pointer-events-none absolute -right-10 -top-10 h-28 w-28 rounded-full bg-amber-500/10 blur-2xl" aria-hidden="true"></div>
                </div>

                <div class="flex items-start gap-2.5">
                    <input id="terms" type="checkbox" name="terms" value="1" class="mt-1 h-4 w-4 accent-brand-magenta outline-brand-magenta outline-offset-2 focus-visible:outline-2" @if ($errors->has('terms')) aria-invalid="true" aria-describedby="error_field_terms" @endif>
                    <label for="terms" class="text-sm text-brand-muted">
                        Aceito os <a href="{{ route('terms') }}" target="_blank" class="rounded-sm font-medium text-brand-magenta underline outline-brand-magenta outline-offset-2 hover:text-white focus-visible:outline-2">Termos de Uso</a>
                    </label>
                </div>
                @if ($errors->has('terms'))
                    <p id="error_field_terms" role="alert" class="mt-1 text-xs text-red-400">{{ $errors->first('terms') }}</p>
                @endif

                <div class="flex items-start gap-2.5">
                    <input id="privacy" type="checkbox" name="privacy" value="1" class="mt-1 h-4 w-4 accent-brand-magenta outline-brand-magenta outline-offset-2 focus-visible:outline-2" @if ($errors->has('privacy')) aria-invalid="true" aria-describedby="error_field_privacy" @endif>
                    <label for="privacy" class="text-sm text-brand-muted">
                        Aceito a <a href="{{ route('privacy') }}" target="_blank" class="rounded-sm font-medium text-brand-magenta underline outline-brand-magenta outline-offset-2 hover:text-white focus-visible:outline-2">Política de Privacidade</a>
                    </label>
                </div>
                @if ($errors->has('privacy'))
                    <p id="error_field_privacy" role="alert" class="mt-1 text-xs text-red-400">{{ $errors->first('privacy') }}</p>
                @endif

                <x-button type="submit" block>Criar conta</x-button>
            </form>

            <p class="mt-6 text-sm text-brand-muted">
                Já tem conta? <a href="{{ route('login') }}" class="rounded-sm font-medium text-brand-magenta outline-brand-magenta outline-offset-2 hover:text-white focus-visible:outline-2">Entrar</a>
            </p>
        </div>
    </div>
</x-layouts.app>
