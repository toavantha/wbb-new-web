@extends('layouts.frontend')

@section('title', __('site.titles.media'))

@section('content')
<!-- Page Header -->
<div class="bg-gradient-to-r from-wbb-gradient-edge via-wbb-gradient-mid to-wbb-gradient-edge text-white py-12 lg:py-14 border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold tracking-widest uppercase bg-amber-400/15 text-amber-300 border border-amber-400/30 mb-3">{{ __('site.media.public_information') }}</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">{{ __('site.media.heading') }}</h1>
            <p class="text-sm sm:text-base text-slate-200 mt-2 leading-relaxed">
                {{ __('site.media.summary') }}
            </p>
        </div>
    </div>
</div>

<section class="py-12 bg-slate-50 min-h-[600px]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @php
            $searchQuery = array_filter([
                'name' => $name !== '' ? $name : null,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
            ]);
            $hasSearch = $searchQuery !== [];
        @endphp

        <!-- Category Filter -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-xs mb-8 flex flex-col gap-4">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider mr-2">{{ __('site.media.filter') }}</span>
                <a href="{{ route('media', $searchQuery) }}" class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition {{ $status !== 'archived' && (! $category || $category === 'All') ? 'bg-wbb-800 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    {{ __('site.media.categories.all') }}
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('media', [...$searchQuery, 'category' => $cat]) }}" class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition {{ $status !== 'archived' && $category === $cat ? 'bg-wbb-800 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        {{ \App\Models\NewsItem::categoryLabelFor($cat) }}
                    </a>
                @endforeach
                <a href="{{ route('media', [...$searchQuery, 'status' => 'archived']) }}" class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition {{ $status === 'archived' ? 'bg-wbb-800 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    {{ __('site.media.categories.archived_news') }}
                </a>
            </div>

            <form action="{{ route('media') }}" method="GET" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
                @if($status === 'archived')
                    <input type="hidden" name="status" value="archived">
                @elseif(is_string($category) && $category !== '' && $category !== 'All')
                    <input type="hidden" name="category" value="{{ $category }}">
                @endif

                <div class="flex flex-col gap-1 lg:col-span-4">
                    <label for="news-name" class="text-xs font-bold text-slate-500">{{ __('site.media.search_name') }}</label>
                    <input id="news-name" type="search" name="name" value="{{ old('name', $name) }}" maxlength="200" placeholder="{{ __('site.media.search_name_placeholder') }}" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs text-slate-800 focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600">
                </div>
                <div class="flex flex-col gap-1 lg:col-span-3">
                    <label for="news-date-from" class="text-xs font-bold text-slate-500">{{ __('site.media.date_from') }}</label>
                    <x-date-input id="news-date-from" name="date_from" :value="old('date_from', $dateFrom)" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs text-slate-800 focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600" />
                </div>
                <div class="flex flex-col gap-1 lg:col-span-3">
                    <label for="news-date-to" class="text-xs font-bold text-slate-500">{{ __('site.media.date_to') }}</label>
                    <x-date-input id="news-date-to" name="date_to" :value="old('date_to', $dateTo)" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs text-slate-800 focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600" />
                </div>
                <div class="flex gap-2 lg:col-span-2">
                    <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-xl bg-wbb-800 px-4 py-2 text-xs font-bold text-white transition hover:bg-wbb-700">
                        {{ __('site.media.search') }}
                    </button>
                    @if($hasSearch)
                        <a href="{{ route('media', array_filter(['status' => $status === 'archived' ? 'archived' : null, 'category' => $status !== 'archived' && is_string($category) && $category !== '' && $category !== 'All' ? $category : null])) }}" class="inline-flex flex-1 items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-100">
                            {{ __('site.media.clear') }}
                        </a>
                    @endif
                </div>
            </form>

            @if($errors->any())
                <div class="flex flex-col gap-1 text-xs font-semibold text-rose-700">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- News Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($news as $item)
                <article class="bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-xs hover:shadow-md transition flex flex-col justify-between group">
                    <div>
                        <div class="h-48 bg-slate-200 overflow-hidden relative">
                            <img src="{{ $item->localizedMainImageUrl() ?? 'http://wbb.gov.lk/assets/img/sliderimgone.jpg' }}" alt="{{ $item->localized('title') }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            <span class="absolute top-3 left-3 bg-wbb-900/90 text-amber-300 text-[10px] font-bold px-2.5 py-1 rounded-md backdrop-blur-xs">
                                {{ $item->categoryLabel() }}
                            </span>
                        </div>
                        <div class="p-6">
                            <div class="text-[11px] text-slate-400 font-medium mb-1.5 flex items-center gap-1">
                                <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                                <span>{{ $item->published_date ? $item->published_date->format('d/m/Y') : __('site.media.recent') }}</span>
                            </div>
                            <h3 class="font-bold text-base text-slate-900 mb-2 line-clamp-2 group-hover:text-wbb-700 transition">
                                <a href="{{ route('media.detail', $item->slug) }}">{{ $item->localized('title') }}</a>
                            </h3>
                            <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">
                                {{ $item->localized('excerpt') }}
                            </p>
                        </div>
                    </div>
                    <div class="p-6 pt-0">
                        <a href="{{ route('media.detail', $item->slug) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-wbb-700 hover:text-wbb-900">
                            <span>{{ __('site.media.read_full') }}</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-3 text-center py-12 text-slate-500 text-sm">
                    {{ $hasSearch ? __('site.media.empty_search') : ($status === 'archived' ? __('site.media.empty_archived') : __('site.media.empty')) }}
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
