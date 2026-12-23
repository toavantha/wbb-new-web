@extends('layouts.frontend')

@section('title', __('site.titles.contact'))

@section('content')
<!-- Page Header -->
<div class="wbb-page-hero relative overflow-hidden py-14 text-white lg:py-16">
    @include('frontend.partials.page-hero-bg')
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="mb-4 inline-flex items-center gap-2 rounded-full border border-amber-300/35 bg-amber-400/15 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-amber-200 backdrop-blur-xs">
                <i data-lucide="phone-call" class="h-3.5 w-3.5 text-amber-300" aria-hidden="true"></i>
                <span>{{ __('site.contact.connect') }}</span>
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">{{ __('site.contact.heading') }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-sky-100/90 sm:text-base">
                {{ __('site.contact.summary') }}
            </p>
        </div>
    </div>
</div>

<section class="wbb-page-canvas min-h-[600px] py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            <!-- Contact Info & Map Column -->
            <div class="space-y-6 lg:col-span-5">
                <!-- Contact Details Card -->
                <div class="relative space-y-6 overflow-hidden rounded-3xl border border-blue-200/80 bg-white p-6 shadow-lg sm:p-8">
                    <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-wbb-900 via-teal-500 to-amber-400" aria-hidden="true"></div>
                    <h2 class="border-b border-slate-100 pb-3 text-lg font-extrabold text-slate-900">{{ __('site.contact.headquarters') }}</h2>

                    <div class="space-y-4 text-xs text-slate-700">
                        <!-- Location -->
                        <div class="flex items-start gap-3.5 rounded-2xl border border-blue-100 bg-blue-50/45 p-3.5">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-wbb-800 to-blue-600 text-white shadow-sm">
                                <i data-lucide="map-pin" class="h-5 w-5"></i>
                            </div>
                            <div>
                                <strong class="block text-sm font-extrabold text-slate-900">{{ __('site.contact.premises') }}</strong>
                                <span class="whitespace-pre-line leading-relaxed">{{ $contactInformation->address }}</span>
                            </div>
                        </div>

                        <!-- Hotline -->
                        <div class="flex items-start gap-3.5 rounded-2xl border border-amber-200/80 bg-amber-50/60 p-3.5">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-[#cd7213] text-white shadow-sm">
                                <i data-lucide="phone-call" class="h-5 w-5"></i>
                            </div>
                            <div>
                                <strong class="block text-sm font-extrabold text-slate-900">{{ __('site.contact.hotline') }}</strong>
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactInformation->hotline) }}" class="text-lg font-extrabold text-[#8a4508] hover:underline">{{ $contactInformation->hotline }}</a>
                                <p class="mt-0.5 text-[11px] font-medium text-slate-600">{{ $contactInformation->localizedHotlineHours() }}</p>
                            </div>
                        </div>

                        <!-- General Line -->
                        <div class="flex items-start gap-3.5 rounded-2xl border border-teal-100 bg-teal-50/45 p-3.5">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-teal-600 to-cyan-600 text-white shadow-sm">
                                <i data-lucide="phone" class="h-5 w-5"></i>
                            </div>
                            <div>
                                <strong class="block text-sm font-extrabold text-slate-900">{{ __('site.contact.admin_line') }}</strong>
                                <span class="font-semibold">{{ $contactInformation->office_phone }}</span>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-start gap-3.5 rounded-2xl border border-emerald-100 bg-emerald-50/45 p-3.5">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-600 to-teal-600 text-white shadow-sm">
                                <i data-lucide="mail" class="h-5 w-5"></i>
                            </div>
                            <div>
                                <strong class="block text-sm font-extrabold text-slate-900">{{ __('site.contact.email') }}</strong>
                                <a href="mailto:{{ $contactInformation->email_primary }}" class="block font-bold text-wbb-700 hover:underline">{{ $contactInformation->email_primary }}</a>
                                <a href="mailto:{{ $contactInformation->email_secondary }}" class="block text-[11px] text-slate-500 hover:underline">{{ $contactInformation->email_secondary }}</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Google Maps location -->
                <div class="h-64 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-lg">
                    <div
                        id="contact-office-map"
                        class="h-full w-full"
                        data-latitude="{{ $contactInformation->latitude }}"
                        data-longitude="{{ $contactInformation->longitude }}"
                        data-google-maps-api-key="{{ config('services.google_maps.key') }}"
                        data-optional-cookie-message="{{ __('site.cookies.map_unavailable') }}"
                        role="application"
                        aria-label="Headquarters office location on Google Maps"
                    ></div>
                </div>
                <p id="contact-office-map-status" class="text-xs font-medium text-[#8a4508]" role="status" aria-live="polite">
                    @unless(config('services.google_maps.key'))
                        Google Maps is unavailable right now. Open the location in Google Maps using the link below.
                    @endunless
                </p>
                @if($contactInformation->google_maps_url)
                    <a href="{{ $contactInformation->google_maps_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-bold text-wbb-800 shadow-xs ring-1 ring-blue-200 transition hover:bg-wbb-900 hover:text-white">
                        <i data-lucide="map-pin" class="h-4 w-4" aria-hidden="true"></i>
                        Open this location in Google Maps
                    </a>
                @else
                    <a href="https://www.google.com/maps/search/?api=1&amp;query={{ $contactInformation->latitude }},{{ $contactInformation->longitude }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-bold text-wbb-800 shadow-xs ring-1 ring-blue-200 transition hover:bg-wbb-900 hover:text-white">
                        <i data-lucide="map-pin" class="h-4 w-4" aria-hidden="true"></i>
                        Open this location in Google Maps
                    </a>
                @endif
            </div>

            <!-- Inquiry Submission Form Column -->
            <div class="relative space-y-6 overflow-hidden rounded-3xl border border-indigo-200/80 bg-white p-6 shadow-xl sm:p-10 lg:col-span-7">
                <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-indigo-600 via-teal-500 to-amber-400" aria-hidden="true"></div>
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900 sm:text-2xl">{{ __('site.contact.inquiry') }}</h2>
                    <p class="mt-1.5 text-sm text-slate-500">
                        {{ __('site.contact.form_intro') }}
                    </p>
                </div>

                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="name" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">
                                {{ __('site.contact.name') }} <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="e.g. Sunil Wickramasinghe" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-xs transition focus:border-wbb-600 focus:bg-white focus:ring-2 focus:ring-wbb-600 sm:text-sm">
                        </div>

                        <div>
                            <label for="email" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">
                                {{ __('site.contact.email_address') }} <span class="text-rose-500">*</span>
                            </label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required placeholder="e.g. sunil@gmail.com" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-xs transition focus:border-wbb-600 focus:bg-white focus:ring-2 focus:ring-wbb-600 sm:text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="phone" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">
                                {{ __('site.contact.phone') }}
                            </label>
                            <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" placeholder="e.g. 0712345678" inputmode="numeric" pattern="0[0-9]{9}" minlength="10" maxlength="10" title="{{ __('site.contact.phone_format_hint') }}" autocomplete="tel" data-digit-limit="10" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-xs transition focus:border-wbb-600 focus:bg-white focus:ring-2 focus:ring-wbb-600 sm:text-sm">
                            @error('phone')<p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="subject" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">
                                {{ __('site.contact.subject') }} <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required placeholder="{{ __('site.contact.subject_placeholder') }}" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-xs transition focus:border-wbb-600 focus:bg-white focus:ring-2 focus:ring-wbb-600 sm:text-sm">
                        </div>
                    </div>

                    <div>
                        <label for="message" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">
                            {{ __('site.contact.message') }} <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="message" id="message" rows="5" required placeholder="{{ __('site.contact.message_placeholder') }}" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-xs transition focus:border-wbb-600 focus:bg-white focus:ring-2 focus:ring-wbb-600 sm:text-sm">{{ old('message') }}</textarea>
                    </div>

                    @if ($turnstileEnabled)
                        <div>
                            <div class="cf-turnstile" data-sitekey="{{ $turnstileSiteKey }}" data-theme="light"></div>
                            @error('cf-turnstile-response')<p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>@enderror
                        </div>
                    @else
                        <p class="text-sm font-medium text-rose-600">{{ __('site.contact.captcha_unavailable') }}</p>
                    @endif

                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-gradient-to-r from-wbb-900 via-wbb-700 to-teal-700 px-8 py-3.5 text-xs font-extrabold text-white shadow-lg shadow-wbb-900/20 transition hover:brightness-110 sm:w-auto sm:text-sm">
                        <i data-lucide="send" class="h-4 w-4 text-amber-300"></i>
                        <span>{{ __('site.contact.submit') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

@if ($turnstileEnabled)
    @push('scripts')
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endpush
@endif
