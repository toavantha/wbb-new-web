@extends('layouts.frontend')

@section('title', $scheme['name'].' | '.__('site.home.board_name'))

@section('content')
<div class="wbb-page-hero relative overflow-hidden py-14 text-white lg:py-16">
    @include('frontend.partials.page-hero-bg')
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <a href="{{ route('schemes') }}" class="mb-4 inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-3.5 py-1.5 text-xs font-bold text-amber-200 transition hover:bg-white/20">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
            <span>{{ __('site.schemes.back') }}</span>
        </a>
        <div class="max-w-3xl">
            <span class="inline-flex items-center rounded-full bg-amber-400 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-wbb-950 shadow-sm">
                {{ $scheme['badge'] }}
            </span>
            <h1 class="mt-3 text-2xl font-extrabold leading-tight tracking-tight text-white sm:text-3xl lg:text-4xl">
                {{ $scheme['name'] }}
            </h1>
            <p class="mt-3 text-sm leading-relaxed text-sky-100/90 sm:text-base">{{ $scheme['description'] }}</p>
        </div>
    </div>
</div>

<section class="wbb-page-canvas py-14">
    <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
        @if($scheme['monthly_allowance'] > 0)
            <article class="relative overflow-hidden rounded-3xl border border-blue-200/80 bg-white p-6 shadow-lg sm:p-10">
                <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-wbb-900 via-teal-500 to-amber-400" aria-hidden="true"></div>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-[#7c3b06]">
                        {{ $scheme['badge'] }}
                    </span>
                    <span class="text-xs font-semibold text-slate-500">{{ $scheme['duration'] }}</span>
                </div>
                <h2 class="mt-3 text-2xl font-extrabold text-slate-900">{{ $scheme['name'] }}</h2>
                <div class="mt-2 inline-flex rounded-full bg-gradient-to-r from-wbb-900 to-teal-700 px-4 py-1.5 text-xl font-extrabold text-white shadow-sm">{{ $scheme['allowance'] }}</div>
                <p class="mt-4 text-sm leading-relaxed text-slate-700 sm:text-base">{{ $scheme['description'] }}</p>
                <div class="mt-6 space-y-3 border-t border-slate-100 pt-5">
                    <h3 class="text-xs font-extrabold uppercase tracking-widest text-teal-800">{{ __('site.schemes.key_criteria') }}</h3>
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        @foreach($scheme['indicators'] as $indicator)
                            <div class="flex items-start gap-2.5 rounded-xl border border-emerald-200/70 bg-emerald-50/50 px-3.5 py-2.5 text-sm text-slate-800">
                                <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600"></i>
                                <span>{{ $indicator }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </article>
        @endif

        @php
            $tierBars = [
                'from-rose-600 via-rose-500 to-amber-500',
                'from-amber-500 via-[#cd7213] to-orange-600',
                'from-teal-600 via-cyan-500 to-sky-600',
                'from-emerald-600 via-teal-500 to-green-600',
            ];
            $tierPills = [
                'bg-rose-100 text-rose-800',
                'bg-amber-100 text-[#7c3b06]',
                'bg-teal-100 text-teal-800',
                'bg-emerald-100 text-emerald-800',
            ];
        @endphp

        @foreach($tiers as $tier)
            @php
                $bar = $tierBars[$loop->index % count($tierBars)];
                $pill = $tierPills[$loop->index % count($tierPills)];
            @endphp
            <article id="{{ $tier['slug'] }}" class="home-section-card relative scroll-mt-28 overflow-hidden rounded-3xl border border-slate-200/90 bg-white p-6 shadow-md hover:shadow-xl sm:p-10">
                <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r {{ $bar }}" aria-hidden="true"></div>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="inline-flex items-center rounded-full px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider {{ $pill }}">
                        {{ $tier['badge'] }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                        <i data-lucide="clock-3" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        <span>{{ $tier['duration'] }}</span>
                    </span>
                </div>
                <h2 class="mt-3 text-2xl font-extrabold text-slate-900">{{ $tier['name'] }}</h2>
                <div class="mt-2.5 inline-flex rounded-full bg-gradient-to-r {{ $bar }} px-4 py-1.5 text-xl font-extrabold text-white shadow-sm">{{ $tier['allowance'] }}</div>
                <p class="mt-4 text-sm leading-relaxed text-slate-700 sm:text-base">{{ $tier['description'] }}</p>
                <div class="mt-6 space-y-3 border-t border-slate-100 pt-5">
                    <h3 class="text-xs font-extrabold uppercase tracking-widest text-slate-700">{{ __('site.schemes.key_criteria') }}</h3>
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        @foreach($tier['indicators'] as $indicator)
                            <div class="flex items-start gap-2.5 rounded-xl border border-slate-200/70 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800">
                                <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600"></i>
                                <span>{{ $indicator }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endsection
