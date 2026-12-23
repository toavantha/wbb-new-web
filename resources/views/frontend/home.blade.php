@extends('layouts.frontend')

@section('title', __('site.titles.home'))

@section('content')
    <!-- Hero Section -->
    @if($heroSlides->isNotEmpty())
        <section class="relative">
            <div class="hero-slideshow" data-hero-slideshow role="region" aria-roledescription="carousel" aria-label="{{ __('site.home.slideshow') }}">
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
            </div>
            <div class="wbb-accent-ribbon" aria-hidden="true"></div>
        </section>
    @endif

    @if($importantInformation->isNotEmpty())
        <section id="important-information" aria-labelledby="important-information-heading"
            class="relative overflow-hidden border-b border-white/10 bg-gradient-to-r from-[#06152d] via-[#003459] to-[#0a2f4d] shadow-lg">
            {{-- Decorative animated shimmer --}}
            <div class="important-information__shimmer absolute inset-0 pointer-events-none" aria-hidden="true"></div>

            <div class="relative flex items-stretch">
                <h2 id="important-information-heading" class="sr-only">
                    {{ __('site.home.important_information') }}
                </h2>

                {{-- Left badge panel. Hidden on small screens so the ticker can use the full width. --}}
                <div class="hidden shrink-0 items-center gap-3 bg-gradient-to-r from-amber-500 via-[#f3c42f] to-amber-500 px-4 py-3.5 shadow-[inset_-1px_0_0_rgba(6,21,45,0.18)] sm:flex sm:w-auto sm:px-6">
                    <span class="important-information__pulse-dot relative flex h-3 w-3 shrink-0">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-rose-600/75"></span>
                        <span class="relative inline-flex h-3 w-3 rounded-full bg-rose-600"></span>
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
                        class="shrink-0 rounded-full border border-wbb-950/25 bg-wbb-950/15 px-2.5 py-1 text-[10px] font-bold text-wbb-950 transition hover:bg-wbb-950/25 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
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
                                        <span class="flex h-2 w-2 shrink-0 rounded-full bg-amber-400 shadow-[0_0_10px_rgba(239,181,9,0.75)]"></span>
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
        <section class="relative overflow-hidden border-b border-wbb-800 bg-gradient-to-br from-[#06152d] via-[#002c54] to-[#0a3c4d] py-16 text-white lg:py-20" aria-labelledby="government-affiliation-heading">
            <div class="bg-pattern-light pointer-events-none absolute inset-0 opacity-45" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -top-28 right-0 h-80 w-80 rounded-full bg-amber-400/20 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-28 -left-16 h-80 w-80 rounded-full bg-teal-400/20 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute top-1/2 left-1/2 h-96 w-96 -translate-x-1/2 -translate-y-1/2 rounded-full bg-blue-500/10 blur-3xl" aria-hidden="true"></div>

            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto mb-12 max-w-3xl text-center">
                    <span class="inline-flex items-center gap-2 rounded-full border border-amber-300/35 bg-amber-400/15 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-amber-200 shadow-sm backdrop-blur-sm">
                        <i data-lucide="award" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                        <span>{{ __('site.about.government') }}</span>
                    </span>
                    <h2 id="government-affiliation-heading" class="mt-4 text-3xl font-extrabold tracking-tight text-white sm:text-4xl">{{ __('site.about.ministry') }}</h2>
                    <div class="mx-auto mt-4 h-1 w-24 rounded-full bg-gradient-to-r from-teal-400 via-amber-400 to-amber-600" aria-hidden="true"></div>
                    <p class="mt-4 text-sm leading-relaxed text-sky-100/90 sm:text-base">{{ __('site.home.affiliation_summary') }}</p>
                </div>

                @php
                    $affiliationAccents = [
                        'from-amber-400 via-[#f3d56a] to-amber-600',
                        'from-teal-400 via-cyan-300 to-sky-500',
                        'from-blue-400 via-indigo-300 to-violet-500',
                    ];
                @endphp

                <div class="grid grid-cols-1 gap-7 md:grid-cols-3">
                    @foreach($governmentAffiliations as $affiliation)
                        @php
                            $accentBar = $affiliationAccents[$loop->index % count($affiliationAccents)];
                        @endphp
                        <article class="home-section-card group relative flex flex-col items-center overflow-hidden rounded-3xl border border-white/15 bg-white/[0.07] p-8 text-center shadow-2xl backdrop-blur-md hover:border-amber-300/40 hover:bg-white/[0.11]">
                            <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r {{ $accentBar }}" aria-hidden="true"></div>
                            <div class="pointer-events-none absolute -top-12 right-0 h-32 w-32 rounded-full bg-white/10 blur-2xl transition duration-300 group-hover:bg-amber-300/15" aria-hidden="true"></div>

                            <div class="relative rounded-3xl bg-gradient-to-br {{ $accentBar }} p-1 shadow-xl">
                                @if($affiliation->imageUrl())
                                    <img src="{{ $affiliation->imageUrl() }}" alt="{{ $affiliation->localizedName() }}" class="h-36 w-36 rounded-[20px] bg-wbb-900 object-cover">
                                @else
                                    <div class="flex h-36 w-36 items-center justify-center rounded-[20px] bg-wbb-800 text-4xl font-bold text-amber-300">
                                        {{ strtoupper(substr($affiliation->localizedName(), 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                            <h3 class="mt-6 text-xl font-bold text-white">{{ $affiliation->localizedName() }}</h3>
                            <p class="mt-2 inline-flex items-center rounded-full border border-amber-300/25 bg-amber-400/10 px-3 py-1 text-xs font-semibold text-amber-200">{{ $affiliation->localizedTitle() }}</p>
                            <p class="mt-3 text-sm leading-relaxed text-sky-100/80">{{ $affiliation->localizedMinistry() }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- National Key Figures -->
    <section class="relative overflow-hidden border-b border-slate-200/80 bg-gradient-to-r from-sky-50/90 via-white to-amber-50/75 py-12 lg:py-14">
        <div class="pointer-events-none absolute -left-20 top-0 h-56 w-56 rounded-full bg-teal-300/15 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-20 bottom-0 h-56 w-56 rounded-full bg-amber-300/20 blur-3xl" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <div class="home-section-card relative overflow-hidden rounded-2xl border border-blue-200/70 bg-white/95 p-6 shadow-md shadow-blue-900/5">
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-wbb-800 via-blue-600 to-indigo-500" aria-hidden="true"></div>
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <div class="bg-gradient-to-r from-wbb-900 to-blue-600 bg-clip-text text-3xl font-extrabold tracking-tight text-transparent tabular-nums sm:text-[2rem]">
                                {{ $stats['screened_families'] }}
                            </div>
                            <div class="mt-1.5 text-xs font-bold uppercase tracking-wider text-slate-600">{{ __('site.home.families') }}</div>
                        </div>
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-wbb-800 to-blue-600 text-white shadow-lg shadow-blue-600/25">
                            <i data-lucide="users" class="h-6 w-6" aria-hidden="true"></i>
                        </span>
                    </div>
                </div>

                <div class="home-section-card relative overflow-hidden rounded-2xl border border-emerald-200/70 bg-white/95 p-6 shadow-md shadow-emerald-900/5">
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-emerald-600 via-teal-500 to-cyan-500" aria-hidden="true"></div>
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <div class="bg-gradient-to-r from-emerald-700 to-teal-500 bg-clip-text text-3xl font-extrabold tracking-tight text-transparent tabular-nums sm:text-[2rem]">
                                {{ $stats['active_beneficiaries'] }}
                            </div>
                            <div class="mt-1.5 text-xs font-bold uppercase tracking-wider text-slate-600">{{ __('site.home.households') }}</div>
                        </div>
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-600 to-teal-500 text-white shadow-lg shadow-emerald-600/25">
                            <i data-lucide="shield-check" class="h-6 w-6" aria-hidden="true"></i>
                        </span>
                    </div>
                </div>

                <div class="home-section-card relative overflow-hidden rounded-2xl border border-cyan-200/70 bg-white/95 p-6 shadow-md shadow-cyan-900/5">
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-cyan-600 via-sky-500 to-blue-500" aria-hidden="true"></div>
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <div class="bg-gradient-to-r from-cyan-700 to-sky-500 bg-clip-text text-3xl font-extrabold tracking-tight text-transparent tabular-nums sm:text-[2rem]">
                                {{ $stats['divisions'] }}
                            </div>
                            <div class="mt-1.5 text-xs font-bold uppercase tracking-wider text-slate-600">{{ __('site.home.divisions') }}</div>
                        </div>
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-600 to-sky-500 text-white shadow-lg shadow-cyan-600/25">
                            <i data-lucide="map" class="h-6 w-6" aria-hidden="true"></i>
                        </span>
                    </div>
                </div>

                <div class="home-section-card relative overflow-hidden rounded-2xl border border-amber-200 bg-white/95 p-6 shadow-md shadow-amber-900/5">
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#b85e0e] via-amber-500 to-[#f3d56a]" aria-hidden="true"></div>
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <div class="bg-gradient-to-r from-[#9a4b06] to-[#cd7213] bg-clip-text text-3xl font-extrabold tracking-tight text-transparent tabular-nums sm:text-[2rem]">
                                {{ $stats['state_banks'] }}
                            </div>
                            <div class="mt-1.5 text-xs font-bold uppercase tracking-wider text-slate-600">{{ __('site.home.bank_transfers') }}</div>
                        </div>
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#b85e0e] to-amber-500 text-white shadow-lg shadow-amber-600/25">
                            <i data-lucide="landmark" class="h-6 w-6" aria-hidden="true"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Citizen Services & Digital Portals Gateway -->
    <section class="relative overflow-hidden border-b border-slate-200 bg-white py-16 lg:py-20" aria-labelledby="citizen-services-heading">
        <div class="pointer-events-none absolute -right-24 top-10 h-72 w-72 rounded-full bg-indigo-100/70 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -left-24 bottom-0 h-72 w-72 rounded-full bg-teal-100/60 blur-3xl" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-10 flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-indigo-50 to-sky-50 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-indigo-700 ring-1 ring-indigo-200/80">
                        <i data-lucide="layout-grid" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        <span>{{ __('site.nav.citizen_services') }}</span>
                    </span>
                    <h2 id="citizen-services-heading" class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                        {{ __('site.media_detail.looking_for') }}
                    </h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 sm:text-base">
                        {{ __('site.media_detail.portal_description') }}
                    </p>
                </div>
                <a href="https://eservices.wbb.gov.lk/" target="_blank" rel="noopener noreferrer"
                    class="inline-flex shrink-0 items-center gap-2 rounded-full bg-gradient-to-r from-wbb-900 via-wbb-700 to-teal-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-wbb-900/20 transition hover:brightness-110 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-wbb-700">
                    <span>{{ __('site.media_detail.launch') }}</span>
                    <i data-lucide="external-link" class="h-4 w-4 text-amber-300" aria-hidden="true"></i>
                </a>
            </div>

            @php
                $citizenServiceTiles = [
                    [
                        'href' => 'https://eservices.wbb.gov.lk/',
                        'external' => true,
                        'label' => __('site.nav.appeals_objections'),
                        'meta' => __('site.footer.external_portal'),
                        'icon' => 'file-check',
                        'gradient' => 'from-wbb-800 via-blue-700 to-indigo-600',
                        'surface' => 'from-blue-50/90 to-indigo-50/70 border-blue-200/80 hover:border-blue-400',
                        'accent' => 'text-blue-700',
                    ],
                    [
                        'href' => 'https://iwms.wbb.gov.lk/household/search',
                        'external' => true,
                        'label' => __('site.nav.beneficiary_data'),
                        'meta' => __('site.home.household_register'),
                        'icon' => 'search-check',
                        'gradient' => 'from-teal-700 via-teal-600 to-cyan-600',
                        'surface' => 'from-teal-50/90 to-cyan-50/70 border-teal-200/80 hover:border-teal-400',
                        'accent' => 'text-teal-700',
                    ],
                    [
                        'href' => route('social-registry'),
                        'external' => false,
                        'label' => __('site.nav.social_registry'),
                        'meta' => __('site.schemes.transparency'),
                        'icon' => 'database',
                        'gradient' => 'from-violet-700 via-purple-600 to-indigo-600',
                        'surface' => 'from-violet-50/90 to-purple-50/70 border-violet-200/80 hover:border-violet-400',
                        'accent' => 'text-violet-700',
                    ],
                    [
                        'href' => route('faq'),
                        'external' => false,
                        'label' => __('site.nav.faq'),
                        'meta' => __('site.nav.citizen_services'),
                        'icon' => 'circle-question-mark',
                        'gradient' => 'from-[#a64f06] via-[#cd7213] to-amber-500',
                        'surface' => 'from-amber-50/95 to-orange-50/70 border-amber-200 hover:border-[#cd7213]',
                        'accent' => 'text-[#8a4508]',
                    ],
                    [
                        'href' => route('contact.index'),
                        'external' => false,
                        'label' => __('site.nav.complaints'),
                        'meta' => __('site.hotline'),
                        'icon' => 'message-square-text',
                        'gradient' => 'from-rose-700 via-rose-600 to-pink-600',
                        'surface' => 'from-rose-50/90 to-pink-50/70 border-rose-200/80 hover:border-rose-400',
                        'accent' => 'text-rose-700',
                    ],
                    [
                        'href' => route('rti.act'),
                        'external' => false,
                        'label' => __('site.nav.rti'),
                        'meta' => __('site.nav.rti_act'),
                        'icon' => 'scale',
                        'gradient' => 'from-emerald-700 via-emerald-600 to-green-600',
                        'surface' => 'from-emerald-50/90 to-green-50/70 border-emerald-200/80 hover:border-emerald-400',
                        'accent' => 'text-emerald-700',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($citizenServiceTiles as $tile)
                    <a href="{{ $tile['href'] }}"
                        @if($tile['external']) target="_blank" rel="noopener noreferrer" @endif
                        class="home-section-card group flex items-center gap-4 rounded-2xl border bg-gradient-to-br {{ $tile['surface'] }} p-5 shadow-xs hover:shadow-lg focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-wbb-700">
                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br {{ $tile['gradient'] }} text-white shadow-md transition duration-300 group-hover:scale-105">
                            <i data-lucide="{{ $tile['icon'] }}" class="h-6 w-6" aria-hidden="true"></i>
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="truncate text-[11px] font-bold uppercase tracking-wider {{ $tile['accent'] }}">
                                {{ $tile['meta'] }}
                            </div>
                            <div class="mt-0.5 text-base font-extrabold leading-snug text-slate-900">
                                {{ $tile['label'] }}
                            </div>
                        </div>
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/85 text-slate-700 shadow-xs ring-1 ring-black/5 transition group-hover:bg-wbb-900 group-hover:text-white">
                            <i data-lucide="{{ $tile['external'] ? 'external-link' : 'arrow-right' }}" class="h-4 w-4" aria-hidden="true"></i>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Overview of Welfare Schemes Section -->
    <section class="bg-pattern-soft relative overflow-hidden border-b border-slate-200 bg-slate-50 py-16 lg:py-20">
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-10 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-teal-50 to-emerald-50 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-teal-800 ring-1 ring-teal-200/80">
                        <i data-lucide="hand-heart" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        <span>{{ __('site.schemes.national_safety') }}</span>
                    </span>
                    <h3 class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">{{ __('site.home.national_schemes') }}</h3>
                </div>
                <a href="{{ route('schemes') }}"
                    class="inline-flex w-fit items-center gap-1.5 rounded-full border border-wbb-700/20 bg-white px-4 py-2 text-xs font-bold text-wbb-800 shadow-xs transition hover:border-wbb-700 hover:bg-wbb-900 hover:text-white">
                    <span>{{ __('site.home.view_scheme_details') }}</span>
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>

            <div class="mb-8 flex items-center gap-4 overflow-hidden rounded-2xl border border-amber-300/80 bg-gradient-to-r from-amber-50 via-white to-amber-50 p-4 pl-0 text-sm font-semibold text-slate-900 shadow-sm" role="note">
                <span class="h-14 w-1.5 shrink-0 self-stretch rounded-r-full bg-gradient-to-b from-amber-500 to-[#cd7213]" aria-hidden="true"></span>
                <span class="flex h-12 w-14 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-[#cd7213] text-white shadow-md shadow-amber-500/25">
                    <i data-lucide="id-card" class="h-6 w-6"></i>
                </span>
                <p class="min-w-0 pr-2 leading-relaxed">{{ __('site.home.nic_mandatory_notice') }}</p>
            </div>

            @php
                $schemeThemes = [
                    'aswesuma' => ['header' => 'from-[#06152d] via-[#003459] to-[#0d5e6d]', 'body' => 'bg-slate-50', 'copy' => 'text-slate-800', 'meta' => 'text-wbb-800', 'link' => 'text-wbb-800 hover:text-wbb-600', 'ring' => 'ring-wbb-900/10', 'icon' => 'hand-heart'],
                    'elderly' => ['header' => 'from-[#7c3b06] via-[#b85e0e] to-[#cd7213]', 'body' => 'bg-gradient-to-b from-amber-50 to-orange-50/70', 'copy' => 'text-slate-800', 'meta' => 'text-[#7c3b06]', 'link' => 'text-[#8a4508] hover:text-[#5c2c04]', 'ring' => 'ring-amber-300/70', 'icon' => 'elderly'],
                    'disability' => ['header' => 'from-teal-900 via-teal-700 to-cyan-700', 'body' => 'bg-gradient-to-b from-teal-50 to-cyan-50/70', 'copy' => 'text-slate-800', 'meta' => 'text-teal-900', 'link' => 'text-teal-800 hover:text-teal-950', 'ring' => 'ring-teal-200/80', 'icon' => 'accessibility'],
                    'kidney' => ['header' => 'from-rose-900 via-rose-700 to-red-700', 'body' => 'bg-gradient-to-b from-rose-50 to-pink-50/70', 'copy' => 'text-slate-800', 'meta' => 'text-rose-900', 'link' => 'text-rose-800 hover:text-rose-950', 'ring' => 'ring-rose-200/80', 'icon' => 'heart-pulse'],
                    'emerald' => ['header' => 'from-emerald-900 via-emerald-700 to-green-700', 'body' => 'bg-gradient-to-b from-emerald-50 to-green-50/70', 'copy' => 'text-slate-800', 'meta' => 'text-emerald-900', 'link' => 'text-emerald-800 hover:text-emerald-950', 'ring' => 'ring-emerald-200/80', 'icon' => 'landmark'],
                    'violet' => ['header' => 'from-violet-900 via-violet-700 to-purple-700', 'body' => 'bg-gradient-to-b from-violet-50 to-purple-50/70', 'copy' => 'text-slate-800', 'meta' => 'text-violet-900', 'link' => 'text-violet-800 hover:text-violet-950', 'ring' => 'ring-violet-200/80', 'icon' => 'sparkles'],
                    'cyan' => ['header' => 'from-sky-900 via-sky-700 to-blue-700', 'body' => 'bg-gradient-to-b from-sky-50 to-blue-50/70', 'copy' => 'text-slate-800', 'meta' => 'text-sky-900', 'link' => 'text-sky-800 hover:text-sky-950', 'ring' => 'ring-sky-200/80', 'icon' => 'wallet'],
                ];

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
                <article class="relative mb-6 overflow-hidden rounded-3xl bg-gradient-to-br {{ $featuredTheme['header'] }} text-white shadow-2xl ring-1 ring-white/15">
                    <div class="bg-pattern-light pointer-events-none absolute inset-0 opacity-30" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -top-24 right-1/4 h-72 w-72 rounded-full bg-amber-400/20 blur-3xl" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -bottom-24 -left-16 h-72 w-72 rounded-full bg-cyan-400/20 blur-3xl" aria-hidden="true"></div>
                    <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-teal-400 via-amber-400 to-[#cd7213]" aria-hidden="true"></div>
                    <i data-lucide="{{ $featuredTheme['icon'] }}" class="pointer-events-none absolute -right-10 -bottom-16 h-72 w-72 text-white/10" aria-hidden="true"></i>

                    <div class="relative grid lg:grid-cols-[21rem_minmax(0,1fr)]">
                        <div class="border-b border-white/10 px-6 py-8 sm:px-8 lg:border-r lg:border-b-0">
                            <div class="flex h-full flex-col">
                                <div class="flex items-start justify-between gap-3">
                                    <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-400 to-[#cd7213] text-wbb-950 shadow-lg shadow-amber-500/30 ring-4 ring-white/10">
                                        <i data-lucide="{{ $featuredTheme['icon'] }}" class="h-8 w-8" aria-hidden="true"></i>
                                    </span>
                                    @if($featuredScheme['badge'] !== '')
                                        <span class="rounded-full bg-amber-400 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-wbb-950 shadow-sm">
                                            {{ $featuredScheme['badge'] }}
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-6 text-[11px] font-bold uppercase tracking-widest text-amber-200">{{ __('site.schemes.national_safety') }}</p>
                                <h4 class="mt-2 text-2xl font-extrabold leading-tight text-white sm:text-3xl">{{ $featuredScheme['name'] }}</h4>
                                <p class="mt-2 text-sm text-sky-100/85">{{ __('site.home.aswesuma_program') }}</p>
                            </div>
                        </div>

                        <div class="flex flex-col px-6 py-7 sm:px-8 sm:py-8">
                            <p class="text-base leading-relaxed text-white/95">{{ $featuredScheme['description'] }}</p>
                            <p class="mt-3 text-sm leading-relaxed text-sky-100/80">{{ __('site.schemes.tier_summary') }}</p>

                            @if($featuredScheme['indicators'] !== [])
                                <div class="mt-6">
                                    <h5 class="text-[11px] font-bold uppercase tracking-wider text-amber-200">{{ __('site.schemes.key_criteria') }}</h5>
                                    <ul class="mt-2.5 grid gap-2.5 sm:grid-cols-2">
                                        @foreach($featuredScheme['indicators'] as $indicator)
                                            <li class="flex items-start gap-2.5 rounded-xl border border-white/10 bg-white/[0.08] px-3 py-2 text-sm text-white/95 backdrop-blur-xs">
                                                <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-amber-300" aria-hidden="true"></i>
                                                <span>{{ $indicator }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="mt-6 flex flex-col gap-4 border-t border-white/15 pt-5 sm:flex-row sm:items-center sm:justify-between">
                                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs font-semibold text-sky-100/90">
                                    @if($featuredScheme['duration'] !== '')
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1">
                                            <i data-lucide="clock-3" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                                            {{ $featuredScheme['duration'] }}
                                        </span>
                                    @endif
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1">
                                        <i data-lucide="landmark" class="h-3.5 w-3.5 text-teal-300" aria-hidden="true"></i>
                                        {{ __('site.home.direct_deposit') }}
                                    </span>
                                </div>
                                <a href="{{ $featuredScheme['url'] }}"
                                    class="inline-flex w-fit items-center gap-2 rounded-full bg-amber-400 px-5 py-2.5 text-xs font-extrabold text-wbb-950 shadow-lg shadow-amber-500/25 transition hover:bg-amber-300">
                                    <span>{{ __('site.schemes.view_scheme') }}</span>
                                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            @endif

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                @foreach($otherHomeSchemes as $scheme)
                    @php
                        $theme = $schemeThemes[$scheme['tone']] ?? $schemeThemes['emerald'];
                    @endphp
                    <article class="home-section-card flex flex-col overflow-hidden rounded-3xl shadow-md ring-1 {{ $theme['ring'] }} hover:shadow-2xl">
                        <div class="relative overflow-hidden bg-gradient-to-br {{ $theme['header'] }} px-6 py-6 text-white">
                            <div class="pointer-events-none absolute -top-10 -right-8 h-32 w-32 rounded-full bg-white/20 blur-2xl" aria-hidden="true"></div>
                            <div class="relative flex items-start justify-between gap-3">
                                <span class="flex h-13 w-13 shrink-0 items-center justify-center rounded-2xl bg-white/20 shadow-sm ring-1 ring-white/35 backdrop-blur-xs">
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
                                    <span class="rounded-full bg-white/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white ring-1 ring-white/30 backdrop-blur-xs">
                                        {{ $scheme['badge'] }}
                                    </span>
                                @endif
                            </div>
                            <h4 class="relative mt-4 text-base font-extrabold leading-snug sm:text-lg">{{ $scheme['name'] }}</h4>
                        </div>
                        <div class="flex flex-1 flex-col {{ $theme['body'] }} px-6 py-5">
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
                            <div class="mt-3 pt-1">
                                <a href="{{ $scheme['url'] }}" class="inline-flex items-center gap-1.5 text-xs font-extrabold transition {{ $theme['link'] }}">
                                    <span>{{ __('site.schemes.view_scheme') }}</span>
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Latest News & Announcements -->
    <section class="relative overflow-hidden border-b border-slate-200 bg-white py-16 lg:py-20">
        <div class="pointer-events-none absolute -top-24 left-1/3 h-64 w-64 rounded-full bg-sky-100/70 blur-3xl" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-10 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-blue-50 to-indigo-50 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-wbb-800 ring-1 ring-blue-200/80">
                        <i data-lucide="newspaper" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        <span>{{ __('site.home.press_releases') }}</span>
                    </span>
                    <h3 class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">{{ __('site.home.latest_news') }}</h3>
                </div>
                <a href="{{ route('media') }}"
                    class="inline-flex w-fit items-center gap-1.5 rounded-full border border-wbb-700/20 bg-slate-50 px-4 py-2 text-xs font-bold text-wbb-800 transition hover:border-wbb-700 hover:bg-wbb-900 hover:text-white">
                    <span>{{ __('site.home.view_media') }}</span>
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                @forelse($featuredNews as $news)
                    @php
                        $newsBadgeClass = match ($news->category) {
                            'Press Release' => 'bg-indigo-600 text-white',
                            'Notice' => 'bg-amber-500 text-wbb-950',
                            'Workshop' => 'bg-teal-600 text-white',
                            default => 'bg-wbb-900 text-amber-300',
                        };
                        $newsAccentBar = match ($news->category) {
                            'Press Release' => 'from-indigo-500 to-purple-500',
                            'Notice' => 'from-amber-400 to-[#cd7213]',
                            'Workshop' => 'from-teal-500 to-emerald-500',
                            default => 'from-wbb-800 to-blue-500',
                        };
                    @endphp
                    <article class="home-section-card group relative flex flex-col overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-sm hover:border-blue-200 hover:shadow-xl">
                        <div class="absolute inset-x-0 top-0 z-10 h-1 bg-gradient-to-r {{ $newsAccentBar }}" aria-hidden="true"></div>
                        <div class="relative h-52 overflow-hidden bg-slate-200">
                            <img src="{{ $news->localizedMainImageUrl() ?? asset('images/hero/sliderimgone.jpg') }}"
                                alt="{{ $news->localized('title') }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/50 via-transparent to-transparent" aria-hidden="true"></div>
                            <span class="absolute top-4 left-4 rounded-full px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider shadow-md {{ $newsBadgeClass }}">
                                {{ $news->category }}
                            </span>
                            <span class="absolute right-4 bottom-3 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-2.5 py-1 text-[11px] font-bold text-slate-800 shadow-md backdrop-blur-xs">
                                <i data-lucide="calendar" class="h-3.5 w-3.5 text-wbb-700" aria-hidden="true"></i>
                                <span>{{ $news->published_date ? $news->published_date->format('d/m/Y') : __('site.media.recent') }}</span>
                            </span>
                        </div>
                        <div class="flex flex-1 flex-col justify-between p-6">
                            <div>
                                <h4 class="mb-2.5 line-clamp-2 text-lg font-extrabold leading-snug text-slate-900 transition group-hover:text-wbb-700">
                                    <a href="{{ route('media.detail', $news->slug) }}">{{ $news->localized('title') }}</a>
                                </h4>
                                <p class="mb-5 line-clamp-3 text-sm leading-relaxed text-slate-600">
                                    {{ $news->localized('excerpt') }}
                                </p>
                            </div>
                            <div class="border-t border-slate-100 pt-4">
                                <a href="{{ route('media.detail', $news->slug) }}"
                                    class="inline-flex items-center gap-1.5 text-xs font-extrabold text-wbb-700 transition group-hover:text-teal-700">
                                    <span>{{ __('site.home.read_article') }}</span>
                                    <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-3 rounded-3xl border border-dashed border-slate-300 bg-gradient-to-br from-slate-50 to-blue-50/40 px-6 py-12 text-center">
                        <span class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-100 text-wbb-700">
                            <i data-lucide="newspaper" class="h-6 w-6" aria-hidden="true"></i>
                        </span>
                        <p class="text-sm font-medium text-slate-600">{{ __('site.home.no_news') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Transparency Framework Showcase (22 Multi-Dimensional Indicators) -->
    <section class="relative overflow-hidden border-b border-wbb-800 bg-gradient-to-br from-[#06152d] via-[#0a3150] to-[#0b4f5c] py-16 text-white lg:py-20" aria-labelledby="transparency-framework-heading">
        <div class="bg-pattern-light pointer-events-none absolute inset-0 opacity-35" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -top-24 -left-16 h-72 w-72 rounded-full bg-teal-400/20 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-24 right-0 h-80 w-80 rounded-full bg-amber-400/20 blur-3xl" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-10 flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
                <div class="max-w-3xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-teal-300/35 bg-teal-400/15 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-teal-200 backdrop-blur-xs">
                        <i data-lucide="badge-check" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                        <span>{{ __('site.schemes.transparency') }}</span>
                    </span>
                    <h3 id="transparency-framework-heading" class="mt-3 text-2xl font-extrabold tracking-tight text-white sm:text-3xl">{{ __('site.schemes.indicators') }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-sky-100/85 sm:text-base">{{ __('site.schemes.indicator_summary') }}</p>
                </div>
                <a href="{{ route('social-registry') }}#inclusion-criteria"
                    class="inline-flex w-fit shrink-0 items-center gap-2 rounded-full bg-amber-400 px-5 py-2.5 text-xs font-extrabold text-wbb-950 shadow-lg shadow-amber-500/20 transition hover:bg-amber-300">
                    <span>{{ __('site.nav.inclusion_criteria') }}</span>
                    <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                </a>
            </div>

            @php
                $frameworkDimensions = [
                    ['icon' => 'house', 'title' => __('site.schemes.housing'), 'text' => __('site.schemes.housing_text'), 'color' => 'from-blue-500 to-indigo-500'],
                    ['icon' => 'briefcase', 'title' => __('site.schemes.livelihood'), 'text' => __('site.schemes.livelihood_text'), 'color' => 'from-emerald-500 to-teal-500'],
                    ['icon' => 'heart-pulse', 'title' => __('site.schemes.health'), 'text' => __('site.schemes.health_text'), 'color' => 'from-rose-500 to-pink-500'],
                    ['icon' => 'accessibility', 'title' => __('site.schemes.disability'), 'text' => __('site.schemes.disability_text'), 'color' => 'from-cyan-500 to-sky-500'],
                    ['icon' => 'graduation-cap', 'title' => __('site.schemes.demographics'), 'text' => __('site.schemes.demographics_text'), 'color' => 'from-violet-500 to-purple-500'],
                    ['icon' => 'zap', 'title' => __('site.schemes.utilities'), 'text' => __('site.schemes.utilities_text'), 'color' => 'from-amber-400 to-[#cd7213]'],
                ];
            @endphp

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach($frameworkDimensions as $dimension)
                    <div class="home-section-card group relative overflow-hidden rounded-2xl border border-white/15 bg-white/[0.08] p-6 shadow-xl backdrop-blur-md hover:border-amber-300/45 hover:bg-white/[0.12]">
                        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r {{ $dimension['color'] }}" aria-hidden="true"></div>
                        <div class="flex items-start gap-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br {{ $dimension['color'] }} text-white shadow-lg">
                                <i data-lucide="{{ $dimension['icon'] }}" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0">
                                <h4 class="text-sm font-bold text-white sm:text-base">{{ $dimension['title'] }}</h4>
                                <p class="mt-1.5 text-xs leading-relaxed text-sky-100/80 sm:text-sm">{{ $dimension['text'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Official Publications & Circulars -->
    <section class="border-b border-slate-200 bg-gradient-to-br from-slate-50 via-blue-50/45 to-indigo-50/40 py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-10 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-white px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-indigo-700 ring-1 ring-indigo-200/80 shadow-xs">
                        <i data-lucide="book-open" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        <span>{{ __('site.home.repository') }}</span>
                    </span>
                    <h3 class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">{{ __('site.home.official_docs') }}</h3>
                </div>
                <a href="{{ route('publications') }}"
                    class="inline-flex w-fit items-center gap-1.5 rounded-full border border-indigo-200 bg-white px-4 py-2 text-xs font-bold text-wbb-800 shadow-xs transition hover:border-wbb-800 hover:bg-wbb-900 hover:text-white">
                    <span>{{ __('site.home.full_repository') }}</span>
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                @forelse($latestCirculars as $pub)
                    @php
                        $docPath = $pub->file_path ?: parse_url($pub->getRawOriginal('file_url') ?? '', PHP_URL_PATH);
                        $isPdf = strtolower(pathinfo($docPath ?: '', PATHINFO_EXTENSION)) === 'pdf';
                        $viewUrl = $pub->file_path
                            ? ($isPdf ? route('publications.download', $pub->id) : route('publications.download', ['publication' => $pub->id, 'view' => 1]))
                            : ($pub->file_url ?? '#');
                        $downloadUrl = $pub->file_path
                            ? route('publications.download', ['publication' => $pub->id, 'download' => 1])
                            : ($pub->file_url ?? '#');

                        $pubStyle = match ($pub->category) {
                            'Gazettes' => ['icon' => 'from-amber-400 to-[#cd7213]', 'badge' => 'bg-amber-100 text-[#7c3b06]', 'border' => 'hover:border-amber-300'],
                            'Annual Reports' => ['icon' => 'from-emerald-600 to-teal-600', 'badge' => 'bg-emerald-100 text-emerald-800', 'border' => 'hover:border-emerald-300'],
                            'Training Materials' => ['icon' => 'from-violet-600 to-purple-600', 'badge' => 'bg-violet-100 text-violet-800', 'border' => 'hover:border-violet-300'],
                            'Welfare Benefits Act' => ['icon' => 'from-wbb-800 to-indigo-700', 'badge' => 'bg-indigo-100 text-indigo-800', 'border' => 'hover:border-indigo-300'],
                            default => ['icon' => 'from-blue-600 to-cyan-600', 'badge' => 'bg-sky-100 text-sky-800', 'border' => 'hover:border-sky-300'],
                        };
                    @endphp
                    <div class="home-section-card flex items-start gap-4 rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs hover:shadow-lg {{ $pubStyle['border'] }}">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br {{ $pubStyle['icon'] }} text-white shadow-md">
                            <i data-lucide="file-text" class="h-5 w-5"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="mb-1.5 flex flex-wrap items-center gap-2">
                                <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $pubStyle['badge'] }}">
                                    {{ $pub->category }}
                                </span>
                                @if($pub->document_number)
                                    <span class="rounded-md bg-slate-100 px-2 py-0.5 font-mono text-[10px] font-semibold text-slate-600">{{ $pub->document_number }}</span>
                                @endif
                            </div>
                            <h4 class="truncate text-sm font-extrabold text-slate-900 sm:text-base">{{ $pub->title }}</h4>
                            <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-slate-600">{{ $pub->description }}</p>
                        </div>
                        <div class="inline-flex shrink-0 items-center gap-1.5">
                            <a href="{{ $viewUrl }}" target="_blank" rel="noopener"
                                class="rounded-xl border border-slate-200 bg-slate-50 p-2.5 text-slate-600 transition hover:border-wbb-700 hover:bg-wbb-50 hover:text-wbb-800"
                                title="{{ __('site.publications.view') }}">
                                <i data-lucide="eye" class="h-4 w-4"></i>
                            </a>
                            <a href="{{ $downloadUrl }}"
                                class="rounded-xl bg-wbb-900 p-2.5 text-white shadow-xs transition hover:bg-wbb-700"
                                title="{{ __('site.home.download_document') }}">
                                <i data-lucide="download" class="h-4 w-4"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full rounded-3xl border border-dashed border-indigo-200 bg-white/80 px-6 py-10 text-center">
                        <span class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-700">
                            <i data-lucide="inbox" class="h-6 w-6" aria-hidden="true"></i>
                        </span>
                        <p class="text-sm font-medium text-slate-600">{{ __('site.publications.empty') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Upcoming Events -->
    <section class="relative overflow-hidden border-b border-slate-200 bg-gradient-to-br from-amber-50/60 via-white to-sky-50/70 py-16 lg:py-20" aria-labelledby="upcoming-events-heading">
        <div class="pointer-events-none absolute -right-24 top-12 h-72 w-72 rounded-full bg-amber-200/35 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -left-24 bottom-0 h-72 w-72 rounded-full bg-sky-200/30 blur-3xl" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-10 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-amber-100/90 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-[#8a4508] ring-1 ring-amber-300/70">
                        <i data-lucide="calendar-days" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        <span>{{ __('site.events.heading') }}</span>
                    </span>
                    <h3 id="upcoming-events-heading" class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">{{ __('site.home.upcoming_events') }}</h3>
                </div>
                <a href="{{ route('events') }}"
                    class="inline-flex w-fit items-center gap-1.5 rounded-full border border-amber-300 bg-white px-4 py-2 text-xs font-bold text-[#8a4508] shadow-xs transition hover:border-[#cd7213] hover:bg-amber-500 hover:text-wbb-950">
                    <span>{{ __('site.home.view_all_events') }}</span>
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse($upcomingEvents as $event)
                    <a href="{{ route('events') }}#event-{{ $event->id }}"
                        class="group block h-full rounded-3xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-wbb-700 focus-visible:ring-offset-2">
                        <article class="home-section-card flex h-full flex-col overflow-hidden rounded-3xl border border-amber-200/70 bg-white shadow-sm hover:border-amber-400 hover:shadow-xl">
                            @php
                                $eventImageUrl = $event->imageUrl();
                            @endphp
                            <div class="relative h-52 overflow-hidden bg-gradient-to-br from-amber-200/70 via-orange-100 to-sky-100">
                                @if($eventImageUrl)
                                    <img src="{{ $eventImageUrl }}" alt="{{ $event->localized('name') }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                @else
                                    <div class="flex h-full items-center justify-center">
                                        <div class="absolute -left-8 -top-8 h-36 w-36 rounded-full bg-white/55 blur-2xl" aria-hidden="true"></div>
                                        <i data-lucide="calendar-days" class="relative h-16 w-16 text-[#cd7213]" aria-hidden="true"></i>
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/50 via-slate-950/5 to-transparent" aria-hidden="true"></div>
                                <div class="absolute bottom-4 left-4 inline-flex items-center gap-2 rounded-xl border border-white/70 bg-white/95 px-3 py-2 text-xs font-extrabold text-slate-900 shadow-lg backdrop-blur">
                                    <i data-lucide="calendar" class="h-4 w-4 text-[#cd7213]" aria-hidden="true"></i>
                                    <span>{{ $event->event_date->format('d/m/Y') }}</span>
                                </div>
                            </div>
                            <div class="flex flex-1 flex-col p-6">
                                <h4 class="mb-2 line-clamp-2 text-lg font-extrabold text-slate-900 transition-colors group-hover:text-wbb-700">{{ $event->localized('name') }}</h4>
                                <div class="mt-3 flex items-start gap-3 rounded-xl border border-sky-200/70 bg-gradient-to-r from-sky-50 to-teal-50/60 p-3">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-[#cd7213] shadow-sm ring-1 ring-sky-200/70">
                                        <i data-lucide="map-pin" class="h-4 w-4" aria-hidden="true"></i>
                                    </span>
                                    <span class="pt-1 text-sm font-semibold leading-snug text-slate-700">{{ $event->localized('venue') }}</span>
                                </div>
                                <p class="mt-4 line-clamp-3 text-sm leading-relaxed text-slate-600">
                                    {{ $event->localized('description') }}
                                </p>
                                <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-4">
                                    <span class="text-xs font-extrabold uppercase tracking-wider text-[#8a4508]">{{ __('site.events.heading') }}</span>
                                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-amber-100 text-[#8a4508] transition group-hover:bg-wbb-900 group-hover:text-amber-300">
                                        <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                                    </span>
                                </div>
                            </div>
                        </article>
                    </a>
                @empty
                    <div class="col-span-full rounded-3xl border border-dashed border-amber-300/80 bg-white/85 px-6 py-12 text-center shadow-xs">
                        <span class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-100 to-orange-100 text-[#cd7213]">
                            <i data-lucide="calendar-days" class="h-7 w-7" aria-hidden="true"></i>
                        </span>
                        <p class="text-sm font-semibold text-slate-700">{{ __('site.home.no_upcoming_events') }}</p>
                        <a href="{{ route('events', ['tab' => 'past']) }}" class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-wbb-700 hover:text-wbb-900">
                            <span>{{ __('site.home.view_all_events') }}</span>
                            <i data-lucide="arrow-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Latest Procurements & Tenders -->
    <section class="relative border-b border-slate-200 bg-white py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-10 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-emerald-800 ring-1 ring-emerald-200/80">
                        <i data-lucide="scroll-text" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        <span>{{ __('site.procurements.tag') }}</span>
                    </span>
                    <h3 class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">{{ __('site.procurements.latest_procurements') }}</h3>
                </div>
                <a href="{{ route('procurements') }}"
                    class="inline-flex w-fit items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50/60 px-4 py-2 text-xs font-bold text-emerald-900 transition hover:border-emerald-700 hover:bg-emerald-700 hover:text-white">
                    <span>{{ __('site.procurements.view_all') }}</span>
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                @forelse($latestProcurements as $procurement)
                    @php
                        $isExpired = $procurement->isExpired();
                        $isExtended = $procurement->isExtended();
                        $daysDiff = \Carbon\Carbon::today()->diffInDays($procurement->deadline_date, false);
                        $procStyle = match ($procurement->category) {
                            'Procurement Notice' => ['stripe' => 'from-wbb-800 to-blue-500', 'badge' => 'bg-blue-100 text-wbb-800'],
                            'Tender Document' => ['stripe' => 'from-emerald-600 to-teal-500', 'badge' => 'bg-emerald-100 text-emerald-800'],
                            'TOR' => ['stripe' => 'from-violet-600 to-purple-500', 'badge' => 'bg-purple-100 text-purple-800'],
                            default => ['stripe' => 'from-slate-500 to-slate-400', 'badge' => 'bg-slate-100 text-slate-700'],
                        };
                    @endphp
                    <div class="home-section-card relative flex flex-col justify-between overflow-hidden rounded-2xl border border-slate-200/90 bg-slate-50/70 p-6 pl-7 shadow-xs hover:border-slate-300 hover:bg-white hover:shadow-lg">
                        <div class="absolute inset-y-0 left-0 w-1.5 bg-gradient-to-b {{ $procStyle['stripe'] }}" aria-hidden="true"></div>
                        <div>
                            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-full px-3 py-0.5 text-[10px] font-extrabold uppercase tracking-wider {{ $procStyle['badge'] }}">
                                        {{ $procurement->category }}
                                    </span>
                                    @if($procurement->reference_no)
                                        <span class="rounded-md border border-slate-200 bg-white px-2 py-0.5 font-mono text-[10px] font-semibold text-slate-600">
                                            {{ $procurement->reference_no }}
                                        </span>
                                    @endif
                                </div>

                                @if($isExtended && ! $isExpired)
                                    <span class="rounded-full border border-amber-300 bg-amber-100 px-2.5 py-0.5 text-[10px] font-bold text-[#7c3b06]">
                                        {{ __('site.procurements.status_extended') }}
                                    </span>
                                @endif
                            </div>

                            <h4 class="mb-2 text-base font-extrabold leading-snug text-slate-900">
                                <a href="{{ route('procurements') }}" class="transition hover:text-wbb-700">
                                    {{ $procurement->localizedTitle() }}
                                </a>
                            </h4>

                            @if($procurement->localizedDescription())
                                <p class="mb-4 line-clamp-2 text-xs leading-relaxed text-slate-600 sm:text-sm">
                                    {{ $procurement->localizedDescription() }}
                                </p>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200/80 pt-4 text-xs">
                            <div class="space-y-0.5">
                                <div class="flex items-center gap-1.5 text-[11px] font-bold {{ $isExpired ? 'text-rose-600' : 'text-slate-700' }}">
                                    <i data-lucide="calendar" class="h-3.5 w-3.5 text-slate-500"></i>
                                    <span>{{ __('site.procurements.deadline') }}: {{ $procurement->deadline_date ? $procurement->deadline_date->format('d/m/Y') : '-' }}</span>
                                </div>
                                @if(! $isExpired)
                                    <div class="text-[11px] font-semibold {{ $daysDiff <= 3 ? 'font-bold text-rose-600' : 'text-emerald-700' }}">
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
                                    class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-bold text-slate-700 shadow-xs transition hover:border-wbb-700 hover:text-wbb-800">
                                    <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                    <span>{{ __('site.procurements.view_online') }}</span>
                                </a>

                                <a href="{{ route('procurements.download', [$procurement, app()->getLocale()]) }}"
                                    class="inline-flex items-center gap-1.5 rounded-xl bg-gradient-to-r from-wbb-900 to-wbb-700 px-3.5 py-2 text-xs font-bold text-white shadow-xs transition hover:brightness-110">
                                    <i data-lucide="download" class="h-3.5 w-3.5 text-amber-300"></i>
                                    <span>{{ __('site.procurements.download') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 rounded-3xl border border-dashed border-emerald-200 bg-emerald-50/30 px-6 py-12 text-center">
                        <span class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700">
                            <i data-lucide="scroll-text" class="h-6 w-6" aria-hidden="true"></i>
                        </span>
                        <p class="text-sm font-medium text-slate-600">{{ __('site.procurements.no_current') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- State Banking Partners Band -->
    <section class="relative overflow-hidden bg-gradient-to-r from-[#06152d] via-[#0f2c59] to-[#0b4f5c] py-14 text-white">
        <div class="bg-pattern-light pointer-events-none absolute inset-0 opacity-30" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-12 top-0 h-52 w-52 rounded-full bg-amber-400/20 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -left-12 bottom-0 h-52 w-52 rounded-full bg-emerald-400/20 blur-3xl" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">
            <span class="inline-flex items-center gap-2 rounded-full border border-amber-300/35 bg-amber-400/15 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-amber-200">
                <i data-lucide="landmark" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                <span>{{ __('site.home.bank_transfers') }}</span>
            </span>
            <h3 class="mt-3 text-2xl font-extrabold tracking-tight text-white sm:text-3xl">{{ __('site.schemes.banking') }}</h3>
            <p class="mx-auto mt-2 max-w-2xl text-sm leading-relaxed text-sky-100/85">{{ __('site.schemes.banking_text') }}</p>

            @php
                $bankPartners = [
                    ['name' => 'Bank of Ceylon (BOC)', 'logo' => 'bank-of-ceylon.jpg'],
                    ['name' => "People's Bank", 'logo' => 'peoples-bank.jpg'],
                    ['name' => 'National Savings Bank (NSB)', 'logo' => 'national-savings-bank.png'],
                    ['name' => 'Regional Development Bank (RDB)', 'logo' => 'regional-development-bank.jpg'],
                ];
            @endphp

            <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($bankPartners as $bank)
                    <div class="home-section-card flex min-h-36 flex-col items-center justify-center gap-3 rounded-2xl border border-white/15 bg-white/10 px-5 py-5 text-center text-sm font-bold text-white shadow-lg backdrop-blur-md hover:border-amber-300/40 hover:bg-white/15">
                        <img src="{{ asset('images/'.$bank['logo']) }}" alt="{{ $bank['name'] }} logo" width="80" height="80" loading="lazy" decoding="async" class="h-20 w-20 rounded-md border border-white/40 bg-white p-0.5 object-contain shadow-sm">
                        <span>{{ $bank['name'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

@endsection
