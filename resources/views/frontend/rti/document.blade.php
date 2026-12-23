@extends('layouts.frontend')

@section('title', __('site.titles.'.\App\Models\RtiDocument::titleKey($section)))

@section('content')
@php
    $titleKey = \App\Models\RtiDocument::titleKey($section);
    $summaryKey = \App\Models\RtiDocument::summaryKey($section);
    $viewerLocale = in_array(app()->getLocale(), ['si', 'ta'], true) ? app()->getLocale() : 'en';
    $hasDocument = $rtiDocument instanceof \App\Models\RtiDocument && is_string($rtiDocument->filePath($viewerLocale));
@endphp
<div class="wbb-page-hero relative overflow-hidden py-14 text-white lg:py-16">
    @include('frontend.partials.page-hero-bg')
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-amber-300/35 bg-amber-400/15 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-amber-200 backdrop-blur-xs">
                <i data-lucide="scale" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                <span>{{ __('site.rti.eyebrow') }}</span>
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">{{ __('site.nav.'.$titleKey) }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-sky-100/90 sm:text-base">{{ __('site.rti.'.$summaryKey) }}</p>
        </div>
    </div>
</div>

<section class="wbb-page-canvas min-h-[600px] py-14">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        @if($hasDocument)
            <div class="mb-5 flex justify-end">
                <a href="{{ route('rti.download', ['section' => $section, 'locale' => $viewerLocale]) }}" class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-wbb-900 to-teal-700 px-6 py-3 text-sm font-bold text-white shadow-md transition hover:brightness-110">
                    <i data-lucide="download" class="h-4 w-4 text-amber-300"></i>
                    <span>{{ __('site.rti.download') }}</span>
                </a>
            </div>
            <div class="overflow-hidden rounded-3xl border border-emerald-200/80 bg-white p-2 shadow-xl">
                <iframe
                    src="{{ route('rti.file', ['section' => $section, 'locale' => $viewerLocale]) }}"
                    title="{{ __('site.nav.'.$titleKey) }}"
                    class="h-[75vh] w-full rounded-2xl border border-slate-100 bg-white"
                ></iframe>
            </div>
        @else
            <div class="rounded-3xl border border-dashed border-emerald-200 bg-white/90 p-12 text-center shadow-sm">
                <span class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-100 to-teal-100 text-emerald-700">
                    <i data-lucide="file-text" class="h-7 w-7"></i>
                </span>
                <h2 class="text-lg font-extrabold text-slate-900">{{ __('site.rti.document_empty') }}</h2>
                <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">{{ __('site.rti.document_empty_text') }}</p>
            </div>
        @endif
    </div>
</section>
@endsection
