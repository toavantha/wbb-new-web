@extends('layouts.frontend')

@section('title', __('site.titles.videos'))

@section('content')
<div class="border-b border-slate-800 bg-gradient-to-r from-wbb-gradient-edge via-wbb-gradient-mid to-wbb-gradient-edge py-12 text-white lg:py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-3 inline-flex items-center rounded-full border border-amber-400/30 bg-amber-400/15 px-3 py-1 text-xs font-bold uppercase tracking-widest text-amber-300">{{ __('site.nav.media') }}</span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">{{ __('site.videos.heading') }}</h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-200 sm:text-base">{{ __('site.videos.summary') }}</p>
        </div>
    </div>
</div>

<section id="video-gallery" class="min-h-[600px] bg-slate-50 py-12">
    <script type="application/json" id="video-gallery-data">@json($playlist)</script>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if($videos->isNotEmpty())
            <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($videos as $index => $video)
                    @php($playback = $video->playback())
                    <article id="video-{{ $video->id }}" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                        <button type="button" data-video-open="{{ $index }}" class="block w-full text-left">
                            <span class="relative block aspect-video bg-slate-900">
                                @if(($playback['provider'] ?? '') === 'youtube')
                                    <img src="https://i.ytimg.com/vi/{{ $playback['source'] }}/hqdefault.jpg" alt="" class="h-full w-full object-cover">
                                @else
                                    <span class="absolute inset-0 bg-gradient-to-br from-wbb-gradient-edge via-wbb-gradient-mid to-wbb-gradient-edge"></span>
                                @endif
                                <span class="absolute inset-0 flex items-center justify-center">
                                    <span class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-white/95 text-wbb-800 shadow-lg">
                                        <i data-lucide="play" class="ml-1 h-6 w-6"></i>
                                    </span>
                                </span>
                            </span>
                            <span class="block space-y-2 p-5">
                                <span class="block text-[11px] font-bold uppercase tracking-wider text-amber-700">{{ $video->uploaded_at?->format('d/m/Y') }}</span>
                                <span class="block text-lg font-bold text-slate-900">{{ $video->localized('title') }}</span>
                                @if($video->localized('description') !== '')
                                    <span class="line-clamp-3 block text-sm leading-relaxed text-slate-600">{{ $video->localized('description') }}</span>
                                @endif
                            </span>
                        </button>
                    </article>
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-slate-200 bg-white p-12 text-center shadow-xs">
                <i data-lucide="video" class="mx-auto mb-3 h-12 w-12 text-slate-400"></i>
                <h2 class="text-lg font-bold text-slate-900">{{ __('site.videos.empty') }}</h2>
                <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">{{ __('site.videos.empty_text') }}</p>
            </div>
        @endif
    </div>
</section>

<div id="video-player" class="fixed inset-0 z-[70] hidden" hidden role="dialog" aria-modal="true" aria-labelledby="video-player-title">
    <button type="button" class="absolute inset-0 bg-slate-950/80" data-video-close aria-label="{{ __('site.videos.player.close') }}"></button>
    <div class="relative z-10 mx-auto flex h-full w-full max-w-5xl items-center px-4 py-8">
        <div class="w-full overflow-hidden rounded-2xl bg-slate-950 text-white shadow-2xl">
            <div class="flex items-start justify-between gap-4 px-4 py-3 sm:px-5">
                <div class="min-w-0">
                    <p id="video-player-date" class="text-[11px] font-bold uppercase tracking-wider text-amber-300"></p>
                    <h2 id="video-player-title" class="truncate text-lg font-bold"></h2>
                </div>
                <button type="button" data-video-close class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-white hover:bg-white/10" aria-label="{{ __('site.videos.player.close') }}">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>
            <div id="video-player-stage" class="aspect-video bg-black"></div>
            <p id="video-player-description" class="px-4 py-3 text-sm leading-relaxed text-slate-200 sm:px-5"></p>
            <div class="flex flex-wrap items-center gap-2 px-4 pb-4 sm:px-5">
                <button type="button" data-video-play data-play-label="{{ __('site.videos.player.play') }}" data-pause-label="{{ __('site.videos.player.pause') }}" class="inline-flex h-10 items-center gap-1.5 rounded-lg bg-white px-3 text-xs font-bold text-slate-950" aria-label="{{ __('site.videos.player.play') }}">
                    <i data-lucide="play" class="h-4 w-4"></i>
                    <span data-video-play-label>{{ __('site.videos.player.play') }}</span>
                </button>
                <button type="button" data-video-rewind class="inline-flex h-10 items-center gap-1.5 rounded-lg bg-white/10 px-3 text-xs font-bold" aria-label="{{ __('site.videos.player.rewind') }}">
                    <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                    <span>{{ __('site.videos.player.rewind') }}</span>
                </button>
                <button type="button" data-video-previous class="inline-flex h-10 items-center gap-1.5 rounded-lg bg-white/10 px-3 text-xs font-bold" aria-label="{{ __('site.videos.player.previous') }}">
                    <i data-lucide="skip-back" class="h-4 w-4"></i>
                    <span>{{ __('site.videos.player.previous') }}</span>
                </button>
                <button type="button" data-video-next class="inline-flex h-10 items-center gap-1.5 rounded-lg bg-white/10 px-3 text-xs font-bold" aria-label="{{ __('site.videos.player.next') }}">
                    <i data-lucide="skip-forward" class="h-4 w-4"></i>
                    <span>{{ __('site.videos.player.next') }}</span>
                </button>
                <label class="flex min-w-40 flex-1 items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-slate-300">
                    <span class="sr-only">{{ __('site.videos.player.seek') }}</span>
                    <input data-video-seek type="range" min="0" max="1000" value="0" class="w-full accent-amber-400" aria-label="{{ __('site.videos.player.seek') }}">
                </label>
                <button type="button" data-video-mute data-mute-label="{{ __('site.videos.player.mute') }}" data-unmute-label="{{ __('site.videos.player.unmute') }}" class="inline-flex h-10 items-center gap-1.5 rounded-lg bg-white/10 px-3 text-xs font-bold" aria-label="{{ __('site.videos.player.mute') }}">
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
