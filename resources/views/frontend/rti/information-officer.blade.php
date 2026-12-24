@extends('layouts.frontend')

@section('title', __('site.titles.rti_information_officer'))

@section('content')
<div class="wbb-page-hero relative overflow-hidden py-14 text-white lg:py-16">
    @include('frontend.partials.page-hero-bg')
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-amber-300/35 bg-amber-400/15 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-amber-200 backdrop-blur-xs">
                <i data-lucide="user-round" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                <span>{{ __('site.rti.eyebrow') }}</span>
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">{{ __('site.nav.rti_information_officer') }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-sky-100/90 sm:text-base">{{ __('site.rti.officer_summary') }}</p>
        </div>
    </div>
</div>

<section class="wbb-page-canvas min-h-[600px] py-14">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        @if($informationOfficer instanceof \App\Models\InformationOfficer)
            <article class="relative overflow-hidden rounded-3xl border border-teal-200/80 bg-white shadow-xl">
                <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-wbb-900 via-teal-500 to-amber-400" aria-hidden="true"></div>
                <div class="grid gap-7 p-7 sm:grid-cols-[13rem_1fr] sm:items-center sm:p-9">
                    <div class="rounded-3xl bg-gradient-to-br from-teal-500 via-amber-400 to-wbb-800 p-1 shadow-lg">
                        <img src="{{ $informationOfficer->photoUrl() }}" alt="{{ $informationOfficer->localizedName() }}" class="h-56 w-full rounded-[20px] bg-white object-cover sm:h-52">
                    </div>
                    <dl class="space-y-4 text-sm">
                        <div>
                            <dt class="text-[11px] font-bold uppercase tracking-widest text-teal-700">{{ __('site.rti.name') }}</dt>
                            <dd class="mt-1 text-xl font-extrabold text-slate-900">{{ $informationOfficer->localizedName() }}</dd>
                        </div>
                        <div class="flex items-center gap-3 rounded-xl border border-blue-100 bg-blue-50/50 px-3.5 py-2.5">
                            <i data-lucide="phone" class="h-4 w-4 shrink-0 text-wbb-700"></i>
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-500">{{ __('site.rti.telephone') }}</dt>
                                <dd><a href="tel:{{ preg_replace('/\s+/', '', $informationOfficer->telephone) }}" class="font-bold text-wbb-800 hover:underline">{{ $informationOfficer->telephone }}</a></dd>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 rounded-xl border border-teal-100 bg-teal-50/50 px-3.5 py-2.5">
                            <i data-lucide="smartphone" class="h-4 w-4 shrink-0 text-teal-700"></i>
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-500">{{ __('site.rti.mobile') }}</dt>
                                <dd><a href="tel:{{ preg_replace('/\s+/', '', $informationOfficer->mobile) }}" class="font-bold text-teal-800 hover:underline">{{ $informationOfficer->mobile }}</a></dd>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 rounded-xl border border-amber-200/80 bg-amber-50/50 px-3.5 py-2.5">
                            <i data-lucide="mail" class="h-4 w-4 shrink-0 text-[#cd7213]"></i>
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-500">{{ __('site.rti.email') }}</dt>
                                <dd><a href="mailto:{{ $informationOfficer->email }}" class="break-all font-bold text-[#7c3b06] hover:underline">{{ $informationOfficer->email }}</a></dd>
                            </div>
                        </div>
                    </dl>
                </div>
            </article>
        @else
            <div class="rounded-3xl border border-dashed border-teal-200 bg-white/90 p-12 text-center shadow-sm">
                <span class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-100 to-sky-100 text-teal-700">
                    <i data-lucide="user-round" class="h-7 w-7"></i>
                </span>
                <h2 class="text-lg font-extrabold text-slate-900">{{ __('site.rti.officer_empty') }}</h2>
                <p class="mx-auto mt-1 max-w-md text-sm text-slate-600">{{ __('site.rti.officer_empty_text') }}</p>
                <a href="tel:1924" class="mt-6 inline-flex items-center gap-2 rounded-full bg-amber-400 px-6 py-3 text-sm font-extrabold text-wbb-950 shadow-md transition hover:bg-amber-300">
                    <i data-lucide="phone" class="h-4 w-4"></i>
                    <span>{{ __('site.hotline') }}</span>
                </a>
            </div>
        @endif
    </div>
</section>
@endsection
