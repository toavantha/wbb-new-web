@extends('layouts.frontend')

@section('title', $article->localized('title') . ' | ' . __('site.home.board_name'))

@section('content')
<!-- Page Header -->
<div class="wbb-page-hero relative overflow-hidden py-14 text-white lg:py-16">
    @include('frontend.partials.page-hero-bg')
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <a href="{{ route('media') }}" class="mb-4 inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-3.5 py-1.5 text-xs font-bold text-amber-200 transition hover:bg-white/20">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
            <span>{{ __('site.media_detail.back') }}</span>
        </a>
        <div class="max-w-3xl">
            <span class="inline-flex rounded-full bg-amber-400 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-wbb-950 shadow-sm">
                {{ $article->categoryLabel() }}
            </span>
            <h1 class="mt-3 text-2xl font-extrabold leading-tight tracking-tight text-white sm:text-3xl lg:text-4xl">
                {{ $article->localized('title') }}
            </h1>
            <div class="mt-4 flex flex-wrap items-center gap-2 text-xs font-medium text-sky-100/90">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1">
                    <i data-lucide="calendar" class="h-3.5 w-3.5 text-amber-300"></i>
                    <span>{{ __('site.media_detail.published') }} {{ $article->published_date ? $article->published_date->format('d/m/Y') : __('site.media.recent') }}</span>
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1">
                    <i data-lucide="badge-check" class="h-3.5 w-3.5 text-teal-300"></i>
                    <span>{{ __('site.media_detail.communications') }}</span>
                </span>
            </div>
        </div>
    </div>
</div>

<section class="wbb-page-canvas py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            <!-- Article Body Column -->
            <div class="relative space-y-6 overflow-hidden rounded-3xl border border-slate-200/90 bg-white p-6 shadow-lg sm:p-10 lg:col-span-8">
                <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-wbb-900 via-teal-500 to-amber-400" aria-hidden="true"></div>
                @if($article->localizedMainImageUrl())
                    <div class="max-h-[440px] overflow-hidden rounded-2xl border border-slate-200 shadow-sm">
                        <img src="{{ $article->localizedMainImageUrl() }}" alt="{{ $article->localized('title') }}" class="h-full w-full object-cover">
                    </div>
                @endif

                @if($article->localizedImages()->isNotEmpty())
                    <div class="space-y-3">
                        <h2 class="text-xs font-extrabold uppercase tracking-widest text-wbb-800">{{ __('site.media_detail.gallery') }}</h2>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            @foreach($article->localizedImages() as $image)
                                <figure class="overflow-hidden rounded-2xl border border-slate-200 shadow-xs">
                                    <img src="{{ $image->url }}" alt="{{ $article->localized('title') }}" loading="lazy" class="h-64 w-full object-cover transition duration-300 hover:scale-105">
                                </figure>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($article->localized('excerpt'))
                    <div class="rounded-2xl border border-amber-200 border-l-4 border-l-amber-500 bg-gradient-to-r from-amber-50 via-yellow-50/50 to-white p-5 text-sm font-medium leading-relaxed text-slate-900 italic">
                        {{ $article->localized('excerpt') }}
                    </div>
                @endif

                <div class="prose max-w-none space-y-4 text-justify text-sm leading-relaxed text-slate-700 sm:text-base">
                    {!! nl2br(e($article->localized('content'))) !!}
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-200 pt-6 text-xs">
                    <div class="inline-flex items-center gap-1.5 font-medium text-emerald-700">
                        <i data-lucide="shield-check" class="h-4 w-4"></i>
                        <span>{{ __('site.media_detail.verified') }}</span>
                    </div>
                    <a href="{{ route('media') }}" class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-4 py-2 font-bold text-wbb-800 transition hover:bg-wbb-900 hover:text-white">
                        <span>&larr; {{ __('site.media_detail.archive') }}</span>
                    </a>
                </div>
            </div>

            <!-- Recent News Sidebar -->
            <div class="space-y-6 lg:col-span-4">
                <div class="relative overflow-hidden rounded-3xl border border-slate-200/90 bg-white p-6 shadow-md">
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-600 to-teal-500" aria-hidden="true"></div>
                    <h3 class="border-b border-slate-100 pb-3 text-base font-extrabold text-slate-900">
                        {{ __('site.media_detail.recent') }}
                    </h3>
                    <div class="mt-4 space-y-4">
                        @foreach($recentArticles as $recent)
                            <div class="group rounded-xl border border-transparent p-2 transition hover:border-blue-100 hover:bg-blue-50/40">
                                <span class="mb-1 block text-[10px] font-bold text-[#8a4508]">
                                    {{ $recent->published_date ? $recent->published_date->format('d/m/Y') : '' }}
                                </span>
                                <h4 class="text-xs font-bold leading-snug text-slate-900 transition group-hover:text-wbb-700">
                                    <a href="{{ route('media.detail', $recent->slug) }}">{{ $recent->localized('title') }}</a>
                                </h4>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- External Quick Link Box -->
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#06152d] via-[#002c54] to-[#0b4f5c] p-6 text-white shadow-xl">
                    <div class="pointer-events-none absolute -top-10 -right-10 h-28 w-28 rounded-full bg-amber-400/20 blur-2xl" aria-hidden="true"></div>
                    <div class="relative space-y-3">
                        <div class="text-sm font-extrabold text-amber-300">{{ __('site.media_detail.looking_for') }}</div>
                        <p class="text-xs leading-relaxed text-sky-100/85">
                            {{ __('site.media_detail.portal_description') }}
                        </p>
                        <a href="https://eservices.wbb.gov.lk" target="_blank" class="inline-flex items-center gap-1.5 rounded-full bg-amber-400 px-4 py-2 text-xs font-extrabold text-wbb-950 shadow-md transition hover:bg-amber-300">
                            <span>{{ __('site.media_detail.launch') }}</span>
                            <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
