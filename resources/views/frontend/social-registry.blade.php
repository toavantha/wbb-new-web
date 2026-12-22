@extends('layouts.frontend')

@section('title', __('site.titles.social_registry'))

@section('content')
<div class="border-b border-slate-800 bg-gradient-to-r from-wbb-gradient-edge via-wbb-gradient-mid to-wbb-gradient-edge py-12 text-white lg:py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-3 inline-flex items-center rounded-full border border-amber-400/30 bg-amber-400/15 px-3 py-1 text-xs font-bold uppercase tracking-widest text-amber-300">{{ __('site.nav.citizen_services') }}</span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">{{ __('site.social_registry_page.heading') }}</h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-200 sm:text-base">{{ __('site.social_registry_page.summary') }}</p>
            <a href="https://eservices.wbb.gov.lk/aswesuma/2025" target="_blank" rel="noopener noreferrer"
                class="mt-6 inline-flex items-center gap-2 rounded-lg bg-amber-500 px-5 py-3 text-sm font-bold text-slate-950 transition hover:bg-amber-400">
                {{ __('site.social_registry_page.go_to_registry') }}
                <i data-lucide="external-link" class="h-4 w-4"></i>
            </a>
        </div>
    </div>
</div>

<section class="min-h-[600px] bg-slate-50 py-12">
    <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-[16rem_1fr] lg:px-8">
        <nav aria-label="{{ __('site.social_registry_page.heading') }}" class="h-max rounded-2xl border border-slate-200 bg-white p-4 shadow-xs lg:sticky lg:top-28">
            <a href="https://eservices.wbb.gov.lk/aswesuma/2025" target="_blank" rel="noopener noreferrer"
                class="mb-3 flex items-center justify-between gap-2 rounded-lg bg-amber-500 px-3 py-2.5 text-sm font-bold text-slate-950 transition hover:bg-amber-400">
                <span>{{ __('site.social_registry_page.go_to_registry') }}</span>
                <i data-lucide="external-link" class="h-4 w-4 shrink-0"></i>
            </a>
            <a href="#social-protection" class="block rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-wbb-800">{{ __('site.nav.social_protection') }}</a>
            <a href="#what-is-a-social-registry" class="block rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-wbb-800">{{ __('site.nav.what_is_social_registry') }}</a>
            <a href="#scope-and-coverage" class="block rounded-lg py-2 pr-3 pl-6 text-sm text-slate-600 hover:bg-slate-50 hover:text-wbb-800">{{ __('site.nav.scope_and_coverage') }}</a>
            <a href="#inclusion-criteria" class="block rounded-lg py-2 pr-3 pl-6 text-sm text-slate-600 hover:bg-slate-50 hover:text-wbb-800">{{ __('site.nav.inclusion_criteria') }}</a>
        </nav>

        <div class="space-y-8">
            <article id="social-protection" class="scroll-mt-28 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
                <h2 class="text-2xl font-extrabold text-slate-900">{{ __('site.social_registry_page.social_protection_title') }}</h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-700">{{ __('site.social_registry_page.social_protection_body') }}</p>
            </article>

            <article id="what-is-a-social-registry" class="scroll-mt-28 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
                <h2 class="text-2xl font-extrabold text-slate-900">{{ __('site.social_registry_page.what_title') }}</h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-700">{{ __('site.social_registry_page.what_body') }}</p>

                <div id="scope-and-coverage" class="scroll-mt-28 mt-8 border-t border-slate-100 pt-8">
                    <h3 class="text-xl font-bold text-slate-900">{{ __('site.social_registry_page.scope_title') }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-slate-700">{{ __('site.social_registry_page.scope_body') }}</p>
                </div>
            </article>

            <article id="inclusion-criteria" class="scroll-mt-28 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
                <p class="text-xs font-bold uppercase tracking-widest text-wbb-700">{{ __('site.social_registry_page.framework_title') }}</p>
                <h2 class="mt-2 text-2xl font-extrabold text-slate-900">{{ __('site.social_registry_page.inclusion_title') }}</h2>
                <h3 class="mt-4 text-lg font-bold text-slate-900">{{ __('site.social_registry_page.framework_heading') }}</h3>
                <p class="mt-3 text-sm leading-relaxed text-slate-700">{{ __('site.social_registry_page.framework_intro') }}</p>

                <ol class="mt-6 space-y-4">
                    @foreach(__('site.social_registry_page.dimensions') as $dimension)
                        <li class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <h4 class="text-base font-bold text-slate-900">{{ $dimension['title'] }}</h4>
                            <p class="mt-2 text-sm leading-relaxed text-slate-700">{{ $dimension['text'] }}</p>
                            <ul class="mt-3 grid gap-2 sm:grid-cols-2">
                                @foreach($dimension['indicators'] as $indicator)
                                    <li class="flex items-start gap-2 text-sm text-slate-700">
                                        <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-amber-600"></i>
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
