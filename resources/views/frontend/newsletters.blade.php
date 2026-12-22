@extends('layouts.frontend')

@section('title', __('site.titles.newsletters'))

@section('content')
<div class="border-b border-slate-800 bg-gradient-to-r from-wbb-gradient-edge via-wbb-gradient-mid to-wbb-gradient-edge py-12 text-white lg:py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-3 inline-flex items-center rounded-full border border-amber-400/30 bg-amber-400/15 px-3 py-1 text-xs font-bold uppercase tracking-widest text-amber-300">{{ __('site.nav.media') }}</span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">{{ __('site.newsletters.heading') }}</h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-200 sm:text-base">{{ __('site.newsletters.summary') }}</p>
        </div>
    </div>
</div>

<section class="min-h-[600px] bg-slate-50 py-12">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        @if($newsletters->count() > 0)
            <div class="space-y-6">
                @foreach($newsletters as $newsletter)
                    <article id="newsletter-{{ $newsletter->id }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
                        <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                            <div class="space-y-4">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700">{{ __('site.newsletters.date') }}</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-800">{{ $newsletter->published_date->format('d/m/Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">{{ __('site.newsletters.title') }}</p>
                                    <h2 class="mt-1 text-xl font-bold text-slate-900">{{ $newsletter->localized('title') }}</h2>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">{{ __('site.newsletters.description') }}</p>
                                    <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $newsletter->localized('description') }}</p>
                                </div>
                            </div>
                            <a href="{{ route('newsletters.download', ['newsletter' => $newsletter, 'locale' => app()->getLocale()]) }}" class="inline-flex shrink-0 items-center gap-1.5 self-start rounded-lg bg-wbb-800 px-4 py-2 text-xs font-bold text-white transition hover:bg-wbb-700">
                                <i data-lucide="download" class="h-3.5 w-3.5"></i>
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
            <div class="rounded-2xl border border-slate-200 bg-white p-12 text-center shadow-xs">
                <i data-lucide="newspaper" class="mx-auto mb-3 h-12 w-12 text-slate-400"></i>
                <h2 class="text-lg font-bold text-slate-900">{{ __('site.newsletters.empty') }}</h2>
                <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">{{ __('site.newsletters.empty_text') }}</p>
            </div>
        @endif
    </div>
</section>
@endsection
