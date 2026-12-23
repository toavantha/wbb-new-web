<nav aria-label="{{ __('site.nav.about') }}" class="mt-6 flex flex-wrap gap-2.5">
    @foreach([
        ['route' => 'about.vision', 'label' => __('site.nav.vision'), 'icon' => 'compass'],
        ['route' => 'about.history', 'label' => __('site.nav.history'), 'icon' => 'landmark'],
        ['route' => 'about.team', 'label' => __('site.nav.team'), 'icon' => 'users'],
    ] as $aboutLink)
        <a href="{{ route($aboutLink['route']) }}"
            class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-bold shadow-sm transition {{ request()->routeIs($aboutLink['route']) ? 'bg-amber-400 text-wbb-950 shadow-amber-500/25' : 'border border-white/20 bg-white/10 text-white backdrop-blur-xs hover:border-amber-300/50 hover:bg-white/20' }}">
            <i data-lucide="{{ $aboutLink['icon'] }}" class="h-4 w-4" aria-hidden="true"></i>
            <span>{{ $aboutLink['label'] }}</span>
        </a>
    @endforeach
</nav>
