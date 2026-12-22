@extends('layouts.frontend')

@section('title', $legalPage->localized('title').' | '.__('site.home.board_name'))

@section('content')
<div class="border-b border-slate-800 bg-gradient-to-r from-wbb-gradient-edge via-wbb-gradient-mid to-wbb-gradient-edge py-12 text-white lg:py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-3 inline-flex items-center rounded-full border border-amber-400/30 bg-amber-400/15 px-3 py-1 text-xs font-bold uppercase tracking-widest text-amber-300">{{ __('site.footer.legal') }}</span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">{{ $legalPage->localized('title') }}</h1>
        </div>
    </div>
</div>

<section class="bg-slate-50 py-12">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            <div class="whitespace-pre-line text-sm leading-relaxed text-slate-700 sm:text-base">{{ $legalPage->localized('body') }}</div>
        </article>
    </div>
</section>
@endsection
