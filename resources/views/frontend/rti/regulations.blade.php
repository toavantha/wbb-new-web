@extends('layouts.frontend')

@section('title', __('site.titles.rti_regulations'))

@section('content')
<div class="border-b border-slate-800 bg-gradient-to-r from-wbb-gradient-edge via-wbb-gradient-mid to-wbb-gradient-edge py-12 text-white lg:py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-3 inline-flex items-center rounded-full border border-amber-400/30 bg-amber-400/15 px-3 py-1 text-xs font-bold uppercase tracking-widest text-amber-300">{{ __('site.rti.eyebrow') }}</span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">{{ __('site.nav.rti_regulations') }}</h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-200 sm:text-base">{{ __('site.rti.regulations_summary') }}</p>
        </div>
    </div>
</div>

<section class="min-h-[600px] bg-slate-50 py-12">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        @if($documents->isEmpty())
            <div class="rounded-2xl border border-slate-200 bg-white p-12 text-center shadow-xs">
                <i data-lucide="file-text" class="mx-auto mb-3 h-12 w-12 text-slate-400"></i>
                <h2 class="text-lg font-bold text-slate-900">{{ __('site.rti.document_empty') }}</h2>
                <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">{{ __('site.rti.document_empty_text') }}</p>
            </div>
        @else
            @if($showingEnglishRegulations)
                <p class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-950">{{ __('site.rti.english_fallback') }}</p>
            @endif

            <div class="grid items-start gap-6 lg:grid-cols-[18rem_minmax(0,1fr)]">
                <ul class="space-y-2">
                    @foreach($documents as $document)
                        <li class="rounded-2xl border border-slate-200 bg-white p-3 shadow-xs {{ $selectedDocument?->is($document) ? 'ring-2 ring-wbb-800' : '' }}">
                            <a href="{{ route('rti.regulations', ['document' => $document->id]) }}" @if($selectedDocument?->is($document)) aria-current="true" @endif class="block text-sm font-bold text-slate-900 hover:text-wbb-800">
                                {{ $document->title }}
                            </a>
                            <a href="{{ route('rti.regulations.download', $document) }}" class="mt-2 inline-flex items-center gap-1.5 text-xs font-bold text-wbb-800 hover:text-wbb-700">
                                <i data-lucide="download" class="h-3.5 w-3.5"></i>
                                <span>{{ __('site.rti.download') }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>

                @if($selectedDocument instanceof \App\Models\RtiRegulationDocument)
                    <iframe
                        src="{{ route('rti.regulations.file', $selectedDocument) }}"
                        title="{{ $selectedDocument->title }}"
                        class="h-[75vh] w-full rounded-2xl border border-slate-200 bg-white shadow-xs"
                    ></iframe>
                @endif
            </div>
        @endif
    </div>
</section>
@endsection
