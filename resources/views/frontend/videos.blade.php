@extends('layouts.frontend')

@section('title', __('site.titles.videos'))

@section('content')
<div class="wbb-page-hero relative overflow-hidden py-14 text-white lg:py-16">
    @include('frontend.partials.page-hero-bg')
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-amber-300/35 bg-amber-400/15 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-amber-200 backdrop-blur-xs">
                <i data-lucide="play" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                <span>{{ __('site.nav.media') }}</span>
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">{{ __('site.videos.heading') }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-sky-100/90 sm:text-base">{{ __('site.videos.summary') }}</p>
        </div>
    </div>
</div>

<section
    id="video-gallery"
    data-playlist="{{ json_encode($playlist, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}"
    class="wbb-page-canvas min-h-[600px] py-14"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if($videos->isNotEmpty())
            <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($videos as $index => $video)
                    @php($playback = $video->playback())
                    <article id="video-{{ $video->id }}" class="home-section-card group relative overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-md hover:border-amber-300 hover:shadow-xl">
                        <div class="absolute inset-x-0 top-0 z-10 h-1 bg-gradient-to-r from-rose-500 via-amber-400 to-teal-500" aria-hidden="true"></div>
                        <button type="button" data-video-open="{{ $index }}" class="block w-full text-left">
                            <span class="relative block aspect-video overflow-hidden bg-slate-900">
                                @if(($playback['provider'] ?? '') === 'youtube')
                                    <img src="https://i.ytimg.com/vi/{{ $playback['source'] }}/hqdefault.jpg" alt="" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                @else
                                    <span class="absolute inset-0 bg-gradient-to-br from-[#06152d] via-[#002c54] to-[#0b4f5c]"></span>
                                @endif
                                <span class="absolute inset-0 bg-slate-950/20 transition group-hover:bg-slate-950/10" aria-hidden="true"></span>
                                <span class="absolute inset-0 flex items-center justify-center">
                                    <span class="inline-flex h-15 w-15 items-center justify-center rounded-full bg-gradient-to-br from-amber-400 to-[#cd7213] text-wbb-950 shadow-xl ring-4 ring-white/30 transition duration-300 group-hover:scale-110">
                                        <i data-lucide="play" class="ml-0.5 h-6 w-6"></i>
                                    </span>
                                </span>
                            </span>
                            <span class="block space-y-2 p-6">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-extrabold text-[#7c3b06]">
                                    <i data-lucide="calendar" class="h-3 w-3"></i>
                                    <span>{{ $video->uploaded_at?->format('d/m/Y') }}</span>
                                </span>
                                <span class="block text-lg font-extrabold text-slate-900 transition group-hover:text-wbb-700">{{ $video->localized('title') }}</span>
                                @if($video->localized('description') !== '')
                                    <span class="line-clamp-3 block text-sm leading-relaxed text-slate-600">{{ $video->localized('description') }}</span>
                                @endif
                            </span>
                        </button>
                    </article>
                @endforeach
            </div>
        @else
            <div class="rounded-3xl border border-dashed border-rose-200 bg-white/90 p-12 text-center shadow-sm">
                <span class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-rose-100 to-amber-100 text-rose-600">
                    <i data-lucide="video" class="h-7 w-7"></i>
                </span>
                <h2 class="text-lg font-extrabold text-slate-900">{{ __('site.videos.empty') }}</h2>
                <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">{{ __('site.videos.empty_text') }}</p>
            </div>
        @endif
    </div>
</section>

<div id="video-player" class="fixed inset-0 z-[70] hidden" hidden role="dialog" aria-modal="true" aria-labelledby="video-player-title">
    <button type="button" class="absolute inset-0 bg-slate-950/80 backdrop-blur-xs" data-video-close aria-label="{{ __('site.videos.player.close') }}"></button>
    <div class="relative z-10 mx-auto flex h-full w-full max-w-5xl items-center px-4 py-8">
        <div class="w-full overflow-hidden rounded-3xl border border-white/15 bg-slate-950 text-white shadow-2xl">
            <div class="wbb-accent-ribbon" aria-hidden="true"></div>
            <div class="flex items-start justify-between gap-4 px-5 py-3.5">
                <div class="min-w-0">
                    <p id="video-player-date" class="text-[11px] font-bold uppercase tracking-wider text-amber-300"></p>
                    <h2 id="video-player-title" class="truncate text-lg font-bold"></h2>
                </div>
                <button type="button" data-video-close class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-white hover:bg-white/10" aria-label="{{ __('site.videos.player.close') }}">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>
            <div id="video-player-stage" class="aspect-video bg-black"></div>
            <p id="video-player-description" class="px-5 py-3 text-sm leading-relaxed text-slate-200"></p>
            <div class="flex flex-wrap items-center gap-2 px-5 pb-4">
                <button type="button" data-video-play data-play-label="{{ __('site.videos.player.play') }}" data-pause-label="{{ __('site.videos.player.pause') }}" class="inline-flex h-10 items-center gap-1.5 rounded-full bg-amber-400 px-4 text-xs font-extrabold text-wbb-950 hover:bg-amber-300" aria-label="{{ __('site.videos.player.play') }}">
                    <i data-lucide="play" class="h-4 w-4"></i>
                    <span data-video-play-label>{{ __('site.videos.player.play') }}</span>
                </button>
                <button type="button" data-video-rewind class="inline-flex h-10 items-center gap-1.5 rounded-full bg-white/10 px-3.5 text-xs font-bold hover:bg-white/20" aria-label="{{ __('site.videos.player.rewind') }}">
                    <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                    <span>{{ __('site.videos.player.rewind') }}</span>
                </button>
                <button type="button" data-video-previous class="inline-flex h-10 items-center gap-1.5 rounded-full bg-white/10 px-3.5 text-xs font-bold hover:bg-white/20" aria-label="{{ __('site.videos.player.previous') }}">
                    <i data-lucide="skip-back" class="h-4 w-4"></i>
                    <span>{{ __('site.videos.player.previous') }}</span>
                </button>
                <button type="button" data-video-next class="inline-flex h-10 items-center gap-1.5 rounded-full bg-white/10 px-3.5 text-xs font-bold hover:bg-white/20" aria-label="{{ __('site.videos.player.next') }}">
                    <i data-lucide="skip-forward" class="h-4 w-4"></i>
                    <span>{{ __('site.videos.player.next') }}</span>
                </button>
                <label class="flex min-w-40 flex-1 items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-slate-300">
                    <span class="sr-only">{{ __('site.videos.player.seek') }}</span>
                    <input data-video-seek type="range" min="0" max="1000" value="0" class="w-full accent-amber-400" aria-label="{{ __('site.videos.player.seek') }}">
                </label>
                <button type="button" data-video-mute data-mute-label="{{ __('site.videos.player.mute') }}" data-unmute-label="{{ __('site.videos.player.unmute') }}" class="inline-flex h-10 items-center gap-1.5 rounded-full bg-white/10 px-3.5 text-xs font-bold hover:bg-white/20" aria-label="{{ __('site.videos.player.mute') }}">
                    <i data-lucide="volume-2" class="h-4 w-4" data-video-mute-icon></i>
                    <span data-video-mute-label>{{ __('site.videos.player.mute') }}</span>
                </button>
                <label class="flex w-28 items-center gap-2">
                    <span class="sr-only">{{ __('site.videos.player.volume') }}</span>
                    <input data-video-volume type="range" min="0" max="100" value="100" class="w-full accent-amber-400" aria-label="{{ __('site.videos.player.volume') }}">
                </label>
            </div>
        </div>
    </div>
</div>
@endsection
