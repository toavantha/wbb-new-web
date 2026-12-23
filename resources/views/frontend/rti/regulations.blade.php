@extends('layouts.frontend')

@section('title', __('site.titles.rti_regulations'))

@section('content')
<div class="wbb-page-hero relative overflow-hidden py-14 text-white lg:py-16">
    @include('frontend.partials.page-hero-bg')
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-amber-300/35 bg-amber-400/15 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-amber-200 backdrop-blur-xs">
                <i data-lucide="scale" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                <span>{{ __('site.rti.eyebrow') }}</span>
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">{{ __('site.nav.rti_regulations') }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-sky-100/90 sm:text-base">{{ __('site.rti.regulations_summary') }}</p>
        </div>
    </div>
</div>

<section class="wbb-page-canvas min-h-[600px] py-14">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        @if($documents->isEmpty())
            <div class="rounded-3xl border border-dashed border-emerald-200 bg-white/90 p-12 text-center shadow-sm">
                <span class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-100 to-teal-100 text-emerald-700">
                    <i data-lucide="file-text" class="h-7 w-7"></i>
                </span>
                <h2 class="text-lg font-extrabold text-slate-900">{{ __('site.rti.document_empty') }}</h2>
                <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">{{ __('site.rti.document_empty_text') }}</p>
            </div>
        @else
            @if($showingEnglishRegulations)
                <p class="mb-5 rounded-2xl border border-amber-300/80 border-l-4 border-l-amber-500 bg-gradient-to-r from-amber-50 to-white px-5 py-3.5 text-sm font-medium text-slate-900 shadow-xs">{{ __('site.rti.english_fallback') }}</p>
            @endif

            <div class="grid items-start gap-6 lg:grid-cols-[19rem_minmax(0,1fr)]">
                <ul class="space-y-3">
                    @foreach($documents as $document)
                        <li class="home-section-card rounded-2xl border p-4 shadow-sm transition {{ $selectedDocument?->is($document) ? 'border-wbb-700 bg-gradient-to-r from-blue-50 to-teal-50/70 ring-2 ring-wbb-700/20' : 'border-slate-200 bg-white hover:border-blue-200' }}">
                            <a href="{{ route('rti.regulations', ['document' => $document->id]) }}" @if($selectedDocument?->is($document)) aria-current="true" @endif class="block text-sm font-extrabold text-slate-900 hover:text-wbb-800">
                                {{ $document->title }}
                            </a>
                            <a href="{{ route('rti.regulations.download', $document) }}" class="mt-2.5 inline-flex items-center gap-1.5 rounded-full bg-wbb-900 px-3 py-1 text-[11px] font-bold text-white transition hover:bg-wbb-700">
                                <i data-lucide="download" class="h-3 w-3 text-amber-300"></i>
                                <span>{{ __('site.rti.download') }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>

                @if($selectedDocument instanceof \App\Models\RtiRegulationDocument)
                    <div class="overflow-hidden rounded-3xl border border-emerald-200/80 bg-white p-2 shadow-xl">
                        <iframe
                            src="{{ route('rti.regulations.file', $selectedDocument) }}"
                            title="{{ $selectedDocument->title }}"
                            class="h-[75vh] w-full rounded-2xl border border-slate-100 bg-white"
                        ></iframe>
                    </div>
                @endif
            </div>
        @endif
    </div>
</section>
@endsection
