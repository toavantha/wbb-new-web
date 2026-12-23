@extends('layouts.frontend')

@section('title', __('site.titles.media'))

@section('content')
<!-- Page Header -->
<div class="wbb-page-hero relative overflow-hidden py-14 text-white lg:py-16">
    @include('frontend.partials.page-hero-bg')
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-amber-300/35 bg-amber-400/15 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-amber-200 backdrop-blur-xs">
                <i data-lucide="newspaper" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                <span>{{ __('site.media.public_information') }}</span>
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">{{ __('site.media.heading') }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-sky-100/90 sm:text-base">
                {{ __('site.media.summary') }}
            </p>
        </div>
    </div>
</div>

<section class="wbb-page-canvas min-h-[600px] py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @php
            $searchQuery = array_filter([
                'name' => $name !== '' ? $name : null,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
            ]);
            $hasSearch = $searchQuery !== [];
        @endphp

        <!-- Category Filter -->
        <div class="mb-8 flex flex-col gap-5 rounded-3xl border border-blue-200/70 bg-white/95 p-6 shadow-md backdrop-blur-xs">
            <div class="flex flex-wrap items-center gap-2">
                <span class="mr-2 text-xs font-extrabold uppercase tracking-wider text-wbb-800">{{ __('site.media.filter') }}</span>
                <a href="{{ route('media', $searchQuery) }}" class="rounded-full px-4 py-1.5 text-xs font-bold transition {{ $status !== 'archived' && (! $category || $category === 'All') ? 'bg-gradient-to-r from-wbb-900 to-teal-700 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-blue-50 hover:text-wbb-800' }}">
                    {{ __('site.media.categories.all') }}
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('media', [...$searchQuery, 'category' => $cat]) }}" class="rounded-full px-4 py-1.5 text-xs font-bold transition {{ $status !== 'archived' && $category === $cat ? 'bg-gradient-to-r from-wbb-900 to-teal-700 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-blue-50 hover:text-wbb-800' }}">
                        {{ \App\Models\NewsItem::categoryLabelFor($cat) }}
                    </a>
                @endforeach
                <a href="{{ route('media', [...$searchQuery, 'status' => 'archived']) }}" class="rounded-full px-4 py-1.5 text-xs font-bold transition {{ $status === 'archived' ? 'bg-gradient-to-r from-amber-500 to-[#cd7213] text-wbb-950 shadow-sm' : 'bg-amber-50 text-[#7c3b06] ring-1 ring-amber-200 hover:bg-amber-100' }}">
                    {{ __('site.media.categories.archived_news') }}
                </a>
            </div>

            <form action="{{ route('media') }}" method="GET" class="grid grid-cols-1 gap-3 border-t border-slate-100 pt-4 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
                @if($status === 'archived')
                    <input type="hidden" name="status" value="archived">
                @elseif(is_string($category) && $category !== '' && $category !== 'All')
                    <input type="hidden" name="category" value="{{ $category }}">
                @endif

                <div class="flex flex-col gap-1 lg:col-span-4">
                    <label for="news-name" class="text-xs font-bold text-slate-600">{{ __('site.media.search_name') }}</label>
                    <input id="news-name" type="search" name="name" value="{{ old('name', $name) }}" maxlength="200" placeholder="{{ __('site.media.search_name_placeholder') }}" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-xs text-slate-800 transition focus:border-wbb-600 focus:bg-white focus:ring-2 focus:ring-wbb-600">
                </div>
                <div class="flex flex-col gap-1 lg:col-span-3">
                    <label for="news-date-from" class="text-xs font-bold text-slate-600">{{ __('site.media.date_from') }}</label>
                    <x-date-input id="news-date-from" name="date_from" :value="old('date_from', $dateFrom)" :default-today="false" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-xs text-slate-800 transition focus:border-wbb-600 focus:bg-white focus:ring-2 focus:ring-wbb-600" />
                </div>
                <div class="flex flex-col gap-1 lg:col-span-3">
                    <label for="news-date-to" class="text-xs font-bold text-slate-600">{{ __('site.media.date_to') }}</label>
                    <x-date-input id="news-date-to" name="date_to" :value="old('date_to', $dateTo)" :default-today="false" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-xs text-slate-800 transition focus:border-wbb-600 focus:bg-white focus:ring-2 focus:ring-wbb-600" />
                </div>
                <div class="flex gap-2 lg:col-span-2">
                    <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-xl bg-gradient-to-r from-wbb-900 to-wbb-700 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:brightness-110">
                        {{ __('site.media.search') }}
                    </button>
                    @if($hasSearch)
                        <a href="{{ route('media', array_filter(['status' => $status === 'archived' ? 'archived' : null, 'category' => $status !== 'archived' && is_string($category) && $category !== '' && $category !== 'All' ? $category : null])) }}" class="inline-flex flex-1 items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 transition hover:bg-slate-100">
                            {{ __('site.media.clear') }}
                        </a>
                    @endif
                </div>
            </form>

            @if($errors->any())
                <div class="flex flex-col gap-1 rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-xs font-semibold text-rose-700">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- News Grid -->
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse($news as $item)
                @php
                    $newsBadgeClass = match ($item->category) {
                        'Press Release' => 'bg-indigo-600 text-white',
                        'Notice' => 'bg-amber-400 text-wbb-950',
                        'Workshop' => 'bg-teal-600 text-white',
                        default => 'bg-wbb-900 text-amber-300',
                    };
                    $newsAccentBar = match ($item->category) {
                        'Press Release' => 'from-indigo-500 to-purple-500',
                        'Notice' => 'from-amber-400 to-[#cd7213]',
                        'Workshop' => 'from-teal-500 to-emerald-500',
                        default => 'from-wbb-800 to-blue-500',
                    };
                @endphp
                <article class="home-section-card group relative flex flex-col justify-between overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-sm hover:border-blue-200 hover:shadow-xl">
                    <div class="absolute inset-x-0 top-0 z-10 h-1 bg-gradient-to-r {{ $newsAccentBar }}" aria-hidden="true"></div>
                    <div>
                        <div class="relative h-52 overflow-hidden bg-slate-200">
                            <img src="{{ $item->localizedMainImageUrl() ?? asset('images/hero/sliderimgone.jpg') }}" alt="{{ $item->localized('title') }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/50 via-transparent to-transparent" aria-hidden="true"></div>
                            <span class="absolute top-4 left-4 rounded-full px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider shadow-md {{ $newsBadgeClass }}">
                                {{ $item->categoryLabel() }}
                            </span>
                            <span class="absolute right-4 bottom-3 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-2.5 py-1 text-[11px] font-bold text-slate-800 shadow-md backdrop-blur-xs">
                                <i data-lucide="calendar" class="h-3.5 w-3.5 text-wbb-700" aria-hidden="true"></i>
                                <span>{{ $item->published_date ? $item->published_date->format('d/m/Y') : __('site.media.recent') }}</span>
                            </span>
                        </div>
                        <div class="p-6">
                            <h3 class="mb-2.5 line-clamp-2 text-base font-extrabold leading-snug text-slate-900 transition group-hover:text-wbb-700 sm:text-lg">
                                <a href="{{ route('media.detail', $item->slug) }}">{{ $item->localized('title') }}</a>
                            </h3>
                            <p class="line-clamp-3 text-sm leading-relaxed text-slate-600">
                                {{ $item->localized('excerpt') }}
                            </p>
                        </div>
                    </div>
                    <div class="border-t border-slate-100 px-6 py-4">
                        <a href="{{ route('media.detail', $item->slug) }}" class="inline-flex items-center gap-1.5 text-xs font-extrabold text-wbb-700 transition group-hover:text-teal-700">
                            <span>{{ __('site.media.read_full') }}</span>
                            <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5"></i>
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-3xl border border-dashed border-slate-300 bg-white/90 px-6 py-14 text-center shadow-xs">
                    <span class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 text-wbb-700">
                        <i data-lucide="newspaper" class="h-7 w-7" aria-hidden="true"></i>
                    </span>
                    <p class="text-sm font-semibold text-slate-600">
                        {{ $hasSearch ? __('site.media.empty_search') : ($status === 'archived' ? __('site.media.empty_archived') : __('site.media.empty')) }}
                    </p>
                </div>
            @endforelse
        </div>

        @if($news->hasPages())
            <div class="mt-8">
                {{ $news->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
