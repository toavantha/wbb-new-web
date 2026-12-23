@extends('layouts.frontend')

@section('title', $scheme['name'].' | '.__('site.home.board_name'))

@section('content')
<div class="wbb-page-hero relative overflow-hidden py-14 text-white lg:py-16">
    @include('frontend.partials.page-hero-bg')
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <a href="{{ route('schemes') }}" class="mb-4 inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-3.5 py-1.5 text-xs font-bold text-amber-200 transition hover:bg-white/20">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
            <span>{{ __('site.schemes.back') }}</span>
        </a>
        <div class="max-w-3xl">
            <span class="inline-flex items-center rounded-full bg-amber-400 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-wbb-950 shadow-sm">
                {{ $scheme['badge'] }}
            </span>
            <h1 class="mt-3 text-2xl font-extrabold leading-tight tracking-tight text-white sm:text-3xl lg:text-4xl">
                {{ $scheme['name'] }}
            </h1>
            <p class="mt-3 text-sm font-medium text-sky-100/90">{{ $scheme['duration'] }}</p>
        </div>
    </div>
</div>

<section class="wbb-page-canvas py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            <article class="relative overflow-hidden rounded-3xl border border-slate-200/90 bg-white p-6 shadow-lg sm:p-10 lg:col-span-8">
                <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-wbb-900 via-teal-500 to-amber-400" aria-hidden="true"></div>
                <p class="text-sm leading-relaxed text-slate-700 sm:text-base">
                    {{ $scheme['description'] }}
                </p>

                <div class="mt-7 space-y-3 border-t border-slate-100 pt-6">
                    <h2 class="text-xs font-extrabold uppercase tracking-widest text-teal-800">{{ __('site.schemes.key_criteria') }}</h2>
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        @foreach($scheme['indicators'] as $indicator)
                            <div class="flex items-start gap-2.5 rounded-xl border border-emerald-200/70 bg-emerald-50/50 px-3.5 py-2.5 text-sm text-slate-800">
                                <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600"></i>
                                <span>{{ $indicator }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </article>

            <aside class="lg:col-span-4">
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#06152d] via-[#002c54] to-[#0b4f5c] p-7 text-white shadow-xl">
                    <div class="pointer-events-none absolute -top-10 -right-10 h-32 w-32 rounded-full bg-amber-400/20 blur-2xl" aria-hidden="true"></div>
                    <div class="relative">
                        <span class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-400 to-[#cd7213] text-wbb-950 shadow-lg">
                            <i data-lucide="wallet" class="h-6 w-6" aria-hidden="true"></i>
                        </span>
                        <div class="text-[11px] font-bold uppercase tracking-widest text-amber-200">{{ __('site.schemes.monthly_credit') }}</div>
                        <div class="mt-2 text-3xl font-extrabold text-white">{{ $scheme['allowance'] }}</div>
                        <div class="mt-5 flex items-center gap-2 border-t border-white/15 pt-4 text-xs font-semibold text-sky-100/90">
                            <i data-lucide="landmark" class="h-4 w-4 text-teal-300" aria-hidden="true"></i>
                            <span>{{ __('site.home.direct_deposit') }}</span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
