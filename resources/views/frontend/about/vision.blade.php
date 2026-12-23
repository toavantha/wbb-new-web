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

    <div class="wbb-page-hero--translucent relative overflow-hidden py-14 text-white lg:py-18">
        @include('frontend.partials.page-hero-bg')
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-amber-300/35 bg-amber-400/15 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-amber-200 backdrop-blur-xs">
                    <i data-lucide="compass" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                    <span>{{ $aboutPage->text('profile') }}</span>
                </span>
                <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">{{ __('site.nav.vision') }}</h1>
                <p class="mt-3 text-sm leading-relaxed text-sky-100/90 sm:text-base">{{ $aboutPage->text('summary') }}</p>
                @include('frontend.partials.about-subnav')
            </div>
        </div>
    </div>

    <section class="border-b border-slate-200/80 bg-white/80 py-16 backdrop-blur-[2px]">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-7 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
            <article class="home-section-card relative overflow-hidden rounded-3xl border border-amber-200/80 bg-gradient-to-br from-amber-50/90 via-white to-orange-50/60 p-7 shadow-lg sm:p-9">
                <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-[#8a4508] via-amber-400 to-[#cd7213]" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -top-10 -right-10 h-32 w-32 rounded-full bg-amber-300/25 blur-2xl" aria-hidden="true"></div>
                <div class="relative mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-400 to-[#cd7213] text-white shadow-lg shadow-amber-500/25">
                    <i data-lucide="eye" class="h-7 w-7" aria-hidden="true"></i>
                </div>
                <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-[11px] font-extrabold uppercase tracking-widest text-[#7c3b06]">{{ $aboutPage->text('vision_label') }}</span>
                <h2 class="mt-3 text-xl font-extrabold text-slate-900 sm:text-2xl">{{ $aboutPage->text('vision_title') }}</h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-700 italic sm:text-base">“{{ $aboutPage->text('vision_text') }}”</p>
            </article>

            <article class="home-section-card relative overflow-hidden rounded-3xl border border-blue-200/80 bg-gradient-to-br from-blue-50/85 via-white to-teal-50/60 p-7 shadow-lg sm:p-9">
                <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-wbb-900 via-blue-600 to-teal-500" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -top-10 -right-10 h-32 w-32 rounded-full bg-sky-300/25 blur-2xl" aria-hidden="true"></div>
                <div class="relative mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-wbb-800 to-teal-600 text-white shadow-lg shadow-blue-700/25">
                    <i data-lucide="target" class="h-7 w-7" aria-hidden="true"></i>
                </div>
                <span class="inline-flex rounded-full bg-blue-100 px-3 py-1 text-[11px] font-extrabold uppercase tracking-widest text-wbb-800">{{ $aboutPage->text('mission_label') }}</span>
                <h2 class="mt-3 text-xl font-extrabold text-slate-900 sm:text-2xl">{{ $aboutPage->text('mission_title') }}</h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-700 sm:text-base">{{ $aboutPage->text('mission_text') }}</p>
            </article>
        </div>
    </section>

    <section class="relative bg-gradient-to-br from-[#06152d]/90 via-[#0a3150]/90 to-[#0b4f5c]/90 py-16 text-white backdrop-blur-[2px]">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-teal-300/35 bg-teal-400/15 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-teal-200">
                    <i data-lucide="sparkles" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                    <span>{{ $aboutPage->text('objectives_label') }}</span>
                </span>
                <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-white sm:text-3xl">{{ $aboutPage->text('objectives_intro') }}</h2>
            </div>

            <div class="mt-9 grid grid-cols-1 gap-6 md:grid-cols-3">
                <article class="home-section-card relative overflow-hidden rounded-3xl border border-white/15 bg-white/10 p-7 shadow-xl backdrop-blur-md hover:border-teal-300/45 hover:bg-white/15">
                    <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-teal-400 to-cyan-400" aria-hidden="true"></div>
                    <span class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-500 to-cyan-600 text-white shadow-lg">
                        <i data-lucide="database" class="h-6 w-6" aria-hidden="true"></i>
                    </span>
                    <h3 class="text-lg font-extrabold text-white">{{ $aboutPage->text('registry_title') }}</h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-sky-100/85">{{ $aboutPage->text('registry_text') }}</p>
                </article>

                <article class="home-section-card relative overflow-hidden rounded-3xl border border-white/15 bg-white/10 p-7 shadow-xl backdrop-blur-md hover:border-amber-300/45 hover:bg-white/15">
                    <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-amber-400 to-[#cd7213]" aria-hidden="true"></div>
                    <span class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-400 to-[#cd7213] text-white shadow-lg">
                        <i data-lucide="badge-check" class="h-6 w-6" aria-hidden="true"></i>
                    </span>
                    <h3 class="text-lg font-extrabold text-white">{{ $aboutPage->text('criteria_title') }}</h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-sky-100/85">{{ $aboutPage->text('criteria_text') }}</p>
                </article>

                <article class="home-section-card relative overflow-hidden rounded-3xl border border-white/15 bg-white/10 p-7 shadow-xl backdrop-blur-md hover:border-indigo-300/45 hover:bg-white/15">
                    <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-blue-400 to-indigo-400" aria-hidden="true"></div>
                    <span class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white shadow-lg">
                        <i data-lucide="scale" class="h-6 w-6" aria-hidden="true"></i>
                    </span>
                    <h3 class="text-lg font-extrabold text-white">{{ $aboutPage->text('appeals_title') }}</h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-sky-100/85">{{ $aboutPage->text('appeals_text') }}</p>
                </article>
            </div>
        </div>
    </section>
</div>
@endsection
