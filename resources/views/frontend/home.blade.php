@extends('layouts.frontend')

@section('title', __('site.titles.home'))

@section('content')
    <!-- Hero Section -->
    @if($heroSlides->isNotEmpty())
    <section class="hero-slideshow" data-hero-slideshow aria-roledescription="carousel" aria-label="{{ __('site.home.slideshow') }}">
        @foreach ($heroSlides as $index => $slide)
            <div class="hero-slideshow__slide {{ $index === 0 ? 'is-active' : '' }}" data-hero-slide data-kenburns="{{ $slide->kenBurnsMotion() }}" aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">
                <img src="{{ $slide->imageUrl() }}" alt="" class="hero-slideshow__image" />
            </div>
        @endforeach

        <div class="hero-slideshow__controls">
            <button type="button" data-hero-prev class="hero-slideshow__arrow hero-slideshow__arrow--prev" aria-label="{{ __('site.home.previous_slide') }}">
                <i data-lucide="chevron-left" class="h-5 w-5"></i>
            </button>
            <button type="button" data-hero-next class="hero-slideshow__arrow hero-slideshow__arrow--next" aria-label="{{ __('site.home.next_slide') }}">
                <i data-lucide="chevron-right" class="h-5 w-5"></i>
            </button>

            <div class="hero-slideshow__toolbar">
                <button type="button" data-hero-pause class="hero-slideshow__pause" aria-pressed="false"
                    data-pause-label="{{ __('site.home.pause_slideshow') }}"
                    data-resume-label="{{ __('site.home.resume_slideshow') }}"
                    aria-label="{{ __('site.home.pause_slideshow') }}">
                    <i data-lucide="pause" class="hero-slideshow__icon-pause h-3.5 w-3.5"></i>
                    <i data-lucide="play" class="hero-slideshow__icon-play h-3.5 w-3.5"></i>
                </button>
                <div class="hero-slideshow__dots">
                    @foreach ($heroSlides as $index => $slide)
                        <button type="button" data-hero-dot="{{ $index }}" class="hero-slideshow__dot {{ $index === 0 ? 'is-active' : '' }}"
                            aria-label="{{ __('site.home.slide_label', ['number' => $index + 1]) }}"
                            @if ($index === 0) aria-current="true" @endif></button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    @endif

    @if($importantInformation->isNotEmpty())
        <section id="important-information" aria-labelledby="important-information-heading"
            class="relative bg-gradient-to-r from-wbb-gradient-edge via-wbb-gradient-mid to-wbb-gradient-edge shadow-lg overflow-hidden">
            {{-- Decorative animated shimmer --}}
            <div class="important-information__shimmer absolute inset-0 pointer-events-none" aria-hidden="true"></div>

            <div class="relative flex items-stretch">
                <h2 id="important-information-heading" class="sr-only">
                    {{ __('site.home.important_information') }}
                </h2>

                {{-- Left badge panel. Hidden on small screens so the ticker can use the full width. --}}
                <div class="hidden shrink-0 items-center gap-3 bg-amber-500 px-4 py-3.5 sm:flex sm:w-auto sm:px-6">
                    <span class="important-information__pulse-dot relative flex h-3 w-3 shrink-0">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-600/70"></span>
                        <span class="relative inline-flex h-3 w-3 rounded-full bg-red-600"></span>
                    </span>
                    <div class="flex items-center gap-2">
                        <i data-lucide="megaphone" class="h-5 w-5 text-wbb-950" aria-hidden="true"></i>
                        <span class="whitespace-nowrap text-sm font-extrabold uppercase tracking-wider text-wbb-950" aria-hidden="true">
                            {{ __('site.home.important_information') }}
                        </span>
                    </div>
                    <button type="button" data-important-information-toggle
                        data-pause-label="{{ __('site.home.pause_ticker') }}"
                        data-resume-label="{{ __('site.home.resume_ticker') }}"
                        aria-label="{{ __('site.home.pause_ticker') }}" aria-pressed="false"
                        class="shrink-0 rounded-md border border-wbb-900/30 bg-wbb-950/20 px-2 py-1 text-[10px] font-bold text-wbb-950 transition hover:bg-wbb-950/30 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                        {{ __('site.home.pause_ticker') }}
                    </button>
                </div>

                {{-- Scrolling ticker area --}}
                <div class="important-information__viewport flex min-w-0 flex-1 items-center overflow-hidden">
                    <ul class="important-information__static-list sr-only">
                        @foreach($importantInformation as $notice)
                            <li lang="{{ app()->getLocale() }}">{{ $notice->localizedMessage() }}</li>
                        @endforeach
                    </ul>

                    <div class="important-information__track flex w-max" data-important-information-track aria-hidden="true">
                        @foreach([false, true] as $isDuplicate)
                            <div class="important-information__group flex shrink-0 items-center gap-10 px-8 py-4 text-sm font-bold text-white sm:text-base {{ $isDuplicate ? 'important-information__group--copy' : '' }}"
                                lang="{{ app()->getLocale() }}">
                                @foreach($importantInformation as $notice)
                                    <span class="inline-flex shrink-0 items-center gap-3">
                                        <span class="flex h-2 w-2 shrink-0 rounded-full bg-amber-400 shadow-[0_0_8px_rgba(239,181,9,0.6)]"></span>
                                        <span>{{ $notice->localizedMessage() }}</span>
                                    </span>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if($governmentAffiliations->isNotEmpty())
        <section class="relative overflow-hidden border-b border-wbb-800 bg-gradient-to-br from-wbb-gradient-edge via-wbb-gradient-mid to-wbb-gradient-edge py-16 text-white" aria-labelledby="government-affiliation-heading">
            <div class="pointer-events-none absolute -top-24 right-0 h-72 w-72 rounded-full bg-amber-400/20 blur-3xl" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto mb-10 max-w-3xl text-center">
                    <span class="text-xs font-bold tracking-widest text-amber-300 uppercase">{{ __('site.about.government') }}</span>
                    <h2 id="government-affiliation-heading" class="mt-2 text-3xl font-extrabold sm:text-4xl">{{ __('site.about.ministry') }}</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-200 sm:text-base">{{ __('site.home.affiliation_summary') }}</p>
                </div>
                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    @foreach($governmentAffiliations as $affiliation)
                        <article class="flex flex-col items-center rounded-3xl border border-white/10 bg-white/5 p-8 text-center shadow-xl backdrop-blur-sm">
                            @if($affiliation->imageUrl())
                                <img src="{{ $affiliation->imageUrl() }}" alt="{{ $affiliation->localizedName() }}" class="h-36 w-36 rounded-2xl border-2 border-amber-400 object-cover shadow-lg">
                            @else
                                <div class="flex h-36 w-36 items-center justify-center rounded-2xl border-2 border-amber-400 bg-wbb-800 text-4xl font-bold text-amber-300">
                                    {{ strtoupper(substr($affiliation->localizedName(), 0, 1)) }}
                                </div>
                            @endif
                            <h3 class="mt-5 text-xl font-bold text-white">{{ $affiliation->localizedName() }}</h3>
                            <p class="mt-2 text-sm font-semibold text-amber-300">{{ $affiliation->localizedTitle() }}</p>
                            <p class="mt-2 text-sm text-slate-300">{{ $affiliation->localizedMinistry() }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- National Key Figures -->
    <section class="bg-white border-b border-slate-200 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="text-2xl sm:text-3xl font-extrabold text-wbb-800">{{ $stats['screened_families'] }}</div>
                    <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mt-1">{{ __('site.home.families') }}</div>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="text-2xl sm:text-3xl font-extrabold text-emerald-600">{{ $stats['active_beneficiaries'] }}
                    </div>
                    <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mt-1">{{ __('site.home.households') }}</div>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="text-2xl sm:text-3xl font-extrabold text-wbb-800">{{ $stats['divisions'] }}</div>
                    <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mt-1">{{ __('site.home.divisions') }}</div>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="text-2xl sm:text-3xl font-extrabold text-amber-600">{{ $stats['state_banks'] }}</div>
                    <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mt-1">{{ __('site.home.bank_transfers') }}</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Overview of Welfare Schemes Section -->
    <section class="relative overflow-hidden border-b border-slate-200 bg-slate-50 py-16">
        <div class="bg-pattern pointer-events-none absolute inset-0 opacity-80" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-10 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <h3 class="text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ __('site.home.national_schemes') }}</h3>
                <a href="{{ route('schemes') }}"
                    class="flex items-center gap-1 text-xs font-bold text-wbb-700 hover:text-wbb-900">
                    <span>{{ __('site.home.view_scheme_details') }}</span>
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>

            <div class="mb-8 flex items-center gap-4 rounded-2xl border border-amber-200 bg-gradient-to-r from-amber-50 via-white to-amber-50 p-4 text-sm font-semibold text-amber-950 shadow-xs" role="note">
                <span class="flex h-12 w-16 shrink-0 items-center justify-center rounded-lg border border-amber-300 bg-gradient-to-br from-amber-100 to-white text-amber-800 shadow-inner">
                    <i data-lucide="id-card" class="h-6 w-6"></i>
                </span>
                <p class="min-w-0">{{ __('site.home.nic_mandatory_notice') }}</p>
            </div>

            @php
                $schemeThemes = [
                    'aswesuma' => ['header' => 'from-wbb-gradient-edge via-wbb-gradient-mid to-wbb-gradient-edge', 'body' => 'bg-slate-50', 'copy' => 'text-wbb-950', 'meta' => 'text-wbb-800', 'icon' => 'hand-heart'],
                    'elderly' => ['header' => 'from-amber-700 via-amber-400 to-amber-700', 'body' => 'bg-amber-50', 'copy' => 'text-amber-950', 'meta' => 'text-amber-900', 'icon' => 'elderly'],
                    'disability' => ['header' => 'from-teal-900 via-teal-800 to-cyan-900', 'body' => 'bg-teal-50', 'copy' => 'text-teal-950', 'meta' => 'text-teal-900', 'icon' => 'accessibility'],
                    'kidney' => ['header' => 'from-rose-950 via-rose-900 to-red-900', 'body' => 'bg-rose-50', 'copy' => 'text-rose-950', 'meta' => 'text-rose-900', 'icon' => 'heart-pulse'],
                    'emerald' => ['header' => 'from-emerald-950 via-emerald-900 to-green-900', 'body' => 'bg-emerald-50', 'copy' => 'text-emerald-950', 'meta' => 'text-emerald-900', 'icon' => 'landmark'],
                    'violet' => ['header' => 'from-violet-950 via-violet-900 to-purple-900', 'body' => 'bg-violet-50', 'copy' => 'text-violet-950', 'meta' => 'text-violet-900', 'icon' => 'sparkles'],
                    'cyan' => ['header' => 'from-sky-950 via-sky-900 to-blue-900', 'body' => 'bg-sky-50', 'copy' => 'text-sky-950', 'meta' => 'text-sky-900', 'icon' => 'wallet'],
                ];
            @endphp

            @php
                $featuredScheme = null;
                $otherHomeSchemes = [];

                foreach ($homeSchemes as $scheme) {
                    if ($featuredScheme === null && $scheme['tone'] === 'aswesuma') {
                        $featuredScheme = $scheme;

                        continue;
                    }

                    $otherHomeSchemes[] = $scheme;
                }
            @endphp

            @if($featuredScheme)
                @php
                    $featuredTheme = $schemeThemes['aswesuma'];
                @endphp
                <article class="relative mb-5 overflow-hidden rounded-3xl bg-gradient-to-br from-wbb-gradient-edge via-wbb-gradient-mid to-wbb-gradient-edge text-white shadow-lg ring-1 ring-wbb-900/15">
                    <i data-lucide="{{ $featuredTheme['icon'] }}" class="pointer-events-none absolute -right-10 -bottom-16 h-72 w-72 text-white/15" aria-hidden="true"></i>
                    <div class="relative grid lg:grid-cols-[20rem_minmax(0,1fr)]">
                        <div class="px-6 py-8 sm:px-8">
                            <div class="flex h-full flex-col">
                                <div class="flex items-start justify-between gap-3">
                                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/15 shadow-sm ring-1 ring-white/30">
                                        <i data-lucide="{{ $featuredTheme['icon'] }}" class="h-7 w-7" aria-hidden="true"></i>
                                    </span>
                                    @if($featuredScheme['badge'] !== '')
                                        <span class="rounded-full bg-amber-400 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-950">
                                            {{ $featuredScheme['badge'] }}
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-6 text-[11px] font-bold uppercase tracking-widest text-amber-200">{{ __('site.schemes.national_safety') }}</p>
                                <h4 class="mt-2 text-2xl font-extrabold leading-tight sm:text-3xl">{{ $featuredScheme['name'] }}</h4>
                                <p class="mt-2 text-sm text-white/80">{{ __('site.home.aswesuma_program') }}</p>
                            </div>
                        </div>
                        <div class="flex flex-col px-6 py-6 sm:px-8 sm:py-8">
                            <p class="text-base leading-relaxed text-white/90">{{ $featuredScheme['description'] }}</p>
                            <p class="mt-3 text-sm leading-relaxed text-white/75">{{ __('site.schemes.tier_summary') }}</p>

                            @if($featuredScheme['indicators'] !== [])
                                <div class="mt-5">
                                    <h5 class="text-[11px] font-bold uppercase tracking-wider text-amber-200">{{ __('site.schemes.key_criteria') }}</h5>
                                    <ul class="mt-2 grid gap-2 sm:grid-cols-2">
                                        @foreach($featuredScheme['indicators'] as $indicator)
                                            <li class="flex items-start gap-2 text-sm text-white/90">
                                                <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-amber-300" aria-hidden="true"></i>
                                                <span>{{ $indicator }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="mt-5 flex flex-col gap-4 border-t border-white/15 pt-4 sm:flex-row sm:items-center sm:justify-between">
                                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs font-semibold text-white/80">
                                    @if($featuredScheme['duration'] !== '')
                                        <span class="inline-flex items-center gap-1.5">
                                            <i data-lucide="clock-3" class="h-4 w-4" aria-hidden="true"></i>
                                            {{ $featuredScheme['duration'] }}
                                        </span>
                                    @endif
                                    <span class="inline-flex items-center gap-1.5">
                                        <i data-lucide="landmark" class="h-4 w-4" aria-hidden="true"></i>
                                        {{ __('site.home.direct_deposit') }}
                                    </span>
                                </div>
                                <a href="{{ $featuredScheme['url'] }}" class="inline-flex items-center gap-1 text-xs font-bold text-amber-300 hover:text-amber-200">
                                    <span>{{ __('site.schemes.view_scheme') }}</span>
                                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            @endif

            <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
                @foreach($otherHomeSchemes as $scheme)
                    @php
                        $theme = $schemeThemes[$scheme['tone']] ?? $schemeThemes['emerald'];
                    @endphp
                    <article class="flex flex-col overflow-hidden rounded-3xl shadow-md ring-1 ring-black/5 transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                        <div class="relative overflow-hidden bg-gradient-to-br {{ $theme['header'] }} px-5 py-6 text-white">
                            <div class="pointer-events-none absolute -top-8 -right-6 h-28 w-28 rounded-full bg-white/20 blur-2xl" aria-hidden="true"></div>
                            <div class="relative flex items-start justify-between gap-3">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white/25 shadow-sm ring-1 ring-white/40">
                                    @if($scheme['tone'] === 'elderly')
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-7 w-7" aria-hidden="true">
                                            <circle cx="11" cy="4.25" r="2.4" />
                                            <path d="M11 6.9v6.1" />
                                            <path d="M11 10h6.2" />
                                            <path d="M17.2 8.2V21.2" />
                                            <path d="M11 13 6.5 21.5" />
                                            <path d="M11 13 15 21.5" />
                                        </svg>
                                    @elseif($scheme['tone'] === 'disability')
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="h-7 w-7" aria-hidden="true">
                                            <circle cx="8" cy="3.6" r="1.6" />
                                            <path d="M8 5.3v3" />
                                            <path d="M5.4 7.2h5" />
                                            <path d="M6.2 11.2h6.2" />
                                            <path d="M12.4 8v3.2" />
                                            <path d="M8 8.3v2.9" />
                                            <path d="M6.2 11.2 4.7 15" />
                                            <circle cx="14.6" cy="16.4" r="4.2" />
                                            <circle cx="14.6" cy="16.4" r="0.7" fill="currentColor" stroke="none" />
                                            <circle cx="4.8" cy="17.6" r="1.35" />
                                            <path d="M4.7 15v1.25" />
                                            <path d="M12.4 11.2 14.6 12.4" />
                                        </svg>
                                    @else
                                        <i data-lucide="{{ $theme['icon'] }}" class="h-6 w-6" aria-hidden="true"></i>
                                    @endif
                                </span>
                                @if($scheme['badge'] !== '')
                                    <span class="rounded-full bg-white/25 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-white ring-1 ring-white/30">
                                        {{ $scheme['badge'] }}
                                    </span>
                                @endif
                            </div>
                            <h4 class="relative mt-4 text-sm font-bold leading-tight sm:text-base">{{ $scheme['name'] }}</h4>
                        </div>
                        <div class="flex flex-1 flex-col {{ $theme['body'] }} px-5 py-5">
                            <p class="flex-1 text-sm leading-relaxed {{ $theme['copy'] }}">{{ $scheme['description'] }}</p>
                            <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-black/10 pt-3 text-[11px] font-semibold {{ $theme['meta'] }}">
                                <span class="inline-flex items-center gap-1">
                                    <i data-lucide="clock-3" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    {{ $scheme['duration'] }}
                                </span>
                                <span class="inline-flex items-center gap-1">
                                    <i data-lucide="check" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    {{ __('site.home.direct_deposit') }}
                                </span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Latest News & Announcements -->
    <section class="py-16 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                <div>
                    <span class="text-xs font-bold text-wbb-700 uppercase tracking-widest">{{ __('site.home.press_releases') }}</span>
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">{{ __('site.home.latest_news') }}</h3>
                </div>
                <a href="{{ route('media') }}"
                    class="text-xs font-bold text-wbb-700 hover:text-wbb-900 flex items-center gap-1">
                    <span>{{ __('site.home.view_media') }}</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($featuredNews as $news)
                    <article
                        class="bg-slate-50 rounded-2xl overflow-hidden border border-slate-200 shadow-xs hover:shadow-md transition flex flex-col">
                        <div class="h-48 bg-slate-200 overflow-hidden relative">
                            <img src="{{ $news->localizedMainImageUrl() ?? 'http://wbb.gov.lk/assets/img/sliderimgone.jpg' }}"
                                alt="{{ $news->localized('title') }}"
                                class="w-full h-full object-cover hover:scale-105 transition duration-300">
                            <span
                                class="absolute top-3 left-3 bg-wbb-900/90 text-amber-300 text-[10px] font-bold px-2.5 py-1 rounded-md backdrop-blur-xs">
                                {{ $news->category }}
                            </span>
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="text-[11px] text-slate-400 font-medium mb-1.5 flex items-center gap-1">
                                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                                    <span>{{ $news->published_date ? $news->published_date->format('d/m/Y') : __('site.media.recent') }}</span>
                                </div>
                                <h4 class="font-bold text-base text-slate-900 mb-2 line-clamp-2 hover:text-wbb-700 transition">
                                    <a href="{{ route('media.detail', $news->slug) }}">{{ $news->localized('title') }}</a>
                                </h4>
                                <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed mb-4">
                                    {{ $news->localized('excerpt') }}
                                </p>
                            </div>
                            <a href="{{ route('media.detail', $news->slug) }}"
                                class="inline-flex items-center gap-1 text-xs font-bold text-wbb-700 hover:text-wbb-900">
                                <span>{{ __('site.home.read_article') }}</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-3 text-center py-12 text-slate-500 text-sm">
                        {{ __('site.home.no_news') }}
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Official Publications & Circulars -->
    <section class="py-14 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
                <div>
                    <span class="text-xs font-bold text-wbb-700 uppercase tracking-widest">{{ __('site.home.repository') }}</span>
                    <h3 class="text-2xl font-extrabold text-slate-900 mt-1">{{ __('site.home.official_docs') }}</h3>
                </div>
                <a href="{{ route('publications') }}"
                    class="text-xs font-bold text-wbb-700 hover:text-wbb-900 flex items-center gap-1">
                    <span>{{ __('site.home.full_repository') }}</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($latestCirculars as $pub)
                    @php
                        $docPath = $pub->file_path ?: parse_url($pub->getRawOriginal('file_url') ?? '', PHP_URL_PATH);
                        $isPdf = strtolower(pathinfo($docPath ?: '', PATHINFO_EXTENSION)) === 'pdf';
                        $viewUrl = $pub->file_path
                            ? ($isPdf ? route('publications.download', $pub->id) : route('publications.download', ['publication' => $pub->id, 'view' => 1]))
                            : ($pub->file_url ?? '#');
                        $downloadUrl = $pub->file_path
                            ? route('publications.download', ['publication' => $pub->id, 'download' => 1])
                            : ($pub->file_url ?? '#');
                    @endphp
                    <div
                        class="p-4 rounded-xl border border-slate-200 hover:border-slate-300 bg-white flex items-start gap-4 transition shadow-xs">
                        <div class="w-10 h-10 rounded-lg bg-blue-100 text-wbb-700 flex items-center justify-center shrink-0">
                            <i data-lucide="file-text" class="w-5 h-5"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-700 uppercase">
                                    {{ $pub->category }}
                                </span>
                                @if($pub->document_number)
                                    <span class="text-[10px] text-slate-400 font-mono">{{ $pub->document_number }}</span>
                                @endif
                            </div>
                            <h4 class="text-sm font-bold text-slate-900 truncate">{{ $pub->title }}</h4>
                            <p class="text-xs text-slate-500 line-clamp-1 mt-0.5">{{ $pub->description }}</p>
                        </div>
                        <div class="inline-flex items-center gap-1 shrink-0">
                            <a href="{{ $viewUrl }}" target="_blank" rel="noopener"
                                class="p-2 text-slate-500 hover:text-wbb-700 hover:bg-slate-100 rounded-lg transition"
                                title="{{ __('site.publications.view') }}">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </a>
                            <a href="{{ $downloadUrl }}"
                                class="p-2 text-slate-500 hover:text-wbb-700 hover:bg-slate-100 rounded-lg transition"
                                title="{{ __('site.home.download_document') }}">
                                <i data-lucide="download" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Upcoming Events -->
    <section class="py-16 bg-slate-50 border-t border-b border-slate-200" aria-labelledby="upcoming-events-heading">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                <div>
                    <span class="text-xs font-bold text-wbb-700 uppercase tracking-widest">{{ __('site.events.heading') }}</span>
                    <h3 id="upcoming-events-heading" class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">{{ __('site.home.upcoming_events') }}</h3>
                </div>
                <a href="{{ route('events') }}" class="text-xs font-bold text-wbb-700 hover:text-wbb-900 flex items-center gap-1">
                    <span>{{ __('site.home.view_all_events') }}</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($upcomingEvents as $event)
                    <a href="{{ route('events') }}#event-{{ $event->id }}"
                        class="group block h-full rounded-3xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-wbb-700 focus-visible:ring-offset-2">
                        <article class="flex h-full flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-amber-200 hover:shadow-xl">
                            @php
                                $eventImageUrl = $event->imageUrl();
                            @endphp
                            <div class="relative h-52 overflow-hidden bg-gradient-to-br from-amber-100 via-orange-50 to-sky-100">
                                @if($eventImageUrl)
                                    <img src="{{ $eventImageUrl }}" alt="{{ $event->localized('name') }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                @else
                                    <div class="flex h-full items-center justify-center">
                                        <div class="absolute -left-8 -top-8 h-36 w-36 rounded-full bg-white/50 blur-2xl" aria-hidden="true"></div>
                                        <i data-lucide="calendar-days" class="relative h-16 w-16 text-amber-500" aria-hidden="true"></i>
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/45 via-slate-950/5 to-transparent" aria-hidden="true"></div>
                                <div class="absolute bottom-4 left-4 inline-flex items-center gap-2 rounded-xl border border-white/60 bg-white/95 px-3 py-2 text-xs font-bold text-slate-800 shadow-lg backdrop-blur">
                                    <i data-lucide="calendar" class="h-4 w-4 text-amber-600" aria-hidden="true"></i>
                                    <span>{{ $event->event_date->format('d/m/Y') }}</span>
                                </div>
                            </div>
                            <div class="flex flex-1 flex-col p-5 sm:p-6">
                                <h4 class="mb-2 line-clamp-2 text-lg font-bold text-slate-900 transition-colors group-hover:text-wbb-700">{{ $event->localized('name') }}</h4>
                                <div class="mt-3 flex items-start gap-3 rounded-xl border border-sky-100 bg-sky-50/80 p-3">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-amber-600 shadow-sm ring-1 ring-sky-100">
                                        <i data-lucide="map-pin" class="h-4 w-4" aria-hidden="true"></i>
                                    </span>
                                    <span class="pt-1 text-sm font-medium leading-snug text-slate-700">{{ $event->localized('venue') }}</span>
                                </div>
                                <p class="mt-4 line-clamp-3 text-sm leading-relaxed text-slate-600">
                                    {{ $event->localized('description') }}
                                </p>
                                <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-4">
                                    <span class="text-xs font-bold uppercase tracking-wider text-amber-700">{{ __('site.events.heading') }}</span>
                                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-amber-50 text-amber-700 transition group-hover:bg-wbb-700 group-hover:text-white">
                                        <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                                    </span>
                                </div>
                            </div>
                        </article>
                    </a>
                @empty
                    <div class="col-span-full text-center py-12 text-slate-500 text-sm">
                        {{ __('site.home.no_upcoming_events') }}
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Latest Procurements & Tenders -->
    <section class="py-16 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                <div>
                    <span class="text-xs font-bold text-wbb-700 uppercase tracking-widest">{{ __('site.procurements.tag') }}</span>
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">{{ __('site.procurements.latest_procurements') }}</h3>
                </div>
                <a href="{{ route('procurements') }}"
                    class="text-xs font-bold text-wbb-700 hover:text-wbb-900 flex items-center gap-1">
                    <span>{{ __('site.procurements.view_all') }}</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($latestProcurements as $procurement)
                    @php
                        $isExpired = $procurement->isExpired();
                        $isExtended = $procurement->isExtended();
                        $daysDiff = \Carbon\Carbon::today()->diffInDays($procurement->deadline_date, false);
                    @endphp
                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 shadow-xs hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider
                                        @if($procurement->category === 'Procurement Notice') bg-blue-100 text-wbb-800
                                        @elseif($procurement->category === 'Tender Document') bg-emerald-100 text-emerald-800
                                        @elseif($procurement->category === 'TOR') bg-purple-100 text-purple-800
                                        @else bg-slate-100 text-slate-700 @endif">
                                        {{ $procurement->category }}
                                    </span>
                                    @if($procurement->reference_no)
                                        <span class="font-mono text-[10px] text-slate-500 font-semibold bg-white border border-slate-200 px-2 py-0.5 rounded">
                                            {{ $procurement->reference_no }}
                                        </span>
                                    @endif
                                </div>

                                @if($isExtended && ! $isExpired)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-200">
                                        {{ __('site.procurements.status_extended') }}
                                    </span>
                                @endif
                            </div>

                            <h4 class="text-base font-bold text-slate-900 mb-2 leading-snug">
                                <a href="{{ route('procurements') }}" class="hover:text-wbb-700 transition">
                                    {{ $procurement->localizedTitle() }}
                                </a>
                            </h4>

                            @if($procurement->localizedDescription())
                                <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed mb-4">
                                    {{ $procurement->localizedDescription() }}
                                </p>
                            @endif
                        </div>

                        <div class="pt-4 border-t border-slate-200/80 flex flex-wrap items-center justify-between gap-3 text-xs">
                            <div class="space-y-0.5">
                                <div class="text-[11px] font-bold {{ $isExpired ? 'text-rose-600' : 'text-slate-700' }}">
                                    <i data-lucide="calendar" class="w-3.5 h-3.5 inline mr-1 text-slate-400"></i>
                                    {{ __('site.procurements.deadline') }}: {{ $procurement->deadline_date ? $procurement->deadline_date->format('d/m/Y') : '-' }}
                                </div>
                                @if(! $isExpired)
                                    <div class="text-[10px] font-semibold {{ $daysDiff <= 3 ? 'text-amber-700 font-bold' : 'text-slate-400' }}">
                                        @if($daysDiff === 0)
                                            {{ __('site.procurements.closing_today') }}
                                        @else
                                            {{ __('site.procurements.days_remaining', ['days' => $daysDiff]) }}
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('procurements.view', [$procurement, app()->getLocale()]) }}"
                                   target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 font-bold text-xs shadow-xs transition">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    <span>{{ __('site.procurements.view_online') }}</span>
                                </a>

                                <a href="{{ route('procurements.download', [$procurement, app()->getLocale()]) }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-wbb-800 hover:bg-wbb-700 text-white font-bold text-xs shadow-xs transition">
                                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                                    <span>{{ __('site.procurements.download') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 text-center py-10 text-slate-500 text-xs">
                        {{ __('site.procurements.no_current') }}
                    </div>
                @endforelse
            </div>
        </div>
    </section>

@endsection