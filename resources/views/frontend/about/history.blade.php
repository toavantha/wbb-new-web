@extends('layouts.frontend')

@section('title', __('site.titles.history'))

@section('content')
<div class="border-b border-slate-800 bg-gradient-to-r from-wbb-gradient-edge via-wbb-gradient-mid to-wbb-gradient-edge py-12 text-white lg:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-3 inline-flex items-center rounded-full border border-amber-400/30 bg-amber-400/15 px-3 py-1 text-xs font-bold tracking-widest text-amber-300 uppercase">{{ $aboutPage->text('authority') }}</span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">{{ __('site.nav.history') }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-slate-200 sm:text-base">{{ $aboutPage->text('summary') }}</p>
            @include('frontend.partials.about-subnav')
        </div>
    </div>
</div>

<section class="bg-white py-14">
    <div class="mx-auto max-w-3xl space-y-8 px-4 sm:px-6 lg:px-8">
        <div class="space-y-3">
            <h2 class="text-lg font-bold text-slate-900">{{ __('site.about.history_heading') }}</h2>
            <p class="text-sm leading-relaxed text-justify text-slate-700">{{ $aboutPage->text('history') }}</p>
        </div>
        <div class="space-y-3">
            <h2 class="text-lg font-bold text-slate-900">{{ __('site.about.mandate_heading') }}</h2>
            <p class="text-sm leading-relaxed text-justify text-slate-700">{{ $aboutPage->text('mandate') }}</p>
        </div>
    </div>
</section>
@endsection
