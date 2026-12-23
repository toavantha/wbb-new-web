@extends('layouts.frontend')

@section('title', __('site.titles.procurements'))

@section('content')
<!-- Page Header Banner -->
<div class="wbb-page-hero relative overflow-hidden py-14 text-white lg:py-16">
    @include('frontend.partials.page-hero-bg')
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-amber-300/35 bg-amber-400/15 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-amber-200 backdrop-blur-xs">
                <i data-lucide="scroll-text" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                <span>{{ __('site.procurements.tag') }}</span>
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">
                {{ __('site.procurements.heading') }}
            </h1>
            <p class="mt-3 text-sm leading-relaxed text-sky-100/90 sm:text-base">
                {{ __('site.procurements.summary') }}
            </p>
        </div>
    </div>
</div>

<section class="wbb-page-canvas min-h-[600px] py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="mb-8 flex flex-wrap items-center gap-3">
            <a href="{{ route('procurements', ['status' => 'current', 'category' => $category, 'search' => $search]) }}"
               class="inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-sm font-bold transition {{ $status === 'current' ? 'bg-gradient-to-r from-wbb-900 to-teal-700 text-white shadow-md' : 'border border-slate-200 bg-white text-slate-700 hover:border-blue-200 hover:bg-blue-50' }}">
                <i data-lucide="bell-ring" class="h-4 w-4 {{ $status === 'current' ? 'text-amber-300' : 'text-slate-400' }}"></i>
                <span>{{ __('site.procurements.current_notices') }}</span>
                <span class="ml-1 rounded-full px-2.5 py-0.5 text-xs {{ $status === 'current' ? 'bg-amber-400 font-black text-wbb-950' : 'bg-slate-100 text-slate-700' }}">
                    {{ $currentCount }}
                </span>
            </a>

            <a href="{{ route('procurements', ['status' => 'expired', 'category' => $category, 'search' => $search]) }}"
               class="inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-sm font-bold transition {{ $status === 'expired' ? 'bg-gradient-to-r from-slate-800 to-slate-700 text-white shadow-md' : 'border border-slate-200 bg-white text-slate-700 hover:border-slate-300 hover:bg-slate-100' }}">
                <i data-lucide="archive" class="h-4 w-4 {{ $status === 'expired' ? 'text-amber-300' : 'text-slate-400' }}"></i>
                <span>{{ __('site.procurements.status_expired') }}</span>
                <span class="ml-1 rounded-full px-2.5 py-0.5 text-xs {{ $status === 'expired' ? 'bg-white/20 font-bold text-white' : 'bg-slate-100 text-slate-700' }}">
                    {{ $expiredCount }}
                </span>
            </a>

            <a href="{{ route('procurements', ['status' => 'awards']) }}"
               class="inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-sm font-bold transition {{ $status === 'awards' ? 'bg-gradient-to-r from-amber-500 to-[#cd7213] text-wbb-950 shadow-md' : 'border border-amber-200 bg-white text-[#7c3b06] hover:bg-amber-50' }}">
                <i data-lucide="award" class="h-4 w-4 {{ $status === 'awards' ? 'text-wbb-950' : 'text-[#cd7213]' }}"></i>
                <span>{{ __('site.procurements.contract_awards') }}</span>
                <span class="ml-1 rounded-full px-2.5 py-0.5 text-xs {{ $status === 'awards' ? 'bg-wbb-950/15 font-black text-wbb-950' : 'bg-amber-100 text-[#7c3b06]' }}">
                    {{ $awardCount }}
                </span>
            </a>
        </div>

        @if($status === 'awards')
            <div class="mb-8 rounded-3xl border border-amber-200/80 bg-white/95 p-5 shadow-md">
                <form action="{{ route('procurements') }}" method="GET" class="flex flex-col items-center justify-end gap-4 md:flex-row">
                    <input type="hidden" name="status" value="awards">
                    <div class="relative w-full md:w-72">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <i data-lucide="search" class="h-4 w-4"></i>
                        </div>
                        <input type="text" name="search" value="{{ $search }}" placeholder="{{ __('site.procurements.search_placeholder') }}" class="w-full rounded-full border border-slate-300 bg-slate-50 py-2.5 pr-4 pl-10 text-xs transition focus:border-wbb-600 focus:bg-white focus:ring-2 focus:ring-wbb-600">
                    </div>
                </form>
            </div>

            @if($awards->count() > 0)
                <div class="space-y-5">
                    @foreach($awards as $award)
                        <div class="home-section-card relative overflow-hidden rounded-3xl border border-amber-200/80 bg-white p-6 pl-8 shadow-md hover:border-amber-400 hover:shadow-xl sm:p-7 sm:pl-9">
                            <div class="absolute inset-y-0 left-0 w-1.5 bg-gradient-to-b from-amber-400 to-[#cd7213]" aria-hidden="true"></div>
                            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                                <div class="space-y-2">
                                    <h2 class="text-lg font-extrabold leading-snug text-slate-900 sm:text-xl">{{ $award->localizedTitle() }}</h2>
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-[11px] font-bold text-[#7c3b06]">
                                        <i data-lucide="calendar-days" class="h-3.5 w-3.5"></i>
                                        {{ __('site.procurements.published_date') }}: {{ $award->published_date?->format('d/m/Y') }}
                                    </span>
                                </div>
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('contract-awards.view', $award) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-full border border-slate-300 bg-white px-4 py-2 text-xs font-bold text-slate-700 shadow-xs transition hover:border-wbb-700 hover:text-wbb-800">
                                        <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                        <span>{{ __('site.procurements.view_online') }}</span>
                                    </a>
                                    <a href="{{ route('contract-awards.download', $award) }}" class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-wbb-900 to-teal-700 px-4 py-2 text-xs font-bold text-white shadow-xs transition hover:brightness-110">
                                        <i data-lucide="download" class="h-3.5 w-3.5 text-amber-300"></i>
                                        <span>{{ __('site.procurements.download_document') }}</span>
                                        @if($award->file_size)
                                            <span class="text-[10px] font-normal text-amber-200">({{ $award->file_size }})</span>
                                        @endif
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-8">{{ $awards->links() }}</div>
            @else
                <div class="rounded-3xl border border-dashed border-amber-300/80 bg-white/90 p-12 text-center shadow-sm">
                    <span class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-100 to-orange-100 text-[#cd7213]">
                        <i data-lucide="award" class="h-7 w-7"></i>
                    </span>
                    <h2 class="text-lg font-extrabold text-slate-900">{{ __('site.procurements.no_awards') }}</h2>
                </div>
            @endif
        @else
        <!-- Filters and Search Bar -->
        <div class="mb-8 rounded-3xl border border-emerald-200/70 bg-white/95 p-6 shadow-md backdrop-blur-xs">
            <form action="{{ route('procurements') }}" method="GET" class="flex flex-col items-center justify-between gap-4 md:flex-row">
                <input type="hidden" name="status" value="{{ $status }}">

                <!-- Category Filter Pills -->
                <div class="flex w-full flex-wrap items-center gap-2 md:w-auto">
                    @foreach($categories as $key => $label)
                        <a href="{{ route('procurements', ['status' => $status, 'category' => $key, 'search' => $search]) }}"
                           class="rounded-full px-4 py-1.5 text-xs font-bold transition {{ ($category === $key || (!$category && $key === 'All')) ? 'bg-gradient-to-r from-wbb-900 to-teal-700 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-emerald-50 hover:text-emerald-800' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <!-- Keyword Search -->
                <div class="relative w-full md:w-72">
                    <input type="hidden" name="category" value="{{ $category ?? 'All' }}">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <i data-lucide="search" class="h-4 w-4"></i>
                    </div>
                    <input type="text" name="search" value="{{ $search }}" placeholder="{{ __('site.procurements.search_placeholder') }}" class="w-full rounded-full border border-slate-300 bg-slate-50 py-2.5 pr-4 pl-10 text-xs transition focus:border-wbb-600 focus:bg-white focus:ring-2 focus:ring-wbb-600">
                </div>
            </form>
        </div>

        <!-- Procurement Notices List -->
        @if($procurements->count() > 0)
            <div class="space-y-5">
                @foreach($procurements as $procurement)
                    @php
                        $isExpired = $procurement->isExpired();
                        $isExtended = $procurement->isExtended();
                        $daysDiff = \Carbon\Carbon::today()->diffInDays($procurement->deadline_date, false);
                        $procStyle = match ($procurement->category) {
                            'Procurement Notice' => ['stripe' => 'from-wbb-800 to-blue-500', 'badge' => 'bg-blue-100 text-wbb-800'],
                            'Tender Document' => ['stripe' => 'from-emerald-600 to-teal-500', 'badge' => 'bg-emerald-100 text-emerald-800'],
                            'TOR' => ['stripe' => 'from-violet-600 to-purple-500', 'badge' => 'bg-purple-100 text-purple-800'],
                            default => ['stripe' => 'from-slate-500 to-slate-400', 'badge' => 'bg-slate-100 text-slate-700'],
                        };
                    @endphp
                    <div class="home-section-card relative overflow-hidden rounded-3xl border border-slate-200/90 bg-white p-6 pl-8 shadow-md hover:border-slate-300 hover:shadow-xl sm:p-7 sm:pl-9">
                        <div class="absolute inset-y-0 left-0 w-1.5 bg-gradient-to-b {{ $procStyle['stripe'] }}" aria-hidden="true"></div>
                        <div class="flex flex-col justify-between gap-4 border-b border-slate-100 pb-4 lg:flex-row lg:items-start">
                            <div class="flex-1 space-y-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-full px-3 py-0.5 text-[10px] font-extrabold uppercase tracking-wider {{ $procStyle['badge'] }}">
                                        {{ $procurement->category }}
                                    </span>

                                    @if($procurement->reference_no)
                                        <span class="rounded-md bg-slate-100 px-2.5 py-0.5 font-mono text-[11px] font-semibold text-slate-600">
                                            {{ $procurement->reference_no }}
                                        </span>
                                    @endif

                                    @if($isExtended && ! $isExpired)
                                        <span class="inline-flex items-center gap-1 rounded-full border border-amber-300 bg-amber-100 px-2.5 py-0.5 text-[10px] font-bold text-[#7c3b06]">
                                            <i data-lucide="clock-alert" class="h-3 w-3 text-[#cd7213]"></i>
                                            {{ __('site.procurements.status_extended') }}
                                        </span>
                                    @endif
                                </div>

                                <h2 class="text-lg font-extrabold leading-snug text-slate-900 sm:text-xl">
                                    {{ $procurement->localizedTitle() }}
                                </h2>

                                @if($procurement->localizedDescription())
                                    <p class="max-w-4xl text-sm leading-relaxed text-slate-600">
                                        {{ $procurement->localizedDescription() }}
                                    </p>
                                @endif
                            </div>

                            <!-- Deadline Information Card -->
                            <div class="shrink-0 rounded-2xl bg-slate-50 p-3 lg:bg-transparent lg:p-0 lg:text-right">
                                @if($isExpired)
                                    <div class="inline-flex items-center gap-1.5 rounded-full border border-rose-200 bg-rose-50 px-3.5 py-1.5 text-[11px] font-bold text-rose-700">
                                        <i data-lucide="calendar-x" class="h-3.5 w-3.5 text-rose-500"></i>
                                        <span>{{ __('site.procurements.closed') }}: {{ $procurement->deadline_date->format('d/m/Y') }}</span>
                                    </div>
                                @else
                                    <div class="space-y-1">
                                        <div class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-[11px] font-bold {{ $daysDiff <= 3 ? 'border border-amber-300 bg-amber-100 text-[#7c3b06]' : 'border border-emerald-200 bg-emerald-50 text-emerald-800' }}">
                                            <i data-lucide="calendar" class="h-3.5 w-3.5"></i>
                                            <span>
                                                @if($isExtended)
                                                    {{ __('site.procurements.extended_deadline') }}: {{ $procurement->deadline_date->format('d/m/Y') }}
                                                @else
                                                    {{ __('site.procurements.deadline') }}: {{ $procurement->deadline_date->format('d/m/Y') }}
                                                @endif
                                            </span>
                                        </div>

                                        @if($isExtended && $procurement->original_deadline_date)
                                            <div class="text-[10px] text-slate-400">
                                                {{ __('site.procurements.original_deadline') }}: <span class="line-through">{{ $procurement->original_deadline_date->format('d/m/Y') }}</span>
                                            </div>
                                        @endif

                                        <div class="text-[11px] font-bold {{ $daysDiff <= 3 ? 'text-rose-600' : 'text-emerald-700' }}">
                                            @if($daysDiff === 0)
                                                {{ __('site.procurements.closing_today') }}
                                            @else
                                                {{ __('site.procurements.days_remaining', ['days' => $daysDiff]) }}
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Footer Details & Download Actions -->
                        <div class="flex flex-col justify-between gap-3 pt-4 text-xs sm:flex-row sm:items-center">
                            <div class="flex flex-wrap items-center gap-3 text-[11px] text-slate-500">
                                <span class="flex items-center gap-1 font-medium">
                                    <i data-lucide="calendar-days" class="h-3.5 w-3.5 text-slate-400"></i>
                                    {{ __('site.procurements.published_date') }}: {{ $procurement->published_date ? $procurement->published_date->format('d/m/Y') : '-' }}
                                </span>

                                @php
                                    $hasEn = !empty($procurement->file_path);
                                    $hasSi = !empty($procurement->file_path_si);
                                    $hasTa = !empty($procurement->file_path_ta);
                                    $multiLang = ($hasEn + $hasSi + $hasTa) > 1;
                                @endphp

                                @if($multiLang)
                                    <span class="text-slate-300">•</span>
                                    <span class="flex items-center gap-1 font-medium">
                                        <span>{{ __('site.procurements.available_languages') }}:</span>
                                        @if($hasEn)
                                            <a href="{{ route('procurements.view', [$procurement, 'en']) }}" target="_blank" rel="noopener" class="rounded-md bg-blue-50 px-1.5 py-0.5 text-[10px] font-bold text-wbb-800 hover:bg-blue-100" title="View English Document">EN</a>
                                        @endif
                                        @if($hasSi)
                                            <a href="{{ route('procurements.view', [$procurement, 'si']) }}" target="_blank" rel="noopener" class="rounded-md bg-amber-50 px-1.5 py-0.5 text-[10px] font-bold text-[#7c3b06] hover:bg-amber-100" title="View Sinhala Document">SI</a>
                                        @endif
                                        @if($hasTa)
                                            <a href="{{ route('procurements.view', [$procurement, 'ta']) }}" target="_blank" rel="noopener" class="rounded-md bg-teal-50 px-1.5 py-0.5 text-[10px] font-bold text-teal-800 hover:bg-teal-100" title="View Tamil Document">TA</a>
                                        @endif
                                    </span>
                                @endif
                            </div>

                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('procurements.view', [$procurement, app()->getLocale()]) }}"
                                   target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-1.5 rounded-full border border-slate-300 bg-white px-4 py-2 text-xs font-bold text-slate-700 shadow-xs transition hover:border-wbb-700 hover:text-wbb-800">
                                    <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                    <span>{{ __('site.procurements.view_online') }}</span>
                                </a>

                                <a href="{{ route('procurements.download', [$procurement, app()->getLocale()]) }}"
                                   class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-wbb-900 to-teal-700 px-4 py-2 text-xs font-bold text-white shadow-xs transition hover:brightness-110">
                                    <i data-lucide="download" class="h-3.5 w-3.5 text-amber-300"></i>
                                    <span>{{ __('site.procurements.download_document') }}</span>
                                    @if($procurement->localizedFileSize())
                                        <span class="text-[10px] font-normal text-amber-200">({{ $procurement->localizedFileSize() }})</span>
                                    @endif
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $procurements->links() }}
            </div>
        @else
            <div class="rounded-3xl border border-dashed border-emerald-200 bg-white/90 p-12 text-center shadow-sm">
                <span class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-100 to-teal-100 text-emerald-700">
                    <i data-lucide="clipboard-list" class="h-7 w-7"></i>
                </span>
                <h2 class="text-lg font-extrabold text-slate-900">
                    {{ $status === 'current' ? __('site.procurements.no_current') : __('site.procurements.no_expired') }}
                </h2>
                <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">
                    {{ __('site.procurements.summary') }}
                </p>
            </div>
        @endif
        @endif
    </div>
</section>
@endsection
