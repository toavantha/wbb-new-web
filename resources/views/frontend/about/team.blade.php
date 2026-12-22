@extends('layouts.frontend')

@section('title', __('site.titles.team'))

@section('content')
<div class="border-b border-slate-800 bg-gradient-to-r from-wbb-gradient-edge via-wbb-gradient-mid to-wbb-gradient-edge py-12 text-white lg:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-3 inline-flex items-center rounded-full border border-amber-400/30 bg-amber-400/15 px-3 py-1 text-xs font-bold tracking-widest text-amber-300 uppercase">{{ __('site.about.leadership') }}</span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">{{ __('site.nav.team') }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-slate-200 sm:text-base">{{ __('site.employees.summary') }}</p>
            @include('frontend.partials.about-subnav')
        </div>
    </div>
</div>

<section class="border-b border-slate-200 bg-slate-50 py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto mb-12 max-w-2xl text-center">
            <span class="text-xs font-bold tracking-widest text-wbb-700 uppercase">{{ __('site.about.leadership') }}</span>
            <h2 class="mt-1 text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ __('site.about.board') }}</h2>
            <p class="mt-2 text-sm text-slate-600">{{ __('site.about.board_appointment') }}</p>
        </div>

        @if($boardMembers->isEmpty())
            <p class="text-center text-sm text-slate-500">{{ __('site.employees.empty') }}</p>
        @else
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($boardMembers as $member)
                    <article class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-xs">
                        <div>
                            <div class="mx-auto mb-4 h-24 w-24 overflow-hidden rounded-full border-2 border-amber-400 bg-slate-100 p-0.5">
                                @if($member->imageUrl())
                                    <img src="{{ $member->imageUrl() }}" alt="{{ $member->localizedName() }}" class="h-full w-full rounded-full object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center rounded-full bg-wbb-900 text-xl font-bold text-amber-400">
                                        {{ strtoupper(substr($member->localizedName(), 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                            <h3 class="text-base font-bold text-slate-900">{{ $member->localizedName() }}</h3>
                            <div class="mt-0.5 text-xs font-semibold text-wbb-700">{{ __('site.about_people.'.$member->position.'_title') }}</div>
                            <div class="mb-4 text-[11px] text-slate-500">{{ __('site.about_people.organization') }}</div>
                        </div>
                        @if($member->email)
                            <a href="mailto:{{ $member->email }}" class="truncate border-t border-slate-100 pt-3 text-xs text-slate-500 hover:text-wbb-700">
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
        @php($hasEmployees = $employeesByCategory->flatten()->isNotEmpty())
        @if(! $hasEmployees)
            <div class="rounded-2xl border border-slate-200 bg-slate-50 px-6 py-16 text-center">
                <h2 class="text-lg font-bold text-slate-900">{{ __('site.employees.coming_soon') }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ __('site.employees.empty') }}</p>
            </div>
        @else
            @foreach($employeeCategories as $category)
                @php($employees = $employeesByCategory->get($category->value))
                @continue($employees === null || $employees->isEmpty())
                <div>
                    <h2 class="text-2xl font-extrabold text-slate-900">{{ $category->publicLabel() }}</h2>
                    <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($employees as $employee)
                            <article class="flex items-center gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                                @if($employee->image_path)
                                    <img src="{{ asset('storage/'.$employee->image_path) }}" alt="{{ $employee->localizedName() }}" class="h-24 w-24 shrink-0 rounded-full border-2 border-amber-400 object-cover">
                                @else
                                    <div class="flex h-24 w-24 shrink-0 items-center justify-center rounded-full border-2 border-amber-400 bg-wbb-900 text-3xl font-bold text-amber-400">
                                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($employee->localizedName(), 0, 1)) }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <h3 class="text-lg font-bold text-slate-900">{{ $employee->localizedName() }}</h3>
                                    <p class="mt-0.5 text-sm font-semibold text-wbb-700">{{ $employee->localizedDesignation() }}</p>
                                    <div class="mt-3 space-y-1.5 text-xs text-slate-600">
                                        @if($employee->mobile)
                                            <a href="tel:{{ $employee->mobile }}" class="flex items-center gap-2 hover:text-wbb-700">
                                                <i data-lucide="phone" class="h-3.5 w-3.5 shrink-0"></i>
                                                <span>{{ $employee->mobile }}</span>
                                            </a>
                                        @endif
                                        @if($employee->email)
                                            <a href="mailto:{{ $employee->email }}" class="flex items-center gap-2 break-all hover:text-wbb-700">
                                                <i data-lucide="mail" class="h-3.5 w-3.5 shrink-0"></i>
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
