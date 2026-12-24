@extends('layouts.frontend')

@section('title', __('site.titles.faq'))

@section('content')
<div class="wbb-page-hero relative overflow-hidden py-14 text-white lg:py-16">
    @include('frontend.partials.page-hero-bg')
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-amber-300/35 bg-amber-400/15 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-amber-200 backdrop-blur-xs">
                <i data-lucide="circle-question-mark" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                <span>{{ __('site.nav.citizen_services') }}</span>
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">{{ __('site.faq.heading') }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-sky-100/90 sm:text-base">{{ __('site.faq.summary') }}</p>
        </div>
    </div>
</div>

<section class="wbb-page-canvas min-h-[600px] py-14">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        @php
            $faqAccents = [
                'from-wbb-800 to-blue-500',
                'from-teal-600 to-cyan-500',
                'from-amber-400 to-[#cd7213]',
                'from-indigo-600 to-violet-500',
                'from-emerald-600 to-teal-500',
            ];
        @endphp
        @forelse($faqs as $faq)
            @php($accent = $faqAccents[$loop->index % count($faqAccents)])
            <details id="faq-{{ $faq->id }}" class="group relative mb-4 overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm transition hover:border-blue-200 hover:shadow-md open:border-blue-300 open:shadow-lg">
                <div class="absolute inset-y-0 left-0 w-1.5 bg-gradient-to-b {{ $accent }}" aria-hidden="true"></div>
                <summary class="cursor-pointer list-none py-5 pr-5 pl-7 text-sm font-extrabold text-slate-900 marker:content-none sm:text-base [&::-webkit-details-marker]:hidden">
                    <span class="flex items-start justify-between gap-4">
                        <span>{{ $faq->localized('question') }}</span>
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-blue-50 text-wbb-800 transition group-open:rotate-180 group-open:bg-amber-400 group-open:text-wbb-950">
                            <i data-lucide="chevron-down" class="h-4 w-4"></i>
                        </span>
                    </span>
                </summary>
                <div class="border-t border-slate-100 bg-gradient-to-r from-slate-50/80 to-blue-50/30 py-5 pr-6 pl-7 text-sm leading-relaxed whitespace-pre-line text-slate-700">{{ $faq->localized('answer') }}</div>
            </details>
        @empty
            <div class="rounded-3xl border border-dashed border-amber-300/80 bg-white/90 p-12 text-center shadow-sm">
                <span class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-100 to-orange-100 text-[#cd7213]">
                    <i data-lucide="circle-question-mark" class="h-7 w-7"></i>
                </span>
                <h2 class="text-lg font-extrabold text-slate-900">{{ __('site.faq.empty') }}</h2>
                <p class="mx-auto mt-1 max-w-md text-sm text-slate-600">{{ __('site.faq.empty_text') }}</p>
                <a href="tel:1924" class="mt-6 inline-flex items-center gap-2 rounded-full bg-amber-400 px-6 py-3 text-sm font-extrabold text-wbb-950 shadow-md transition hover:bg-amber-300">
                    <i data-lucide="phone" class="h-4 w-4"></i>
                    <span>{{ __('site.hotline') }}</span>
                </a>
            </div>
        @endforelse
    </div>
</section>
@endsection
