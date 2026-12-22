@extends('layouts.frontend')

@section('title', __('site.titles.faq'))

@section('content')
<div class="border-b border-slate-800 bg-gradient-to-r from-wbb-gradient-edge via-wbb-gradient-mid to-wbb-gradient-edge py-12 text-white lg:py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-3 inline-flex items-center rounded-full border border-amber-400/30 bg-amber-400/15 px-3 py-1 text-xs font-bold uppercase tracking-widest text-amber-300">{{ __('site.nav.citizen_services') }}</span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">{{ __('site.faq.heading') }}</h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-200 sm:text-base">{{ __('site.faq.summary') }}</p>
        </div>
    </div>
</div>

<section class="min-h-[600px] bg-slate-50 py-12">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        @forelse($faqs as $faq)
            <details id="faq-{{ $faq->id }}" class="group mb-3 rounded-2xl border border-slate-200 bg-white shadow-xs open:border-wbb-200">
                <summary class="cursor-pointer list-none px-5 py-4 text-sm font-bold text-slate-900 marker:content-none [&::-webkit-details-marker]:hidden">
                    <span class="flex items-start justify-between gap-4">
                        <span>{{ $faq->localized('question') }}</span>
                        <i data-lucide="chevron-down" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400 transition group-open:rotate-180"></i>
                    </span>
                </summary>
                <div class="border-t border-slate-100 px-5 py-4 text-sm leading-relaxed whitespace-pre-line text-slate-700">{{ $faq->localized('answer') }}</div>
            </details>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white p-12 text-center shadow-xs">
                <i data-lucide="circle-help" class="mx-auto mb-3 h-12 w-12 text-slate-400"></i>
                <h2 class="text-lg font-bold text-slate-900">{{ __('site.faq.empty') }}</h2>
                <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">{{ __('site.faq.empty_text') }}</p>
                <a href="tel:1924" class="mt-6 inline-flex items-center gap-2 rounded-xl bg-amber-500 px-5 py-3 text-sm font-bold text-slate-950 hover:bg-amber-400">
                    <i data-lucide="phone" class="h-4 w-4"></i>
                    <span>{{ __('site.hotline') }}</span>
                </a>
            </div>
        @endforelse
    </div>
</section>
@endsection
