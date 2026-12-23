@extends('layouts.frontend')

@section('title', $legalPage->localized('title').' | '.__('site.home.board_name'))

@section('content')
<div class="wbb-page-hero relative overflow-hidden py-14 text-white lg:py-16">
    @include('frontend.partials.page-hero-bg')
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-amber-300/35 bg-amber-400/15 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-amber-200 backdrop-blur-xs">
                <i data-lucide="shield-check" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                <span>{{ __('site.footer.legal') }}</span>
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">{{ $legalPage->localized('title') }}</h1>
        </div>
    </div>
</div>

<section class="wbb-page-canvas py-14">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <article class="relative overflow-hidden rounded-3xl border border-blue-200/80 bg-white p-7 shadow-lg sm:p-10">
            <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-wbb-900 via-teal-500 to-amber-400" aria-hidden="true"></div>
            <div class="whitespace-pre-line text-sm leading-relaxed text-slate-700 sm:text-base">{{ $legalPage->localized('body') }}</div>
        </article>
    </div>
</section>
@endsection
