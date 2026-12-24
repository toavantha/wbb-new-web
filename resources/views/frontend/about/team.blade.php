@extends('layouts.frontend')

@section('title', __('site.titles.team'))

@section('content')
<div class="wbb-page-hero relative overflow-hidden py-14 text-white lg:py-18">
    @include('frontend.partials.page-hero-bg')
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-amber-300/35 bg-amber-400/15 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-amber-200 backdrop-blur-xs">
                <i data-lucide="users" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                <span>{{ __('site.about.leadership') }}</span>
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">{{ __('site.nav.team') }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-sky-100/90 sm:text-base">{{ __('site.employees.summary') }}</p>
            @include('frontend.partials.about-subnav')
        </div>
    </div>
</div>

<section class="wbb-page-canvas border-b border-slate-200 py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto mb-12 max-w-2xl text-center">
            <span class="inline-flex items-center gap-2 rounded-full bg-white px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-wbb-800 shadow-xs ring-1 ring-blue-200/80">
                <i data-lucide="award" class="h-3.5 w-3.5 text-[#cd7213]" aria-hidden="true"></i>
                <span>{{ __('site.about.leadership') }}</span>
            </span>
            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">{{ __('site.about.board') }}</h2>
            <p class="mt-2 text-sm text-slate-600">{{ __('site.about.board_appointment') }}</p>
        </div>

        @if($boardMembers->isEmpty())
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white/85 px-6 py-12 text-center shadow-xs">
                <p class="text-sm font-medium text-slate-600">{{ __('site.employees.empty') }}</p>
            </div>
        @else
            @php
                $boardAccents = [
                    'from-amber-400 via-[#f3d56a] to-[#cd7213]',
                    'from-teal-500 via-cyan-400 to-sky-500',
                    'from-blue-600 via-indigo-500 to-violet-500',
                    'from-emerald-500 via-teal-400 to-cyan-500',
                ];
            @endphp
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($boardMembers as $member)
                    @php
                        $accent = $boardAccents[$loop->index % count($boardAccents)];
                    @endphp
                    <article class="home-section-card relative flex flex-col justify-between overflow-hidden rounded-3xl border border-slate-200/90 bg-white p-6 text-center shadow-md hover:border-amber-300 hover:shadow-xl">
                        <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r {{ $accent }}" aria-hidden="true"></div>
                        <div>
                            <div class="mx-auto mb-5 h-26 w-26 rounded-full bg-gradient-to-br {{ $accent }} p-1 shadow-lg">
                                @if($member->imageUrl())
                                    <img src="{{ $member->imageUrl() }}" alt="{{ $member->localizedName() }}" class="h-full w-full rounded-full bg-white object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center rounded-full bg-wbb-900 text-2xl font-extrabold text-amber-300">
                                        {{ strtoupper(substr($member->localizedName(), 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                            <h3 class="text-base font-extrabold text-slate-900">{{ $member->localizedName() }}</h3>
                            <div class="mt-1.5 inline-flex rounded-full bg-blue-50 px-3 py-0.5 text-[11px] font-bold text-wbb-800">{{ __('site.about_people.'.$member->position.'_title') }}</div>
                            <div class="mt-2 mb-4 text-xs text-slate-500">{{ __('site.about_people.organization') }}</div>
                        </div>
                        @if($member->email)
                            <a href="mailto:{{ $member->email }}" class="truncate border-t border-slate-100 pt-3 text-xs font-semibold text-wbb-700 transition hover:text-teal-700">
                                <i data-lucide="mail" class="mr-1 inline h-3.5 w-3.5"></i>{{ $member->email }}
                            </a>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="bg-white py-16">
    <div class="mx-auto max-w-7xl space-y-14 px-4 sm:px-6 lg:px-8">
        @php
            $hasEmployees = $employeesByCategory->flatten()->isNotEmpty();
        @endphp
        @if(! $hasEmployees)
            <div class="rounded-3xl border border-dashed border-blue-200 bg-gradient-to-br from-blue-50/60 to-teal-50/40 px-6 py-16 text-center">
                <span class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-wbb-800 to-teal-600 text-white shadow-lg">
                    <i data-lucide="users" class="h-7 w-7" aria-hidden="true"></i>
                </span>
                <h2 class="text-lg font-extrabold text-slate-900">{{ __('site.employees.coming_soon') }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ __('site.employees.empty') }}</p>
            </div>
        @else
            @php
                $categoryThemes = [
                    ['bar' => 'from-wbb-900 to-blue-600', 'ring' => 'from-amber-400 to-[#cd7213]', 'badge' => 'bg-blue-50 text-wbb-800'],
                    ['bar' => 'from-teal-700 to-cyan-500', 'ring' => 'from-teal-500 to-cyan-400', 'badge' => 'bg-teal-50 text-teal-800'],
                    ['bar' => 'from-indigo-700 to-violet-500', 'ring' => 'from-indigo-500 to-violet-400', 'badge' => 'bg-indigo-50 text-indigo-800'],
                    ['bar' => 'from-emerald-700 to-teal-500', 'ring' => 'from-emerald-500 to-teal-400', 'badge' => 'bg-emerald-50 text-emerald-800'],
                ];
            @endphp
            @foreach($employeeCategories as $category)
                @php($employees = $employeesByCategory->get($category->value))
                @continue($employees === null || $employees->isEmpty())
                @php($catTheme = $categoryThemes[$loop->index % count($categoryThemes)])
                <div>
                    <div class="mb-6 flex items-center gap-3">
                        <span class="h-8 w-1.5 rounded-full bg-gradient-to-b {{ $catTheme['bar'] }}" aria-hidden="true"></span>
                        <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">{{ $category->publicLabel() }}</h2>
                    </div>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($employees as $employee)
                            <article class="home-section-card flex items-center gap-5 rounded-3xl border border-slate-200/90 bg-slate-50/70 p-6 shadow-xs hover:border-blue-200 hover:bg-white hover:shadow-lg">
                                <div class="h-24 w-24 shrink-0 rounded-full bg-gradient-to-br {{ $catTheme['ring'] }} p-1 shadow-md">
                                    @if($employee->image_path)
                                        <img src="{{ asset('storage/'.$employee->image_path) }}" alt="{{ $employee->localizedName() }}" class="h-full w-full rounded-full bg-white object-cover">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center rounded-full bg-wbb-900 text-2xl font-extrabold text-amber-300">
                                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($employee->localizedName(), 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-lg font-extrabold text-slate-900">{{ $employee->localizedName() }}</h3>
                                    <p class="mt-1 inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold {{ $catTheme['badge'] }}">{{ $employee->localizedDesignation() }}</p>
                                    <div class="mt-3 space-y-1.5 text-sm text-slate-600">
                                        @if($employee->mobile)
                                            <a href="tel:{{ $employee->mobile }}" class="flex items-center gap-2 font-medium hover:text-wbb-700">
                                                <i data-lucide="phone" class="h-3.5 w-3.5 shrink-0 text-teal-600"></i>
                                                <span>{{ $employee->mobile }}</span>
                                            </a>
                                        @endif
                                        @if($employee->email)
                                            <a href="mailto:{{ $employee->email }}" class="flex items-center gap-2 break-all font-medium hover:text-wbb-700">
                                                <i data-lucide="mail" class="h-3.5 w-3.5 shrink-0 text-[#cd7213]"></i>
                                                <span>{{ $employee->email }}</span>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</section>
@endsection
