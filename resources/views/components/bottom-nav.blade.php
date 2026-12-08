@props(['user' => null])
<nav class="fixed bottom-0 inset-x-0 z-40 border-t border-brand-border bg-brand-surface lg:hidden" aria-label="Navegação móvel">
    <div class="grid grid-cols-5 pb-1">
        <a href="{{ route('home') }}" class="bottom-nav-item focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-brand-magenta {{ request()->routeIs('home') ? 'text-white' : 'text-brand-muted' }}" aria-label="Início">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75"/>
            </svg>
            <span class="text-[10px]">Início</span>
        </a>

        <a href="{{ route('explore') }}" class="bottom-nav-item focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-brand-magenta {{ request()->routeIs('explore') ? 'text-white' : 'text-brand-muted' }}" aria-label="Explorar">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
            </svg>
            <span class="text-[10px]">Explorar</span>
        </a>

        @if ($user)
            <a href="{{ route('subscriptions.index') }}" class="bottom-nav-item focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-brand-magenta {{ request()->routeIs('subscriptions.*') ? 'text-white' : 'text-brand-muted' }}" aria-label="Assinaturas">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/>
                </svg>
                <span class="text-[10px]">Assinaturas</span>
            </a>

            <a href="{{ route('notifications.index') }}" class="relative bottom-nav-item focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-brand-magenta {{ request()->routeIs('notifications.*') ? 'text-white' : 'text-brand-muted' }}" aria-label="Notificações">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                </svg>
                <span class="text-[10px]">Notificações</span>
                @if (($user->unreadNotificationsCount ?? 0) > 0)
                    <span class="absolute -top-0.5 right-1/2 grid h-4 min-w-4 place-items-center rounded-full bg-brand-magenta text-[9px] font-bold">{{ $user->unreadNotificationsCount }}</span>
                @endif
            </a>

            <a href="{{ $user->isCreator() ? route('creator.dashboard') : route('profile.index') }}" class="bottom-nav-item text-brand-muted focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-brand-magenta" aria-label="Perfil">
                <x-avatar :path="$user->profile?->avatar_path" :name="$user->name" size="xs" />
                <span class="text-[10px]">Perfil</span>
            </a>
        @else
            <a href="{{ route('login') }}" class="bottom-nav-item text-brand-muted focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-brand-magenta" aria-label="Entrar">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                </svg>
                <span class="text-[10px]">Entrar</span>
            </a>
            <a href="{{ route('register') }}" class="bottom-nav-item text-white focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-brand-magenta" aria-label="Cadastro">
                <span class="grid h-6 w-6 place-items-center rounded-full bg-brand-magenta text-sm font-bold" aria-hidden="true">+</span>
                <span class="text-[10px]">Cadastro</span>
            </a>
        @endif
    </div>
</nav>
