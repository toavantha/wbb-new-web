@extends('layouts.frontend')

@section('title', __('site.titles.events'))

@section('content')
<div class="wbb-page-hero relative overflow-hidden py-14 text-white lg:py-16">
    @include('frontend.partials.page-hero-bg')
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-amber-300/35 bg-amber-400/15 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-amber-200 backdrop-blur-xs">
                <i data-lucide="calendar-days" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                <span>{{ __('site.nav.media') }}</span>
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">{{ __('site.events.heading') }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-sky-100/90 sm:text-base">{{ __('site.events.summary') }}</p>
        </div>
    </div>
</div>

<section class="wbb-page-canvas min-h-[600px] py-14">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <nav class="mb-8 inline-flex rounded-full border border-amber-200/80 bg-white p-1.5 shadow-sm" aria-label="{{ __('site.events.heading') }}">
            <a href="{{ route('events', ['tab' => 'current']) }}"
                @if($activeTab === 'current') aria-current="page" @endif
                class="rounded-full px-6 py-2.5 text-sm font-bold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-wbb-700 {{ $activeTab === 'current' ? 'bg-gradient-to-r from-wbb-900 to-teal-700 text-white shadow-sm' : 'text-slate-600 hover:bg-amber-50 hover:text-wbb-800' }}">
                {{ __('site.events.current_tab') }}
            </a>
            <a href="{{ route('events', ['tab' => 'past']) }}"
                @if($activeTab === 'past') aria-current="page" @endif
                class="rounded-full px-6 py-2.5 text-sm font-bold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-wbb-700 {{ $activeTab === 'past' ? 'bg-gradient-to-r from-amber-500 to-[#cd7213] text-wbb-950 shadow-sm' : 'text-slate-600 hover:bg-amber-50 hover:text-wbb-800' }}">
                {{ __('site.events.past_tab') }}
            </a>
        </nav>

        @if($events->count() > 0)
            <div class="space-y-6">
                @foreach($events as $event)
                    <article id="event-{{ $event->id }}" class="home-section-card relative overflow-hidden rounded-3xl border border-amber-200/70 bg-white shadow-md hover:border-amber-400 hover:shadow-xl">
                        <div class="absolute inset-x-0 top-0 z-10 h-1 bg-gradient-to-r from-amber-400 via-[#cd7213] to-teal-500" aria-hidden="true"></div>
                        <div class="grid lg:grid-cols-[20rem_minmax(0,1fr)]">
                            @if($event->imageUrl())
                                <img src="{{ $event->imageUrl() }}" alt="{{ $event->localized('name') }}" class="h-60 w-full object-cover lg:h-full">
                            @else
                                <div class="flex h-48 items-center justify-center bg-gradient-to-br from-amber-100 via-orange-50 to-sky-100 lg:h-full">
                                    <i data-lucide="calendar-days" class="h-16 w-16 text-[#cd7213]" aria-hidden="true"></i>
                                </div>
                            @endif
                            <div class="space-y-4 p-6 sm:p-8">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-3 py-1 text-xs font-extrabold text-[#7c3b06]">
                                        <i data-lucide="calendar" class="h-3.5 w-3.5"></i>
                                        <span>{{ $event->event_date->format('d/m/Y') }}</span>
                                    </span>
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ __('site.events.date') }}</span>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ __('site.events.name') }}</p>
                                    <h2 class="mt-1 text-xl font-extrabold text-slate-900">{{ $event->localized('name') }}</h2>
                                </div>
                                <div class="flex items-start gap-3 rounded-2xl border border-sky-200/70 bg-gradient-to-r from-sky-50 to-teal-50/60 p-3.5">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white text-[#cd7213] shadow-xs ring-1 ring-sky-200/70">
                                        <i data-lucide="map-pin" class="h-4 w-4"></i>
                                    </span>
                                    <div>
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-teal-800">{{ __('site.events.venue') }}</p>
                                        <p class="text-sm font-semibold text-slate-800">{{ $event->localized('venue') }}</p>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ __('site.events.description') }}</p>
                                    <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $event->localized('description') }}</p>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($events->hasPages())
                <div class="mt-8">{{ $events->links() }}</div>
            @endif
        @else
            <div class="rounded-3xl border border-dashed border-amber-300/80 bg-white/90 p-12 text-center shadow-sm">
                <span class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-100 to-orange-100 text-[#cd7213]">
                    <i data-lucide="calendar" class="h-7 w-7"></i>
                </span>
                <h2 class="text-lg font-extrabold text-slate-900">{{ __('site.events.'.($activeTab === 'past' ? 'past_empty' : 'current_empty')) }}</h2>
                <p class="mx-auto mt-1 max-w-md text-sm text-slate-600">{{ __('site.events.'.($activeTab === 'past' ? 'past_empty_text' : 'current_empty_text')) }}</p>
            </div>
        @endif
    </div>
</section>
@endsection
