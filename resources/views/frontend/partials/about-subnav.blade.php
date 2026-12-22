<nav aria-label="{{ __('site.nav.about') }}" class="mt-6 flex flex-wrap gap-2">
    @foreach([
        ['route' => 'about.vision', 'label' => __('site.nav.vision')],
        ['route' => 'about.history', 'label' => __('site.nav.history')],
        ['route' => 'about.team', 'label' => __('site.nav.team')],
    ] as $aboutLink)
        <a href="{{ route($aboutLink['route']) }}"
            class="rounded-full px-4 py-2 text-sm font-bold transition {{ request()->routeIs($aboutLink['route']) ? 'bg-amber-400 text-slate-950' : 'bg-white/10 text-white hover:bg-white/20' }}">
            {{ $aboutLink['label'] }}
        </a>
    @endforeach
</nav>
