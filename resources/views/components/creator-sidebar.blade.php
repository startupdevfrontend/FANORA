@props(['active' => null])
<aside class="hidden w-60 shrink-0 lg:sticky lg:top-14 lg:block lg:self-start xl:block">
    <nav class="space-y-1">
        <p class="px-3 pt-2 text-xs font-semibold uppercase tracking-wide text-brand-muted">Creator</p>

        <a href="{{ route('creator.dashboard') }}" class="sidebar-item {{ $active === 'dashboard' ? 'sidebar-item-active' : '' }}">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 015.25 3.75h2.25A2.25 2.25 0 019.75 6v2.25a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013.75 8.25V6zm9 0A2.25 2.25 0 0114.25 3.75h2.25A2.25 2.25 0 0118.75 6v2.25a2.25 2.25 0 01-2.25 2.25h-2.25A2.25 2.25 0 0112.75 8.25V6zM3.75 15.75A2.25 2.25 0 015.25 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013.75 18v-2.25zm9 0a2.25 2.25 0 012.25-2.25h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H14.25A2.25 2.25 0 0112.75 18v-2.25z"/></svg>
            Visão geral
        </a>
        <a href="{{ route('creator.profile.edit') }}" class="sidebar-item {{ $active === 'profile' ? 'sidebar-item-active' : '' }}">Perfil público</a>
        <a href="{{ route('creator.posts.index') }}" class="sidebar-item {{ $active === 'posts' ? 'sidebar-item-active' : '' }}">Publicações</a>
        <a href="{{ route('creator.posts.create') }}" class="sidebar-item">+ Nova publicação</a>
        <a href="{{ route('creator.subscribers') }}" class="sidebar-item {{ $active === 'subscribers' ? 'sidebar-item-active' : '' }}">Assinantes</a>
        <a href="{{ route('creator.earnings') }}" class="sidebar-item {{ $active === 'earnings' ? 'sidebar-item-active' : '' }}">Ganhos</a>
        <a href="{{ route('creator.verification') }}" class="sidebar-item {{ $active === 'verification' ? 'sidebar-item-active' : '' }}">Verificação</a>

        <p class="px-3 pt-3 text-xs font-semibold uppercase tracking-wide text-brand-muted">Conta</p>
        <a href="{{ route('settings.index') }}" class="sidebar-item">Configurações</a>
        <a href="{{ route('feed') }}" class="sidebar-item">Feed público</a>
    </nav>
</aside>

<nav class="lg:hidden">
    <select class="sidebar-mobile-select" onchange="location.href=this.value" aria-label="Navegação do criador">
        <option value="{{ route('creator.dashboard') }}" {{ $active === 'dashboard' ? 'selected' : '' }}>Visão geral</option>
        <option value="{{ route('creator.profile.edit') }}" {{ $active === 'profile' ? 'selected' : '' }}>Perfil público</option>
        <option value="{{ route('creator.posts.index') }}" {{ $active === 'posts' ? 'selected' : '' }}>Publicações</option>
        <option value="{{ route('creator.subscribers') }}" {{ $active === 'subscribers' ? 'selected' : '' }}>Assinantes</option>
        <option value="{{ route('creator.earnings') }}" {{ $active === 'earnings' ? 'selected' : '' }}>Ganhos</option>
        <option value="{{ route('creator.verification') }}" {{ $active === 'verification' ? 'selected' : '' }}>Verificação</option>
    </select>
</nav>