@extends('layouts.frontend')

@section('title', __('site.titles.careers'))

@section('content')
<!-- Page Header -->
<div class="wbb-page-hero relative overflow-hidden py-14 text-white lg:py-16">
    @include('frontend.partials.page-hero-bg')
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-amber-300/35 bg-amber-400/15 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-amber-200 backdrop-blur-xs">
                <i data-lucide="briefcase" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                <span>{{ __('site.careers.opportunities') }}</span>
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">{{ __('site.careers.heading') }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-sky-100/90 sm:text-base">
                {{ __('site.careers.summary') }}
            </p>
        </div>
    </div>
</div>

<section class="wbb-page-canvas min-h-[600px] py-14">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-wrap items-center gap-3">
            <a href="{{ route('careers', ['status' => 'current']) }}" class="inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-sm font-bold transition {{ $status === 'current' ? 'bg-gradient-to-r from-wbb-900 to-teal-700 text-white shadow-md' : 'border border-slate-200 bg-white text-slate-700 hover:border-blue-200 hover:bg-blue-50' }}">
                <i data-lucide="briefcase" class="h-4 w-4 {{ $status === 'current' ? 'text-amber-300' : 'text-slate-400' }}"></i>
                <span>{{ __('site.careers.open_vacancies') }}</span>
                <span class="ml-1 rounded-full px-2.5 py-0.5 text-xs {{ $status === 'current' ? 'bg-amber-400 font-black text-wbb-950' : 'bg-slate-100 text-slate-700' }}">{{ $currentCount }}</span>
            </a>
            <a href="{{ route('careers', ['status' => 'expired']) }}" class="inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-sm font-bold transition {{ $status === 'expired' ? 'bg-gradient-to-r from-slate-800 to-slate-700 text-white shadow-md' : 'border border-slate-200 bg-white text-slate-700 hover:border-slate-300 hover:bg-slate-100' }}">
                <i data-lucide="archive" class="h-4 w-4 {{ $status === 'expired' ? 'text-amber-300' : 'text-slate-400' }}"></i>
                <span>{{ __('site.careers.expired_vacancies') }}</span>
                <span class="ml-1 rounded-full px-2.5 py-0.5 text-xs {{ $status === 'expired' ? 'bg-white/20 font-bold text-white' : 'bg-slate-100 text-slate-700' }}">{{ $expiredCount }}</span>
            </a>
        </div>

        @if($careers->count() > 0)
            <div class="space-y-6">
                @foreach($careers as $job)
                    <div class="home-section-card relative overflow-hidden rounded-3xl border border-slate-200/90 bg-white p-6 pl-8 shadow-md hover:border-blue-300 hover:shadow-xl sm:p-8 sm:pl-9">
                        <div class="absolute inset-y-0 left-0 w-1.5 bg-gradient-to-b from-wbb-800 via-teal-500 to-amber-400" aria-hidden="true"></div>
                        <div class="flex flex-col justify-between gap-4 border-b border-slate-100 pb-5 sm:flex-row sm:items-start">
                            <div>
                                <div class="mb-2.5 flex flex-wrap items-center gap-2">
                                    <span class="rounded-full bg-blue-100 px-3 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-wbb-800">
                                        {{ $job->employment_type }}
                                    </span>
                                    <span class="rounded-full bg-teal-50 px-3 py-0.5 text-[10px] font-bold text-teal-800">
                                        {{ $job->department }}
                                    </span>
                                    @if($job->isExtended())
                                        <span class="inline-flex items-center gap-1 rounded-full border border-amber-300 bg-amber-100 px-2.5 py-0.5 text-[10px] font-bold text-[#7c3b06]">
                                            <i data-lucide="clock-alert" class="h-3 w-3 text-[#cd7213]"></i>
                                            {{ __('site.careers.extended') }}
                                        </span>
                                    @endif
                                </div>
                                <h2 class="text-xl font-extrabold text-slate-900">{{ $job->title }}</h2>
                                <div class="mt-2 flex flex-wrap items-center gap-3 text-xs font-medium text-slate-600">
                                    <span class="inline-flex items-center gap-1"><i data-lucide="map-pin" class="h-3.5 w-3.5 text-[#cd7213]"></i>{{ $job->location }}</span>
                                    @if($job->salary_scale)
                                        <span class="inline-flex items-center gap-1"><i data-lucide="award" class="h-3.5 w-3.5 text-emerald-600"></i>{{ $job->salary_scale }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="shrink-0 sm:text-right">
                                <span class="mb-1 inline-flex rounded-full border border-rose-200 bg-rose-50 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-rose-700">
                                    {{ __('site.careers.deadline') }} {{ $job->closing_date ? $job->closing_date->format('d/m/Y') : __('site.careers.open') }}
                                </span>
                            </div>
                        </div>

                        <!-- Job Description & Qualifications -->
                        <div class="space-y-4 py-5 text-sm leading-relaxed text-slate-700">
                            <div>
                                <h3 class="mb-1 text-[11px] font-extrabold uppercase tracking-widest text-wbb-800">{{ __('site.careers.overview') }}</h3>
                                <p>{{ $job->description }}</p>
                            </div>

                            <div class="rounded-2xl border border-slate-200/70 bg-slate-50/80 p-4">
                                <h3 class="mb-1 text-[11px] font-extrabold uppercase tracking-widest text-teal-800">{{ __('site.careers.qualifications') }}</h3>
                                <p>{{ $job->qualifications }}</p>
                            </div>
                        </div>

                        <div class="space-y-3 border-t border-slate-100 pt-4">
                            <p class="text-xs font-medium text-slate-500">
                                {{ __('site.careers.application') }}
                            </p>
                            <div class="flex flex-wrap gap-2.5">
                                @foreach(['tor' => __('site.careers.tor'), 'details' => __('site.careers.details'), 'application' => __('site.careers.application_document')] as $documentType => $label)
                                    <a href="{{ route('careers.documents.download', [$job, $documentType]) }}" class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-wbb-900 to-teal-700 px-4 py-2 text-xs font-bold text-white shadow-xs transition hover:brightness-110">
                                        <i data-lucide="file-text" class="h-3.5 w-3.5 text-amber-300"></i>
                                        <span>{{ __('site.careers.download_document', ['document' => $label]) }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="rounded-3xl border border-dashed border-blue-200 bg-white/90 p-12 text-center shadow-sm">
                <span class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-100 to-teal-100 text-wbb-800">
                    <i data-lucide="briefcase" class="h-7 w-7"></i>
                </span>
                <h2 class="text-lg font-extrabold text-slate-900">{{ $status === 'expired' ? __('site.careers.none_expired') : __('site.careers.none') }}</h2>
                <p class="mx-auto mt-1 max-w-md text-sm text-slate-600">
                    {{ $status === 'expired' ? __('site.careers.none_expired_text') : __('site.careers.none_text') }}
                </p>
            </div>
        @endif
    </div>
</section>
@endsection
