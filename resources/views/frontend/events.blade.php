@extends('layouts.frontend')

@section('title', __('site.titles.events'))

@section('content')
<div class="border-b border-slate-800 bg-gradient-to-r from-wbb-gradient-edge via-wbb-gradient-mid to-wbb-gradient-edge py-12 text-white lg:py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-3 inline-flex items-center rounded-full border border-amber-400/30 bg-amber-400/15 px-3 py-1 text-xs font-bold uppercase tracking-widest text-amber-300">{{ __('site.nav.media') }}</span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">{{ __('site.events.heading') }}</h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-200 sm:text-base">{{ __('site.events.summary') }}</p>
        </div>
    </div>
</div>

<section class="min-h-[600px] bg-slate-50 py-12">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <nav class="mb-8 inline-flex rounded-xl border border-slate-200 bg-white p-1 shadow-xs" aria-label="{{ __('site.events.heading') }}">
            <a href="{{ route('events', ['tab' => 'current']) }}"
                @if($activeTab === 'current') aria-current="page" @endif
                class="rounded-lg px-5 py-2.5 text-sm font-bold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-wbb-700 {{ $activeTab === 'current' ? 'bg-wbb-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-wbb-800' }}">
                {{ __('site.events.current_tab') }}
            </a>
            <a href="{{ route('events', ['tab' => 'past']) }}"
                @if($activeTab === 'past') aria-current="page" @endif
                class="rounded-lg px-5 py-2.5 text-sm font-bold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-wbb-700 {{ $activeTab === 'past' ? 'bg-wbb-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-wbb-800' }}">
                {{ __('site.events.past_tab') }}
            </a>
        </nav>

        @if($events->count() > 0)
            <div class="space-y-6">
                @foreach($events as $event)
                    <article id="event-{{ $event->id }}" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                        <div class="grid lg:grid-cols-[18rem_minmax(0,1fr)]">
                            @if($event->imageUrl())
                                <img src="{{ $event->imageUrl() }}" alt="{{ $event->localized('name') }}" class="h-56 w-full object-cover lg:h-full">
                            @endif
                            <div class="space-y-4 p-6 sm:p-8">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700">{{ __('site.events.date') }}</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-800">{{ $event->event_date->format('d/m/Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">{{ __('site.events.name') }}</p>
                                    <h2 class="mt-1 text-xl font-bold text-slate-900">{{ $event->localized('name') }}</h2>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">{{ __('site.events.venue') }}</p>
                                    <p class="mt-1 flex items-start gap-1.5 text-sm text-slate-700">
                                        <i data-lucide="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-amber-600"></i>
                                        <span>{{ $event->localized('venue') }}</span>
                                    </p>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">{{ __('site.events.description') }}</p>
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
            <div class="rounded-2xl border border-slate-200 bg-white p-12 text-center shadow-xs">
                <i data-lucide="calendar" class="mx-auto mb-3 h-12 w-12 text-slate-400"></i>
                <h2 class="text-lg font-bold text-slate-900">{{ __('site.events.'.($activeTab === 'past' ? 'past_empty' : 'current_empty')) }}</h2>
                <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">{{ __('site.events.'.($activeTab === 'past' ? 'past_empty_text' : 'current_empty_text')) }}</p>
            </div>
        @endif
    </div>
</section>
@endsection
