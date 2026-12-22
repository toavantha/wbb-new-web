@extends('layouts.frontend')

@section('title', __('site.titles.rti_information_officer'))

@section('content')
<div class="border-b border-slate-800 bg-gradient-to-r from-wbb-gradient-edge via-wbb-gradient-mid to-wbb-gradient-edge py-12 text-white lg:py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-3 inline-flex items-center rounded-full border border-amber-400/30 bg-amber-400/15 px-3 py-1 text-xs font-bold uppercase tracking-widest text-amber-300">{{ __('site.rti.eyebrow') }}</span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">{{ __('site.nav.rti_information_officer') }}</h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-200 sm:text-base">{{ __('site.rti.officer_summary') }}</p>
        </div>
    </div>
</div>

<section class="min-h-[600px] bg-slate-50 py-12">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        @if($informationOfficer instanceof \App\Models\InformationOfficer)
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                <div class="grid gap-6 p-6 sm:grid-cols-[12rem_1fr] sm:items-center sm:p-8">
                    <img src="{{ $informationOfficer->photoUrl() }}" alt="{{ $informationOfficer->localizedName() }}" class="h-56 w-full rounded-xl object-cover sm:h-48">
                    <dl class="space-y-4 text-sm">
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wider text-slate-500">{{ __('site.rti.name') }}</dt>
                            <dd class="mt-1 text-lg font-bold text-slate-900">{{ $informationOfficer->localizedName() }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wider text-slate-500">{{ __('site.rti.telephone') }}</dt>
                            <dd class="mt-1"><a href="tel:{{ preg_replace('/\s+/', '', $informationOfficer->telephone) }}" class="font-semibold text-wbb-800 hover:underline">{{ $informationOfficer->telephone }}</a></dd>
                        </div>
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wider text-slate-500">{{ __('site.rti.mobile') }}</dt>
                            <dd class="mt-1"><a href="tel:{{ preg_replace('/\s+/', '', $informationOfficer->mobile) }}" class="font-semibold text-wbb-800 hover:underline">{{ $informationOfficer->mobile }}</a></dd>
                        </div>
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wider text-slate-500">{{ __('site.rti.email') }}</dt>
                            <dd class="mt-1"><a href="mailto:{{ $informationOfficer->email }}" class="font-semibold text-wbb-800 hover:underline">{{ $informationOfficer->email }}</a></dd>
                        </div>
                    </dl>
                </div>
            </article>
        @else
            <div class="rounded-2xl border border-slate-200 bg-white p-12 text-center shadow-xs">
                <i data-lucide="user-round" class="mx-auto mb-3 h-12 w-12 text-slate-400"></i>
                <h2 class="text-lg font-bold text-slate-900">{{ __('site.rti.officer_empty') }}</h2>
                <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">{{ __('site.rti.officer_empty_text') }}</p>
                <a href="tel:1924" class="mt-6 inline-flex items-center gap-2 rounded-xl bg-amber-500 px-5 py-3 text-sm font-bold text-slate-950 hover:bg-amber-400">
                    <i data-lucide="phone" class="h-4 w-4"></i>
                    <span>{{ __('site.hotline') }}</span>
                </a>
            </div>
        @endif
    </div>
</section>
@endsection
