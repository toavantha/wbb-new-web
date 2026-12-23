@extends('layouts.frontend')

@section('title', __('site.titles.newsletters'))

@section('content')
<div class="wbb-page-hero relative overflow-hidden py-14 text-white lg:py-16">
    @include('frontend.partials.page-hero-bg')
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-amber-300/35 bg-amber-400/15 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-amber-200 backdrop-blur-xs">
                <i data-lucide="mail-open" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                <span>{{ __('site.nav.media') }}</span>
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">{{ __('site.newsletters.heading') }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-sky-100/90 sm:text-base">{{ __('site.newsletters.summary') }}</p>
        </div>
    </div>
</div>

<section class="wbb-page-canvas min-h-[600px] py-14">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        @if($newsletters->count() > 0)
            <div class="space-y-6">
                @foreach($newsletters as $newsletter)
                    <article id="newsletter-{{ $newsletter->id }}" class="home-section-card relative overflow-hidden rounded-3xl border border-indigo-200/70 bg-white p-6 pl-8 shadow-md hover:border-indigo-400 hover:shadow-xl sm:p-8 sm:pl-9">
                        <div class="absolute inset-y-0 left-0 w-1.5 bg-gradient-to-b from-indigo-600 via-teal-500 to-amber-400" aria-hidden="true"></div>
                        <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                            <div class="space-y-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-3 py-1 text-xs font-extrabold text-indigo-800">
                                        <i data-lucide="calendar" class="h-3.5 w-3.5"></i>
                                        <span>{{ $newsletter->published_date->format('d/m/Y') }}</span>
                                    </span>
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ __('site.newsletters.date') }}</span>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ __('site.newsletters.title') }}</p>
                                    <h2 class="mt-1 text-xl font-extrabold text-slate-900">{{ $newsletter->localized('title') }}</h2>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ __('site.newsletters.description') }}</p>
                                    <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $newsletter->localized('description') }}</p>
                                </div>
                            </div>
                            <a href="{{ route('newsletters.download', ['newsletter' => $newsletter, 'locale' => app()->getLocale()]) }}" class="inline-flex shrink-0 items-center gap-2 self-start rounded-full bg-gradient-to-r from-wbb-900 to-teal-700 px-5 py-2.5 text-xs font-bold text-white shadow-md transition hover:brightness-110">
                                <i data-lucide="download" class="h-4 w-4 text-amber-300"></i>
                                <span>{{ __('site.newsletters.download') }}</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($newsletters->hasPages())
                <div class="mt-8">{{ $newsletters->links() }}</div>
            @endif
        @else
            <div class="rounded-3xl border border-dashed border-indigo-200 bg-white/90 p-12 text-center shadow-sm">
                <span class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-100 to-sky-100 text-indigo-700">
                    <i data-lucide="newspaper" class="h-7 w-7"></i>
                </span>
                <h2 class="text-lg font-extrabold text-slate-900">{{ __('site.newsletters.empty') }}</h2>
                <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">{{ __('site.newsletters.empty_text') }}</p>
            </div>
        @endif
    </div>
</section>
@endsection
