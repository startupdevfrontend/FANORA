@props(['user' => null])
<header class="glass sticky top-0 z-40 border-b border-brand-magenta/20 shadow-lg shadow-black/10">
    <div class="flex w-full items-center gap-4 px-4 py-3 sm:px-6 lg:px-8 xl:px-10 2xl:px-12">
        <a href="{{ route('home') }}" class="flex items-center gap-2 rounded-xl focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-magenta" aria-label="FANORA — Início">
            <div class="flex items-center justify-center font-black tracking-tighter text-xl text-white">
                FAN<span class="text-brand-magenta">ORA</span>
            </div>
        </a>

        <div class="hidden items-center gap-6 text-sm font-medium text-brand-muted md:flex">
            <a href="{{ route('home') }}" class="rounded-lg px-1 py-0.5 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-magenta">Início</a>
            <a href="{{ route('explore') }}" class="rounded-lg px-1 py-0.5 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-magenta">Explorar</a>
            @if ($user)
                <a href="{{ route('feed') }}" class="rounded-lg px-1 py-0.5 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-magenta">Feed</a>
            @endif
        </div>

        <div class="ml-auto flex items-center gap-2">
            @if ($user)
                <a href="{{ route('notifications.index') }}" class="relative grid h-10 w-10 place-items-center rounded-full hover:bg-brand-card focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-magenta" aria-label="Notificações">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                    </svg>
                    @if (($user->unreadNotificationsCount ?? 0) > 0)
                        <span class="absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-brand-magenta px-1 text-[10px] font-bold">{{ $user->unreadNotificationsCount }}</span>
                    @endif
                </a>

                @if ($user->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline btn-sm">Admin</a>
                @endif

                <x-dropdown align="right">
                    <x-slot:trigger>
                        <x-avatar :path="$user->profile?->avatar_path" :name="$user->name" size="md" />
                    </x-slot:trigger>

                    <div class="px-3 py-1.5 text-xs text-brand-muted">{{ $user->username }}</div>
                    <a href="{{ route('profile.index') }}" class="dropdown-item">Meu perfil</a>

                    @if ($user->isCreator())
                        <a href="{{ route('creator.dashboard') }}" class="dropdown-item">Dashboard creator</a>
                    @endif

                    <a href="{{ route('settings.index') }}" class="dropdown-item">Configurações</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item text-danger w-full text-left">Sair</button>
                    </form>
                </x-dropdown>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Entrar</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Cadastrar-se</a>
            @endif
        </div>
    </div>
</header>
<x-bottom-nav :user="$user" />