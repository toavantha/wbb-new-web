@extends('layouts.frontend')

@section('title', __('site.titles.publications'))

@section('content')
<!-- Page Header -->
<div class="wbb-page-hero relative overflow-hidden py-14 text-white lg:py-16">
    @include('frontend.partials.page-hero-bg')
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-amber-300/35 bg-amber-400/15 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-amber-200 backdrop-blur-xs">
                <i data-lucide="book-open" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                <span>{{ __('site.publications.documentation') }}</span>
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">{{ __('site.publications.heading') }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-sky-100/90 sm:text-base">
                {{ __('site.publications.summary') }}
            </p>
        </div>
    </div>
</div>

<section class="wbb-page-canvas min-h-[600px] py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <!-- Search and Filter Bar -->
        <div class="mb-8 rounded-3xl border border-indigo-200/70 bg-white/95 p-6 shadow-md backdrop-blur-xs">
            <form action="{{ route('publications') }}" method="GET" class="flex flex-col items-center justify-between gap-4 md:flex-row">
                <!-- Category Filter Pills -->
                <div class="flex w-full flex-wrap items-center gap-2 md:w-auto">
                    @foreach($categories as $key => $label)
                        <a href="{{ route('publications', ['category' => $key, 'search' => $search]) }}" class="rounded-full px-4 py-1.5 text-xs font-bold transition {{ ($category === $key || (!$category && $key === 'All')) ? 'bg-gradient-to-r from-wbb-900 to-teal-700 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-indigo-50 hover:text-indigo-800' }}">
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
                    <input type="text" name="search" value="{{ $search }}" placeholder="{{ __('site.publications.search') }}" class="w-full rounded-full border border-slate-300 bg-slate-50 py-2.5 pr-4 pl-10 text-xs transition focus:border-wbb-600 focus:bg-white focus:ring-2 focus:ring-wbb-600">
                </div>
            </form>
        </div>

        @if($showingForms)
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse($publications as $item)
                    <div class="home-section-card group relative flex flex-col justify-between overflow-hidden rounded-3xl border border-amber-200/70 bg-white p-6 shadow-md hover:border-amber-400 hover:shadow-xl">
                        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-amber-400 via-[#cd7213] to-teal-500" aria-hidden="true"></div>
                        <div>
                            <div class="mb-3 flex items-center justify-between gap-2">
                                <span class="rounded-full bg-amber-100 px-3 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-[#7c3b06]">
                                    {{ $item->categoryLabel() }}
                                </span>
                                <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-[10px] font-bold text-indigo-700">
                                    {{ $item->language }}
                                </span>
                            </div>
                            <h2 class="mb-2 text-base font-extrabold leading-snug text-slate-900 transition group-hover:text-wbb-700">
                                {{ $item->title }}
                            </h2>
                            @if($item->description)
                                <p class="mb-4 text-sm leading-relaxed text-slate-600">{{ $item->description }}</p>
                            @endif
                        </div>
                        <div class="flex items-center justify-between border-t border-slate-100 pt-4">
                            <div class="text-[11px] font-medium text-slate-500">
                                {{ $item->file_size ?? __('site.downloads.pdf') }} @if($item->published_date) &bull; {{ $item->published_date->format('d/m/Y') }} @endif
                            </div>
                            <a href="{{ $item->file_url ?? '#' }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-wbb-900 to-teal-700 px-3.5 py-2 text-xs font-bold text-white shadow-sm transition hover:brightness-110">
                                <i data-lucide="download" class="h-3.5 w-3.5 text-amber-300"></i>
                                <span>{{ __('site.downloads.download_pdf') }}</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full rounded-3xl border border-dashed border-slate-300 bg-white/90 py-14 text-center text-sm font-medium text-slate-600">
                        {{ __('site.downloads.empty') }}
                    </div>
                @endforelse
            </div>

            @if($publications->hasPages())
                <div class="mt-8">
                    {{ $publications->links() }}
                </div>
            @endif
        @elseif($category === 'Welfare Benefits Act')
            <div class="mx-auto max-w-7xl space-y-6">
                @forelse($publications as $doc)
                    @php
                        $documentPath = $doc->file_path ?: parse_url($doc->getRawOriginal('file_url') ?? '', PHP_URL_PATH);
                        $isPdf = strtolower(pathinfo($documentPath ?: '', PATHINFO_EXTENSION)) === 'pdf';
                        $canViewDocument = ! empty($documentPath);
                        $viewUrl = $isPdf
                            ? route('publications.download', $doc->id)
                            : route('publications.download', ['publication' => $doc->id, 'view' => 1]);
                        $downloadUrl = route('publications.download', ['publication' => $doc->id, 'download' => 1]);
                    @endphp
                    <article class="relative overflow-hidden rounded-3xl border border-indigo-200/80 bg-white p-6 shadow-lg sm:p-8">
                        <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-wbb-900 via-indigo-600 to-teal-500" aria-hidden="true"></div>
                        <h2 class="text-xl font-extrabold text-slate-900">{{ $doc->title }}</h2>
                        @if($doc->description)
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $doc->description }}</p>
                        @endif
                        <p class="mt-4 inline-flex flex-wrap rounded-full bg-indigo-50 px-3.5 py-1 text-xs font-semibold text-indigo-800">
                            {{ collect([$doc->document_number, $doc->language, $doc->published_date?->format('d/m/Y'), $doc->file_size])->filter()->implode(' • ') }}
                        </p>
                        @if($canViewDocument && $isPdf)
                            <iframe
                                src="{{ $viewUrl }}"
                                title="{{ $doc->title }}"
                                class="mt-6 h-[75vh] w-full rounded-2xl border border-slate-200 bg-white shadow-sm"
                            ></iframe>
                        @endif
                        <div class="mt-6 flex flex-wrap items-center gap-2.5">
                            @if($canViewDocument && ! $isPdf)
                                <a href="{{ $viewUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-full border border-slate-300 bg-white px-4 py-2 text-xs font-bold text-slate-700 transition hover:border-wbb-700 hover:text-wbb-800">
                                    <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                    <span>{{ __('site.publications.view') }}</span>
                                </a>
                            @endif
                            <a href="{{ $downloadUrl }}" class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-wbb-900 to-teal-700 px-5 py-2 text-xs font-bold text-white shadow-sm transition hover:brightness-110">
                                <i data-lucide="download" class="h-3.5 w-3.5 text-amber-300"></i>
                                <span>{{ __('site.publications.download') }}</span>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="rounded-3xl border border-dashed border-indigo-200 bg-white/90 px-6 py-12 text-center text-sm font-medium text-slate-600 shadow-xs">
                        {{ __('site.publications.empty') }}
                    </div>
                @endforelse
            </div>
        @else
        <!-- Publications Table / List -->
        <div class="overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-lg">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="wbb-table-head text-[11px] font-bold uppercase tracking-wider text-white">
                        <tr>
                            <th class="px-6 py-4">{{ __('site.publications.title') }}</th>
                            <th class="px-4 py-4">{{ __('site.publications.category') }}</th>
                            <th class="px-4 py-4">{{ __('site.publications.reference') }}</th>
                            <th class="px-4 py-4">{{ __('site.publications.language') }}</th>
                            <th class="px-4 py-4">{{ __('site.publications.date') }}</th>
                            <th class="px-6 py-4 text-right">{{ __('site.publications.action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($publications as $doc)
                            @php
                                $catBadge = match ($doc->category) {
                                    'Gazettes' => 'bg-amber-100 text-[#7c3b06]',
                                    'Annual Reports' => 'bg-emerald-100 text-emerald-800',
                                    'Training Materials' => 'bg-violet-100 text-violet-800',
                                    'Welfare Benefits Act' => 'bg-indigo-100 text-indigo-800',
                                    default => 'bg-sky-100 text-sky-800',
                                };
                            @endphp
                            <tr class="transition hover:bg-blue-50/40">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-bold text-slate-900">{{ $doc->title }}</div>
                                    @if($doc->description)
                                        <div class="mt-0.5 line-clamp-1 text-[11px] text-slate-500">{{ $doc->description }}</div>
                                    @endif
                                    @if($doc->file_size)
                                        <div class="mt-0.5 text-[10px] font-semibold text-teal-700">{{ $doc->file_size }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-4">
                                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider {{ $catBadge }}">
                                        {{ $doc->categoryLabel() }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 font-mono text-slate-600">
                                    {{ $doc->document_number ?? '-' }}
                                </td>
                                <td class="px-4 py-4">
                                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-semibold text-slate-700">
                                        {{ $doc->language }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 font-medium text-slate-600">
                                    {{ $doc->published_date ? $doc->published_date->format('d/m/Y') : '-' }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @php
                                        $documentPath = $doc->file_path ?: parse_url($doc->getRawOriginal('file_url') ?? '', PHP_URL_PATH);
                                        $isPdf = strtolower(pathinfo($documentPath ?: '', PATHINFO_EXTENSION)) === 'pdf';
                                        $canViewDocument = ! empty($documentPath);
                                        $viewUrl = $isPdf
                                            ? route('publications.download', $doc->id)
                                            : route('publications.download', ['publication' => $doc->id, 'view' => 1]);
                                        $downloadUrl = route('publications.download', ['publication' => $doc->id, 'download' => 1]);
                                    @endphp
                                    <div class="inline-flex items-center gap-2">
                                        @if($canViewDocument)
                                            <a href="{{ $viewUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs font-bold text-slate-700 transition hover:border-wbb-700 hover:bg-blue-50 hover:text-wbb-800">
                                                <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                                <span>{{ __('site.publications.view') }}</span>
                                            </a>
                                        @endif
                                        <a href="{{ $downloadUrl }}" class="inline-flex items-center gap-1.5 rounded-xl bg-gradient-to-r from-wbb-900 to-wbb-700 px-3 py-1.5 text-xs font-bold text-white shadow-xs transition hover:brightness-110">
                                            <i data-lucide="download" class="h-3.5 w-3.5 text-amber-300"></i>
                                            <span>{{ __('site.publications.download') }}</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-sm font-medium text-slate-500">
                                    {{ __('site.publications.empty') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($publications->hasPages())
                <div class="border-t border-slate-200 bg-slate-50/70 p-4">
                    {{ $publications->links() }}
                </div>
            @endif
        </div>
        @endif
    </div>
</section>
@endsection
