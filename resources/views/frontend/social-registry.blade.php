@extends('layouts.frontend')

@section('title', __('site.titles.social_registry'))

@section('content')
<div class="wbb-page-hero relative overflow-hidden py-14 text-white lg:py-18">
    @include('frontend.partials.page-hero-bg')
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-amber-300/35 bg-amber-400/15 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-amber-200 backdrop-blur-xs">
                <i data-lucide="database" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                <span>{{ __('site.nav.citizen_services') }}</span>
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">{{ __('site.social_registry_page.heading') }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-sky-100/90 sm:text-base">{{ __('site.social_registry_page.summary') }}</p>
            <a href="https://eservices.wbb.gov.lk/aswesuma/2025" target="_blank" rel="noopener noreferrer"
                class="mt-6 inline-flex items-center gap-2 rounded-full bg-amber-400 px-6 py-3 text-sm font-extrabold text-wbb-950 shadow-lg shadow-amber-500/25 transition hover:bg-amber-300">
                {{ __('site.social_registry_page.go_to_registry') }}
                <i data-lucide="external-link" class="h-4 w-4"></i>
            </a>
        </div>
    </div>
</div>

<section class="wbb-page-canvas min-h-[600px] py-14">
    <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-[17rem_1fr] lg:px-8">
        <nav aria-label="{{ __('site.social_registry_page.heading') }}" class="h-max overflow-hidden rounded-3xl border border-indigo-200/70 bg-white p-5 shadow-lg lg:sticky lg:top-28">
            <a href="https://eservices.wbb.gov.lk/aswesuma/2025" target="_blank" rel="noopener noreferrer"
                class="mb-4 flex items-center justify-between gap-2 rounded-2xl bg-gradient-to-r from-amber-400 to-[#cd7213] px-4 py-3 text-sm font-extrabold text-wbb-950 shadow-md transition hover:brightness-105">
                <span>{{ __('site.social_registry_page.go_to_registry') }}</span>
                <i data-lucide="external-link" class="h-4 w-4 shrink-0"></i>
            </a>
            <div class="space-y-1">
                <a href="#social-protection" class="block rounded-xl px-3 py-2 text-sm font-bold text-slate-700 transition hover:bg-teal-50 hover:text-teal-800">{{ __('site.nav.social_protection') }}</a>
                <a href="#what-is-a-social-registry" class="block rounded-xl px-3 py-2 text-sm font-bold text-slate-700 transition hover:bg-indigo-50 hover:text-indigo-800">{{ __('site.nav.what_is_social_registry') }}</a>
                <a href="#scope-and-coverage" class="block rounded-xl py-2 pr-3 pl-6 text-sm text-slate-600 transition hover:bg-sky-50 hover:text-wbb-800">{{ __('site.nav.scope_and_coverage') }}</a>
                <a href="#inclusion-criteria" class="block rounded-xl px-3 py-2 text-sm font-bold text-slate-700 transition hover:bg-amber-50 hover:text-[#7c3b06]">{{ __('site.nav.inclusion_criteria') }}</a>
            </div>
        </nav>

        <div class="space-y-8">
            <article id="social-protection" class="relative scroll-mt-28 overflow-hidden rounded-3xl border border-teal-200/80 bg-white p-7 shadow-lg sm:p-9">
                <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-teal-600 via-cyan-500 to-emerald-500" aria-hidden="true"></div>
                <div class="mb-4 flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-600 to-cyan-600 text-white shadow-md">
                        <i data-lucide="shield-check" class="h-5 w-5" aria-hidden="true"></i>
                    </span>
                    <h2 class="text-2xl font-extrabold text-slate-900">{{ __('site.social_registry_page.social_protection_title') }}</h2>
                </div>
                <p class="text-sm leading-relaxed text-slate-700 sm:text-base">{{ __('site.social_registry_page.social_protection_body') }}</p>
            </article>

            <article id="what-is-a-social-registry" class="relative scroll-mt-28 overflow-hidden rounded-3xl border border-indigo-200/80 bg-white p-7 shadow-lg sm:p-9">
                <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-wbb-900 via-indigo-600 to-violet-500" aria-hidden="true"></div>
                <div class="mb-4 flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-600 text-white shadow-md">
                        <i data-lucide="database" class="h-5 w-5" aria-hidden="true"></i>
                    </span>
                    <h2 class="text-2xl font-extrabold text-slate-900">{{ __('site.social_registry_page.what_title') }}</h2>
                </div>
                <p class="text-sm leading-relaxed text-slate-700 sm:text-base">{{ __('site.social_registry_page.what_body') }}</p>

                <div id="scope-and-coverage" class="mt-8 scroll-mt-28 rounded-2xl border border-sky-200/70 bg-gradient-to-r from-sky-50/90 to-teal-50/60 p-6">
                    <h3 class="text-xl font-extrabold text-slate-900">{{ __('site.social_registry_page.scope_title') }}</h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-slate-700 sm:text-base">{{ __('site.social_registry_page.scope_body') }}</p>
                </div>
            </article>

            <article id="inclusion-criteria" class="relative scroll-mt-28 overflow-hidden rounded-3xl border border-amber-200/80 bg-white p-7 shadow-lg sm:p-9">
                <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-amber-400 via-[#cd7213] to-rose-500" aria-hidden="true"></div>
                <span class="inline-flex items-center gap-2 rounded-full bg-amber-100 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-[#7c3b06]">
                    <i data-lucide="badge-check" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    <span>{{ __('site.social_registry_page.framework_title') }}</span>
                </span>
                <h2 class="mt-3 text-2xl font-extrabold text-slate-900">{{ __('site.social_registry_page.inclusion_title') }}</h2>
                <h3 class="mt-2 text-lg font-bold text-wbb-800">{{ __('site.social_registry_page.framework_heading') }}</h3>
                <p class="mt-3 text-sm leading-relaxed text-slate-700 sm:text-base">{{ __('site.social_registry_page.framework_intro') }}</p>

                @php
                    $dimColors = [
                        'border-blue-200/80 from-blue-50/70 to-indigo-50/40',
                        'border-emerald-200/80 from-emerald-50/70 to-teal-50/40',
                        'border-rose-200/80 from-rose-50/70 to-pink-50/40',
                        'border-cyan-200/80 from-cyan-50/70 to-sky-50/40',
                        'border-violet-200/80 from-violet-50/70 to-purple-50/40',
                        'border-amber-200/80 from-amber-50/70 to-orange-50/40',
                    ];
                @endphp

                <ol class="mt-6 space-y-4">
                    @foreach(__('site.social_registry_page.dimensions') as $dimension)
                        @php($dimStyle = $dimColors[$loop->index % count($dimColors)])
                        <li class="rounded-2xl border bg-gradient-to-br {{ $dimStyle }} p-5 shadow-xs">
                            <h4 class="text-base font-extrabold text-slate-900">{{ $dimension['title'] }}</h4>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-700">{{ $dimension['text'] }}</p>
                            <ul class="mt-3 grid gap-2 sm:grid-cols-2">
                                @foreach($dimension['indicators'] as $indicator)
                                    <li class="flex items-start gap-2 rounded-xl bg-white/80 px-3 py-2 text-sm text-slate-800 shadow-xs">
                                        <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600"></i>
                                        <span>{{ $indicator }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @endforeach
                </ol>
            </article>
        </div>
    </div>
</section>
@endsection
