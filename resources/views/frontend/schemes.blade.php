@extends('layouts.frontend')

@section('title', __('site.titles.schemes'))

@section('content')
<!-- Page Header -->
<div class="wbb-page-hero relative overflow-hidden py-14 text-white lg:py-18">
    @include('frontend.partials.page-hero-bg')
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-amber-300/35 bg-amber-400/15 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-amber-200 backdrop-blur-xs">
                <i data-lucide="hand-heart" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                <span>{{ __('site.schemes.national_safety') }}</span>
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">{{ __('site.schemes.heading') }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-sky-100/90 sm:text-base">
                {{ __('site.schemes.summary') }}
            </p>
        </div>
    </div>
</div>

<!-- Schemes Grid -->
<section class="wbb-page-canvas border-b border-slate-200 py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto mb-12 max-w-2xl text-center">
            <span class="inline-flex items-center gap-2 rounded-full bg-white px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-teal-800 shadow-xs ring-1 ring-teal-200/80">
                <i data-lucide="layers" class="h-3.5 w-3.5" aria-hidden="true"></i>
                <span>{{ __('site.schemes.tiers') }}</span>
            </span>
            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">{{ __('site.schemes.classification') }}</h2>
            <p class="mt-2 text-sm text-slate-600">
                {{ __('site.schemes.tier_summary') }}
            </p>
        </div>

        @php
            $schemeCardThemes = [
                ['header' => 'from-[#06152d] via-[#003459] to-[#0d5e6d]', 'ring' => 'ring-blue-200/80', 'allowance' => 'text-wbb-900', 'btn' => 'bg-wbb-900 hover:bg-wbb-700 text-white'],
                ['header' => 'from-[#7c3b06] via-[#b85e0e] to-[#cd7213]', 'ring' => 'ring-amber-300/80', 'allowance' => 'text-[#8a4508]', 'btn' => 'bg-[#a64f06] hover:bg-[#7c3b06] text-white'],
                ['header' => 'from-teal-900 via-teal-700 to-cyan-700', 'ring' => 'ring-teal-200/80', 'allowance' => 'text-teal-800', 'btn' => 'bg-teal-700 hover:bg-teal-800 text-white'],
                ['header' => 'from-rose-900 via-rose-700 to-red-700', 'ring' => 'ring-rose-200/80', 'allowance' => 'text-rose-800', 'btn' => 'bg-rose-700 hover:bg-rose-800 text-white'],
                ['header' => 'from-emerald-900 via-emerald-700 to-green-700', 'ring' => 'ring-emerald-200/80', 'allowance' => 'text-emerald-800', 'btn' => 'bg-emerald-700 hover:bg-emerald-800 text-white'],
                ['header' => 'from-violet-900 via-violet-700 to-purple-700', 'ring' => 'ring-violet-200/80', 'allowance' => 'text-violet-800', 'btn' => 'bg-violet-700 hover:bg-violet-800 text-white'],
            ];
        @endphp

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($schemes as $scheme)
                @php
                    $cardTheme = $schemeCardThemes[$loop->index % count($schemeCardThemes)];
                @endphp
                <article class="home-section-card flex flex-col justify-between overflow-hidden rounded-3xl bg-white shadow-md ring-1 {{ $cardTheme['ring'] }} hover:shadow-2xl">
                    <div>
                        <div class="relative overflow-hidden bg-gradient-to-br {{ $cardTheme['header'] }} px-6 py-5 text-white">
                            <div class="pointer-events-none absolute -top-8 -right-8 h-28 w-28 rounded-full bg-white/15 blur-2xl" aria-hidden="true"></div>
                            <div class="relative mb-3 flex items-center justify-between gap-2">
                                <span class="rounded-full bg-white/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white ring-1 ring-white/30">
                                    {{ $scheme['badge'] }}
                                </span>
                                @if($scheme['duration'] !== '')
                                    <span class="text-[11px] font-medium text-white/85">{{ $scheme['duration'] }}</span>
                                @endif
                            </div>
                            <h3 class="relative text-lg font-extrabold leading-snug">
                                <a href="{{ $scheme['url'] }}" class="hover:underline">{{ $scheme['name'] }}</a>
                            </h3>
                            @if($scheme['allowance'] !== '')
                                <div class="relative mt-2 inline-flex rounded-full bg-amber-400 px-3 py-1 text-sm font-extrabold text-wbb-950 shadow-sm">{{ $scheme['allowance'] }}</div>
                            @endif
                        </div>

                        <div class="p-6">
                            <p class="text-sm leading-relaxed text-slate-600">
                                {{ $scheme['description'] }}
                            </p>

                            @if(!empty($scheme['tiers']))
                                <div class="mt-4 space-y-3">
                                    @foreach($scheme['tiers'] as $tier)
                                        <div class="rounded-2xl border border-slate-200/80 bg-gradient-to-r from-slate-50 to-blue-50/40 p-4">
                                            <h4 class="text-sm font-extrabold text-slate-900">{{ $tier['name'] }}</h4>
                                            <div class="mt-1 text-lg font-extrabold {{ $cardTheme['allowance'] }}">{{ $tier['allowance'] }}</div>
                                            <p class="mt-1.5 text-xs leading-relaxed text-slate-600">{{ $tier['description'] }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="mt-5 space-y-2 border-t border-slate-100 pt-4">
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-700">{{ __('site.schemes.key_criteria') }}</div>
                                    @foreach($scheme['indicators'] as $ind)
                                        <div class="flex items-start gap-2 text-xs text-slate-600">
                                            <i data-lucide="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600"></i>
                                            <span>{{ $ind }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 bg-slate-50/70 px-6 py-4 text-xs">
                        @if(empty($scheme['tiers']))
                            <span class="font-semibold text-slate-500">{{ __('site.schemes.monthly_credit') }}</span>
                        @endif
                        <a href="{{ $scheme['url'] }}" class="inline-flex items-center gap-1.5 rounded-full px-4 py-2 font-bold shadow-xs transition {{ $cardTheme['btn'] }}">
                            <span>{{ __('site.schemes.view_scheme') }}</span>
                            <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- The 22 Indicators Scoring Methodology -->
<section class="relative overflow-hidden border-b border-wbb-800 bg-gradient-to-br from-[#06152d] via-[#0a3150] to-[#0b4f5c] py-16 text-white">
    <div class="bg-pattern-light pointer-events-none absolute inset-0 opacity-30" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -top-20 -right-10 h-72 w-72 rounded-full bg-amber-400/20 blur-3xl" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto mb-12 max-w-3xl text-center">
            <span class="inline-flex items-center gap-2 rounded-full border border-teal-300/35 bg-teal-400/15 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-teal-200">
                <i data-lucide="badge-check" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                <span>{{ __('site.schemes.transparency') }}</span>
            </span>
            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-white sm:text-3xl">{{ __('site.schemes.indicators') }}</h2>
            <p class="mt-2 text-sm text-sky-100/85">
                {{ __('site.schemes.indicator_summary') }}
            </p>
        </div>

        @php
            $schemeDimensions = [
                ['icon' => 'house', 'title' => __('site.schemes.housing'), 'text' => __('site.schemes.housing_text'), 'color' => 'from-blue-500 to-indigo-500'],
                ['icon' => 'briefcase', 'title' => __('site.schemes.livelihood'), 'text' => __('site.schemes.livelihood_text'), 'color' => 'from-emerald-500 to-teal-500'],
                ['icon' => 'heart-pulse', 'title' => __('site.schemes.health'), 'text' => __('site.schemes.health_text'), 'color' => 'from-rose-500 to-pink-500'],
                ['icon' => 'accessibility', 'title' => __('site.schemes.disability'), 'text' => __('site.schemes.disability_text'), 'color' => 'from-cyan-500 to-sky-500'],
                ['icon' => 'graduation-cap', 'title' => __('site.schemes.demographics'), 'text' => __('site.schemes.demographics_text'), 'color' => 'from-violet-500 to-purple-500'],
                ['icon' => 'zap', 'title' => __('site.schemes.utilities'), 'text' => __('site.schemes.utilities_text'), 'color' => 'from-amber-400 to-[#cd7213]'],
            ];
        @endphp

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach($schemeDimensions as $dimension)
                <div class="home-section-card relative overflow-hidden rounded-2xl border border-white/15 bg-white/10 p-6 shadow-xl backdrop-blur-md hover:border-amber-300/40 hover:bg-white/15">
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r {{ $dimension['color'] }}" aria-hidden="true"></div>
                    <div class="mb-3 flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br {{ $dimension['color'] }} text-white shadow-lg">
                        <i data-lucide="{{ $dimension['icon'] }}" class="h-5 w-5" aria-hidden="true"></i>
                    </div>
                    <h4 class="mb-1.5 text-base font-bold text-white">{{ $dimension['title'] }}</h4>
                    <p class="text-xs leading-relaxed text-sky-100/80 sm:text-sm">{{ $dimension['text'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Direct Banking Partners Section -->
<section class="bg-gradient-to-r from-sky-50 via-white to-amber-50/70 py-14">
    <div class="mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">
        <span class="inline-flex items-center gap-2 rounded-full bg-white px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-wbb-800 shadow-xs ring-1 ring-blue-200/80">
            <i data-lucide="landmark" class="h-3.5 w-3.5 text-[#cd7213]" aria-hidden="true"></i>
            <span>{{ __('site.home.bank_transfers') }}</span>
        </span>
        <h3 class="mt-3 text-xl font-extrabold text-slate-900 sm:text-2xl">{{ __('site.schemes.banking') }}</h3>
        <p class="mx-auto mt-2 max-w-2xl text-sm text-slate-600">
            {{ __('site.schemes.banking_text') }}
        </p>
        <div class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="home-section-card flex items-center justify-center gap-2.5 rounded-2xl border border-amber-200 bg-white px-5 py-4 text-sm font-extrabold text-wbb-900 shadow-sm">
                <span class="h-2.5 w-2.5 rounded-full bg-gradient-to-br from-amber-400 to-[#cd7213]" aria-hidden="true"></span>
                <span>Bank of Ceylon (BOC)</span>
            </div>
            <div class="home-section-card flex items-center justify-center gap-2.5 rounded-2xl border border-rose-200 bg-white px-5 py-4 text-sm font-extrabold text-wbb-900 shadow-sm">
                <span class="h-2.5 w-2.5 rounded-full bg-gradient-to-br from-rose-500 to-red-600" aria-hidden="true"></span>
                <span>People's Bank</span>
            </div>
            <div class="home-section-card flex items-center justify-center gap-2.5 rounded-2xl border border-sky-200 bg-white px-5 py-4 text-sm font-extrabold text-wbb-900 shadow-sm">
                <span class="h-2.5 w-2.5 rounded-full bg-gradient-to-br from-sky-500 to-blue-600" aria-hidden="true"></span>
                <span>National Savings Bank (NSB)</span>
            </div>
            <div class="home-section-card flex items-center justify-center gap-2.5 rounded-2xl border border-emerald-200 bg-white px-5 py-4 text-sm font-extrabold text-wbb-900 shadow-sm">
                <span class="h-2.5 w-2.5 rounded-full bg-gradient-to-br from-emerald-500 to-teal-600" aria-hidden="true"></span>
                <span>Regional Development Bank (RDB)</span>
            </div>
        </div>
    </div>
</section>
@endsection
