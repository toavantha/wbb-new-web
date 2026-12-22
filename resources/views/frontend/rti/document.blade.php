@extends('layouts.frontend')

@section('title', __('site.titles.'.\App\Models\RtiDocument::titleKey($section)))

@section('content')
@php
    $titleKey = \App\Models\RtiDocument::titleKey($section);
    $summaryKey = \App\Models\RtiDocument::summaryKey($section);
    $viewerLocale = in_array(app()->getLocale(), ['si', 'ta'], true) ? app()->getLocale() : 'en';
    $hasDocument = $rtiDocument instanceof \App\Models\RtiDocument && is_string($rtiDocument->filePath($viewerLocale));
@endphp
<div class="border-b border-slate-800 bg-gradient-to-r from-wbb-gradient-edge via-wbb-gradient-mid to-wbb-gradient-edge py-12 text-white lg:py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-3 inline-flex items-center rounded-full border border-amber-400/30 bg-amber-400/15 px-3 py-1 text-xs font-bold uppercase tracking-widest text-amber-300">{{ __('site.rti.eyebrow') }}</span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">{{ __('site.nav.'.$titleKey) }}</h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-200 sm:text-base">{{ __('site.rti.'.$summaryKey) }}</p>
        </div>
    </div>
</div>

<section class="min-h-[600px] bg-slate-50 py-12">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        @if($hasDocument)
            <div class="mb-4 flex justify-end">
                <a href="{{ route('rti.download', ['section' => $section, 'locale' => $viewerLocale]) }}" class="inline-flex items-center gap-2 rounded-xl bg-wbb-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-wbb-700">
                    <i data-lucide="download" class="h-4 w-4"></i>
                    <span>{{ __('site.rti.download') }}</span>
                </a>
            </div>
            <iframe
                src="{{ route('rti.file', ['section' => $section, 'locale' => $viewerLocale]) }}"
                title="{{ __('site.nav.'.$titleKey) }}"
                class="h-[75vh] w-full rounded-2xl border border-slate-200 bg-white shadow-xs"
            ></iframe>
        @else
            <div class="rounded-2xl border border-slate-200 bg-white p-12 text-center shadow-xs">
                <i data-lucide="file-text" class="mx-auto mb-3 h-12 w-12 text-slate-400"></i>
                <h2 class="text-lg font-bold text-slate-900">{{ __('site.rti.document_empty') }}</h2>
                <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">{{ __('site.rti.document_empty_text') }}</p>
            </div>
        @endif
    </div>
</section>
@endsection
