@extends('layouts.frontend')

@section('title', __('site.titles.history'))

@section('content')
<div class="wbb-page-hero relative overflow-hidden py-14 text-white lg:py-18">
    @include('frontend.partials.page-hero-bg')
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-amber-300/35 bg-amber-400/15 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-amber-200 backdrop-blur-xs">
                <i data-lucide="landmark" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                <span>{{ $aboutPage->text('authority') }}</span>
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">{{ __('site.nav.history') }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-sky-100/90 sm:text-base">{{ $aboutPage->text('summary') }}</p>
            @include('frontend.partials.about-subnav')
        </div>
    </div>
</div>

<section class="wbb-page-canvas py-16">
    <div class="mx-auto max-w-5xl space-y-8 px-4 sm:px-6 lg:px-8">
        <article class="home-section-card relative overflow-hidden rounded-3xl border border-blue-200/80 bg-white p-7 shadow-lg sm:p-10">
            <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-wbb-900 via-blue-600 to-teal-500" aria-hidden="true"></div>
            <div class="mb-5 flex items-center gap-4">
                <span class="flex h-13 w-13 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-wbb-800 to-teal-600 text-white shadow-lg shadow-blue-700/20">
                    <i data-lucide="scroll-text" class="h-6 w-6" aria-hidden="true"></i>
                </span>
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-teal-700">{{ $aboutPage->text('authority') }}</span>
                    <h2 class="text-xl font-extrabold text-slate-900 sm:text-2xl">{{ __('site.about.history_heading') }}</h2>
                </div>
            </div>
            <p class="text-justify text-sm leading-relaxed text-slate-700 sm:text-base">{{ $aboutPage->text('history') }}</p>
        </article>

        <article class="home-section-card relative overflow-hidden rounded-3xl border border-amber-200/80 bg-gradient-to-br from-amber-50/80 via-white to-orange-50/50 p-7 shadow-lg sm:p-10">
            <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-[#8a4508] via-amber-400 to-[#cd7213]" aria-hidden="true"></div>
            <div class="mb-5 flex items-center gap-4">
                <span class="flex h-13 w-13 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-400 to-[#cd7213] text-white shadow-lg shadow-amber-500/25">
                    <i data-lucide="shield-check" class="h-6 w-6" aria-hidden="true"></i>
                </span>
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-[#7c3b06]">{{ __('site.about.government') }}</span>
                    <h2 class="text-xl font-extrabold text-slate-900 sm:text-2xl">{{ __('site.about.mandate_heading') }}</h2>
                </div>
            </div>
            <p class="text-justify text-sm leading-relaxed text-slate-700 sm:text-base">{{ $aboutPage->text('mandate') }}</p>
        </article>
    </div>
</section>
@endsection
