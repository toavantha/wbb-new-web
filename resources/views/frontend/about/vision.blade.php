@extends('layouts.frontend')

@section('title', __('site.titles.vision'))

@section('content')
<div class="relative isolate">
    <video
        data-background-video
        data-video-src="{{ asset('images/'.rawurlencode('WBB LOGO FINAL.mp4')) }}"
        class="pointer-events-none fixed inset-0 -z-10 h-screen w-full object-contain opacity-50"
        autoplay
        muted
        loop
        playsinline
        preload="none"
        hidden
        aria-hidden="true"
    ></video>

<div class="border-b border-slate-800 bg-gradient-to-r from-wbb-gradient-edge/80 via-wbb-gradient-mid/80 to-wbb-gradient-edge/80 py-12 text-white lg:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-3 inline-flex items-center rounded-full border border-amber-400/30 bg-amber-400/15 px-3 py-1 text-xs font-bold tracking-widest text-amber-300 uppercase">{{ $aboutPage->text('profile') }}</span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">{{ __('site.nav.vision') }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-slate-200 sm:text-base">{{ $aboutPage->text('summary') }}</p>
            @include('frontend.partials.about-subnav')
        </div>
    </div>
</div>

<section class="border-b border-slate-200 py-14">
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-6 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xl sm:p-8">
            <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 font-bold text-amber-600">
                <i data-lucide="eye" class="h-5 w-5"></i>
            </div>
            <span class="text-xs font-bold tracking-widest text-amber-600 uppercase">{{ $aboutPage->text('vision_label') }}</span>
            <h2 class="mt-1 mb-2 text-lg font-bold text-slate-900">{{ $aboutPage->text('vision_title') }}</h2>
            <p class="text-sm leading-relaxed text-slate-700 italic">“{{ $aboutPage->text('vision_text') }}”</p>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xl sm:p-8">
            <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 font-bold text-wbb-700">
                <i data-lucide="target" class="h-5 w-5"></i>
            </div>
            <span class="text-xs font-bold tracking-widest text-wbb-700 uppercase">{{ $aboutPage->text('mission_label') }}</span>
            <h2 class="mt-1 mb-2 text-lg font-bold text-slate-900">{{ $aboutPage->text('mission_title') }}</h2>
            <p class="text-sm leading-relaxed text-slate-700">{{ $aboutPage->text('mission_text') }}</p>
        </article>
    </div>
</section>

<section class="py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <span class="text-xs font-bold tracking-widest text-wbb-700 uppercase">{{ $aboutPage->text('objectives_label') }}</span>
            <h2 class="mt-1 text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ $aboutPage->text('objectives_intro') }}</h2>
        </div>
        <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-3">
            <article class="rounded-2xl border border-slate-200 bg-white p-6">
                <h3 class="text-base font-bold text-slate-900">{{ $aboutPage->text('registry_title') }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $aboutPage->text('registry_text') }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-6">
                <h3 class="text-base font-bold text-slate-900">{{ $aboutPage->text('criteria_title') }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $aboutPage->text('criteria_text') }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-6">
                <h3 class="text-base font-bold text-slate-900">{{ $aboutPage->text('appeals_title') }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $aboutPage->text('appeals_text') }}</p>
            </article>
        </div>
    </div>
</section>
</div>
@endsection
