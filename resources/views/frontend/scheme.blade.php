@extends('layouts.frontend')

@section('title', $scheme['name'].' | '.__('site.home.board_name'))

@section('content')
<div class="bg-gradient-to-r from-wbb-gradient-edge via-wbb-gradient-mid to-wbb-gradient-edge text-white py-12 lg:py-14 border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('schemes') }}" class="inline-flex items-center gap-1.5 text-xs text-amber-300 hover:text-amber-200 hover:underline mb-3 font-semibold">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            <span>{{ __('site.schemes.back') }}</span>
        </a>
        <div class="max-w-3xl">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-[10px] font-bold bg-amber-400 text-slate-950 uppercase tracking-wider">
                {{ $scheme['badge'] }}
            </span>
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white mt-2 leading-tight tracking-tight">
                {{ $scheme['name'] }}
            </h1>
            <p class="text-sm text-slate-200 mt-3">{{ $scheme['duration'] }}</p>
        </div>
    </div>
</div>

<section class="py-12 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <article class="lg:col-span-8 bg-white rounded-2xl p-6 sm:p-10 border border-slate-200 shadow-xs space-y-6">
                <p class="text-sm sm:text-base text-slate-700 leading-relaxed">
                    {{ $scheme['description'] }}
                </p>

                <div class="space-y-3 pt-2 border-t border-slate-100">
                    <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">{{ __('site.schemes.key_criteria') }}</h2>
                    <div class="space-y-2">
                        @foreach($scheme['indicators'] as $indicator)
                            <div class="text-sm text-slate-700 flex items-start gap-2">
                                <i data-lucide="check" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                                <span>{{ $indicator }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </article>

            <aside class="lg:col-span-4">
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-xs space-y-4">
                    <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">{{ __('site.schemes.monthly_credit') }}</div>
                    <div class="text-3xl font-extrabold text-wbb-800">{{ $scheme['allowance'] }}</div>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
