@extends('layouts.frontend')

@section('title', __('site.search.title'))

@section('content')
    <section class="wbb-page-hero relative overflow-hidden py-14 text-white">
        @include('frontend.partials.page-hero-bg')
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-amber-300/35 bg-amber-400/15 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-amber-200 backdrop-blur-xs">
                <i data-lucide="search" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                <span>{{ __('site.nav.search') }}</span>
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">{{ __('site.search.title') }}</h1>
            <p class="mt-3 max-w-3xl text-sm leading-relaxed text-sky-100/90 sm:text-base">
                {{ __('site.search.description') }}
            </p>
        </div>
    </section>

    <section class="wbb-page-canvas min-h-[500px] py-12 sm:py-14">
        <div class="mx-auto max-w-4xl space-y-8 px-4 sm:px-6 lg:px-8">
            <form action="{{ route('search') }}" method="GET"
                class="flex flex-col gap-3 rounded-3xl border border-blue-200/80 bg-white p-4 shadow-lg sm:flex-row sm:p-5">
                <label class="sr-only" for="global-search">{{ __('site.search.input_label') }}</label>
                <div class="relative min-w-0 grow">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <i data-lucide="search" class="h-4 w-4"></i>
                    </span>
                    <input
                        id="global-search"
                        name="q"
                        type="search"
                        value="{{ old('q', $query) }}"
                        maxlength="191"
                        placeholder="{{ __('site.search.placeholder') }}"
                        class="w-full rounded-full border border-slate-300 bg-slate-50 py-3 pr-4 pl-11 text-sm text-slate-900 transition focus:border-wbb-600 focus:bg-white focus:outline-hidden focus:ring-2 focus:ring-wbb-600"
                    >
                </div>
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-wbb-900 to-teal-700 px-7 py-3 text-sm font-extrabold text-white shadow-md transition hover:brightness-110 focus:outline-hidden focus:ring-2 focus:ring-wbb-600 focus:ring-offset-2">
                    <i data-lucide="search" class="h-4 w-4 text-amber-300"></i>
                    {{ __('site.search.submit') }}
                </button>
                @error('q')
                    <p class="text-sm font-semibold text-rose-700 sm:basis-full">{{ $message }}</p>
                @enderror
            </form>

            @if($query !== '')
                <div aria-live="polite" class="flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-teal-200/70 bg-white/90 px-5 py-3.5 shadow-xs">
                    <h2 class="text-base font-extrabold text-slate-900 sm:text-lg">
                        {{ __('site.search.results_for', ['query' => $query]) }}
                    </h2>
                    <span class="rounded-full bg-teal-50 px-3 py-1 text-xs font-bold text-teal-800">
                        {{ __('site.search.results_count', ['count' => $results->total()]) }}
                    </span>
                </div>

                @if($results->count() > 0)
                    <div class="space-y-4">
                        @foreach($results as $result)
                            <article class="home-section-card relative overflow-hidden rounded-3xl border border-slate-200/90 bg-white p-5 pl-7 shadow-sm hover:border-blue-300 hover:shadow-lg sm:p-6 sm:pl-8">
                                <div class="absolute inset-y-0 left-0 w-1.5 bg-gradient-to-b from-wbb-800 via-teal-500 to-amber-400" aria-hidden="true"></div>
                                <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
                                    <span class="rounded-full bg-blue-100 px-3 py-0.5 text-wbb-800">
                                        {{ __('site.search.types.'.$result['type']) }}
                                    </span>
                                    @if($result['locale'])
                                        <span class="rounded-full bg-amber-100 px-3 py-0.5 text-[#7c3b06]">
                                            {{ __('site.search.languages.'.$result['locale']) }}
                                        </span>
                                    @endif
                                </div>
                                <h3 class="mt-3 text-lg font-extrabold text-slate-900">
                                    <a href="{{ $result['url'] }}" class="transition hover:text-wbb-700">
                                        {{ $result['title'] }}
                                    </a>
                                </h3>
                                @if($result['excerpt'] !== '')
                                    <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600">
                                        {{ $result['excerpt'] }}
                                    </p>
                                @endif
                                <a href="{{ $result['url'] }}"
                                    class="mt-4 inline-flex items-center gap-1.5 text-xs font-extrabold text-wbb-700 transition hover:text-teal-700">
                                    {{ __('site.search.open_result') }}
                                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                                </a>
                            </article>
                        @endforeach
                    </div>

                    @if($results->hasPages())
                        <div>{{ $results->links() }}</div>
                    @endif
                @else
                    <div class="rounded-3xl border border-dashed border-slate-300 bg-white/90 px-6 py-12 text-center shadow-sm">
                        <span class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
                            <i data-lucide="search-x" class="h-7 w-7"></i>
                        </span>
                        <p class="mt-2 text-sm font-medium text-slate-600">{{ __('site.search.no_results') }}</p>
                    </div>
                @endif
            @else
                <div class="rounded-3xl border border-dashed border-blue-200 bg-white/90 p-10 text-center shadow-sm">
                    <span class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-100 to-teal-100 text-wbb-800">
                        <i data-lucide="search" class="h-7 w-7"></i>
                    </span>
                    <p class="text-sm font-medium text-slate-600">
                        {{ __('site.search.enter_query') }}
                    </p>
                </div>
            @endif
        </div>
    </section>
@endsection
