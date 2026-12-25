<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="{{ request()->routeIs('social-registry') ? 'motion-safe:scroll-smooth' : '' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if (request()->routeIs('search'))
        <meta name="robots" content="noindex, nofollow">
    @endif
    <link rel="canonical" href="{{ \App\Support\LocalizedUrl::current(app()->getLocale()) }}">
    @foreach (\App\Support\LocalizedUrl::languages() as $alternateLanguage)
        <link rel="alternate" hreflang="{{ $alternateLanguage }}" href="{{ \App\Support\LocalizedUrl::current($alternateLanguage) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ \App\Support\LocalizedUrl::current('en') }}">

    <title>@yield('title', __('site.titles.home'))</title>
    <meta name="description" content="{{ __('site.meta_description') }}">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/wbb-mark.png') }}">

    <!-- Google Fonts -->
<!-- Local Fontsource fonts enabled; external Google Fonts disabled -->
<!--    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Noto+Sans+Sinhala:wght@400;600;700&family=Noto+Sans+Tamil:wght@400;600;700&display=swap"
        rel="stylesheet">
-->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-slate-50 text-slate-800 font-sans text-[13px] leading-relaxed antialiased flex flex-col min-h-screen" data-conferbot-widget="{{ config('services.conferbot.widget_id') }}" data-conferbot-src="{{ asset(config('services.conferbot.script')) }}" data-conferbot-integrity="{{ config('services.conferbot.integrity') }}">

    @include('frontend.partials.cookie-banner')

    <!-- Top Government Utility Bar -->
    <div id="top-government-bar" class="relative z-30 bg-wbb-900 text-slate-200 text-xs border-b border-wbb-800">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-col sm:flex-row sm:justify-end items-center gap-2">
            <!-- Utility Controls & Hotline -->
            <div class="flex items-center gap-4">
                <a href="tel:1924"
                    class="hidden items-center gap-1.5 text-sm text-amber-400 transition hover:text-amber-300 md:flex">
                    <i data-lucide="phone-call" class="w-4 h-4"></i>
                    <span>{{ __('site.hotline') }}</span>
                </a>

                <span class="hidden text-slate-600 md:inline">|</span>

                <div class="flex items-center gap-1">
                    <a href="https://www.facebook.com/p/Welfare-Benefits-Board-100086129425425/" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-300 transition hover:bg-white/10 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400">
                        <i data-lucide="facebook" class="h-4 w-4" aria-hidden="true"></i>
                    </a>
                    <a href="https://www.youtube.com/@welfarebenefitboardlk8935" target="_blank" rel="noopener noreferrer" aria-label="YouTube" title="YouTube"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-300 transition hover:bg-white/10 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400">
                        <i data-lucide="youtube" class="h-4 w-4" aria-hidden="true"></i>
                    </a>
                </div>

                <span class="text-slate-600">|</span>

                <!-- Trilingual Switcher -->
                <div class="flex items-center gap-1 text-[11px] font-medium">
                    <span class="text-slate-400 mr-1">{{ __('site.language') }}:</span>
                    <a href="{{ \App\Support\LocalizedUrl::current('en', true) }}"
                        class="px-2 py-0.5 rounded {{ app()->getLocale() === 'en' ? 'bg-amber-500 text-slate-950 font-bold' : 'text-slate-300 hover:text-white' }}">English</a>
                    <a href="{{ \App\Support\LocalizedUrl::current('si', true) }}"
                        class="px-2 py-0.5 rounded {{ app()->getLocale() === 'si' ? 'bg-amber-500 text-slate-950 font-bold' : 'text-slate-300 hover:text-white' }}">සිංහල</a>
                    <a href="{{ \App\Support\LocalizedUrl::current('ta', true) }}"
                        class="px-2 py-0.5 rounded {{ app()->getLocale() === 'ta' ? 'bg-amber-500 text-slate-950 font-bold' : 'text-slate-300 hover:text-white' }}">தமிழ்</a>
                </div>

            </div>
        </div>
    </div>

    <header class="relative z-50 sticky top-0">
    <!-- Main Navigation Header -->
    @php
        $isTamilNav = app()->getLocale() === 'ta';
        $isSinhalaNav = app()->getLocale() === 'si';
        $schemeNavChildren = $navigationSchemeLinks ?? [];
        $schemesNavLink = [
            'active' => false,
            'label' => __('site.nav.schemes'),
            'children' => $schemeNavChildren,
        ];

        $desktopNavLinks = [
            ['href' => route('home'), 'active' => request()->routeIs('home'), 'label' => __('site.nav.home')],
            [
                'href' => route('about.vision'),
                'label' => __('site.nav.about'),
                'active' => request()->routeIs('about.*'),
                'children' => [
                    ['href' => route('about.vision'), 'active' => request()->routeIs('about.vision'), 'label' => __('site.nav.vision')],
                    ['href' => route('about.history'), 'active' => request()->routeIs('about.history'), 'label' => __('site.nav.history')],
                    ['href' => route('about.team'), 'active' => request()->routeIs('about.team'), 'label' => __('site.nav.team')],
                ],
            ],
            $schemesNavLink,
            [
                'href' => route('publications'),
                'label' => __('site.nav.publications'),
                'active' => request()->routeIs('publications'),
                'children' => [
                    ['href' => route('publications', ['category' => 'Welfare Benefits Act']), 'active' => request('category') === 'Welfare Benefits Act', 'label' => __('site.publications.categories.welfare_benefits_act')],
                    ['href' => route('publications', ['category' => 'Gazettes']), 'active' => request('category') === 'Gazettes', 'label' => __('site.publications.categories.gazettes')],
                    ['href' => route('publications', ['category' => 'Circulars']), 'active' => request('category') === 'Circulars', 'label' => __('site.publications.categories.circulars')],
                    ['href' => route('publications', ['category' => 'Annual Reports']), 'active' => request('category') === 'Annual Reports', 'label' => __('site.publications.categories.annual_reports')],
                    ['href' => route('publications', ['category' => 'Training Materials']), 'active' => request('category') === 'Training Materials', 'label' => __('site.publications.categories.training_materials')],
                    ['href' => route('publications', ['category' => 'forms-handbooks']), 'active' => request('category') === 'forms-handbooks', 'label' => __('site.publications.categories.forms_handbooks')],
                ],
            ],
            [
                'label' => __('site.nav.citizen_services'),
                'active' => request()->routeIs('faq') || request()->routeIs('social-registry'),
                'children' => [
                    [
                        'href' => route('social-registry'),
                        'active' => request()->routeIs('social-registry'),
                        'label' => __('site.nav.social_registry'),
                        'children' => [
                            ['href' => route('social-registry').'#social-protection', 'active' => false, 'label' => __('site.nav.social_protection')],
                            [
                                'href' => route('social-registry').'#what-is-a-social-registry',
                                'active' => false,
                                'label' => __('site.nav.what_is_social_registry'),
                                'children' => [
                                    ['href' => route('social-registry').'#scope-and-coverage', 'active' => false, 'label' => __('site.nav.scope_and_coverage')],
                                ],
                            ],
                            ['href' => route('social-registry').'#inclusion-criteria', 'active' => false, 'label' => __('site.nav.inclusion_criteria')],
                        ],
                    ],
                    ['href' => route('faq'), 'active' => request()->routeIs('faq'), 'label' => __('site.nav.faq')],
                    ['href' => route('contact.index'), 'active' => false, 'label' => __('site.nav.complaints')],
                    [
                        'href' => 'https://eservices.wbb.gov.lk/aswesuma/2025',
                        'external' => true,
                        'active' => false,
                        'label' => __('site.nav.go_to_social_registry'),
                    ],
                    ['href' => 'https://eservices.wbb.gov.lk/', 'external' => true, 'active' => false, 'label' => __('site.nav.appeals_objections')],
                    ['href' => 'https://iwms.wbb.gov.lk/household/search', 'external' => true, 'active' => false, 'label' => __('site.nav.beneficiary_data')],
                ],
            ],
            [
                'label' => __('site.nav.media'),
                'active' => request()->routeIs('media*') || request()->routeIs('events') || request()->routeIs('newsletters*') || request()->routeIs('videos'),
                'children' => [
                    ['href' => route('media', ['category' => 'Latest News']), 'active' => request()->routeIs('media') && request('category') === 'Latest News', 'label' => __('site.nav.latest_news')],
                    ['href' => route('media', ['status' => 'archived']), 'active' => request()->routeIs('media') && request('status') === 'archived', 'label' => __('site.nav.archived_news')],
                    ['href' => route('media', ['category' => 'Press Release']), 'active' => request()->routeIs('media') && request('category') === 'Press Release', 'label' => __('site.nav.press_release')],
                    ['href' => route('media', ['category' => 'Notice']), 'active' => request()->routeIs('media') && request('category') === 'Notice', 'label' => __('site.nav.notice')],
                    ['href' => route('media', ['category' => 'Workshop']), 'active' => request()->routeIs('media') && request('category') === 'Workshop', 'label' => __('site.nav.workshop')],
                    ['href' => route('events'), 'active' => request()->routeIs('events'), 'label' => __('site.nav.events')],
                    ['href' => route('newsletters'), 'active' => request()->routeIs('newsletters*'), 'label' => __('site.nav.newsletter')],
                    ['href' => route('videos'), 'active' => request()->routeIs('videos'), 'label' => __('site.nav.video_gallery')],
                ],
            ],
            [
                'label' => __('site.nav.rti_short'),
                'active' => request()->routeIs('rti.*'),
                'align' => 'left',
                'children' => [
                    ['href' => route('rti.act'), 'active' => request()->routeIs('rti.act'), 'label' => __('site.nav.rti_act')],
                    ['href' => route('rti.regulations'), 'active' => request()->routeIs('rti.regulations'), 'label' => __('site.nav.rti_regulations')],
                    ['href' => route('rti.application-form'), 'active' => request()->routeIs('rti.application-form'), 'label' => __('site.nav.rti_application_form')],
                    ['href' => route('rti.information-officer'), 'active' => request()->routeIs('rti.information-officer'), 'label' => __('site.nav.rti_information_officer')],
                ],
            ],
            ['href' => route('procurements'), 'active' => request()->routeIs('procurements*'), 'label' => __('site.nav.procurements')],
            ['href' => route('contact.index'), 'active' => request()->routeIs('contact.index'), 'label' => __('site.nav.contact')],
        ];
    @endphp
    <div class="bg-white border-b border-slate-200 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-3 py-2 min-h-[5.5rem]">
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex shrink-0 items-center group">
                    <img src="{{ asset('images/wbb-brand.png') }}"
                        alt="Welfare Benefits Board - සුබසාධක ප්‍රතිලාභ මණ්ඩලය - நலன்புரி நன்மைகள் சபை"
                        class="h-14 w-auto object-contain sm:h-16 lg:h-14 xl:h-20">
                </a>

                <!-- Desktop Navigation Menu -->
                <nav class="hidden font-semibold text-slate-700 lg:ml-auto lg:flex lg:flex-nowrap lg:items-center lg:justify-end {{ $isTamilNav ? 'min-w-0 gap-0.5 text-center text-[11px] leading-tight xl:text-xs' : ($isSinhalaNav ? 'min-w-0 gap-0.5 text-center text-[10px] leading-tight xl:text-[11px]' : 'gap-0 whitespace-nowrap text-xs xl:text-[13px]') }}">
                    @foreach($desktopNavLinks as $navLink)
                        @if(isset($navLink['children']))
                            <div class="group relative">
                                @if(! empty($navLink['href']))
                                    <a href="{{ $navLink['href'] }}"
                                        class="inline-flex items-center gap-0.5 rounded-lg transition {{ $isTamilNav ? 'px-0.5 py-1 xl:px-1' : 'whitespace-nowrap px-0.5 py-2 xl:px-1.5' }} {{ $navLink['active'] ? 'bg-blue-50 font-bold text-wbb-700' : 'hover:bg-slate-50 hover:text-wbb-700' }}"
                                        aria-haspopup="true">
                                        {{ $navLink['label'] }}
                                        <i data-lucide="chevron-down" class="h-3.5 w-3.5"></i>
                                    </a>
                                @else
                                    <button type="button"
                                        class="inline-flex items-center gap-0.5 rounded-lg transition {{ $isTamilNav ? 'px-0.5 py-1 xl:px-1' : 'whitespace-nowrap px-0.5 py-2 xl:px-1.5' }} {{ $navLink['active'] ? 'bg-blue-50 font-bold text-wbb-700' : 'hover:bg-slate-50 hover:text-wbb-700' }}"
                                        aria-haspopup="true">
                                        {{ $navLink['label'] }}
                                        <i data-lucide="chevron-down" class="h-3.5 w-3.5"></i>
                                    </button>
                                @endif
                                <div class="invisible absolute top-full z-50 min-w-72 pt-2 opacity-0 transition group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100 {{ match ($navLink['align'] ?? null) {
                                    'right' => 'right-0 left-auto',
                                    'left' => 'left-0 right-auto',
                                    default => 'right-0 left-auto xl:right-auto xl:left-0',
                                } }}">
                                    <div class="rounded-xl border border-slate-200 bg-white py-2 shadow-lg">
                                        @foreach($navLink['children'] as $childLink)
                                            @include('layouts.partials.desktop-nav-child', ['childLink' => $childLink, 'depth' => 0])
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @else
                        <a href="{{ $navLink['href'] }}"
                            class="rounded-lg transition {{ $isTamilNav ? 'px-0.5 py-1 xl:px-1' : 'whitespace-nowrap px-0.5 py-2 xl:px-1.5' }} {{ $navLink['active'] ? 'bg-blue-50 font-bold text-wbb-700' : 'hover:bg-slate-50 hover:text-wbb-700' }}">
                            @if($isTamilNav)
                                @php
                                    $navLabelLines = preg_split('/\s+/u', $navLink['label'], 2) ?: [$navLink['label']];
                                @endphp
                                <span class="block">{{ $navLabelLines[0] }}</span>
                                @if(isset($navLabelLines[1]))
                                    <span class="block">{{ $navLabelLines[1] }}</span>
                                @endif
                            @else
                                {{ $navLink['label'] }}
                            @endif
                        </a>
                        @endif
                    @endforeach
                    <a href="{{ route('search') }}"
                        aria-label="{{ __('site.nav.search') }}"
                        title="{{ __('site.nav.search') }}"
                        class="shrink-0 rounded-lg p-1.5 transition xl:p-2 {{ request()->routeIs('search') ? 'bg-blue-50 text-wbb-700' : 'text-slate-600 hover:bg-slate-50 hover:text-wbb-700' }}">
                        <i data-lucide="search" class="h-4 w-4"></i>
                    </a>
                </nav>

                <!-- Mobile Hamburger Menu Toggle -->
                <button id="mobile-menu-btn" aria-label="{{ __('site.nav.open_menu') }}"
                    class="lg:hidden p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-hidden">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Drawer -->
        <nav id="mobile-menu" aria-label="{{ __('site.nav.navigation') }}" class="hidden lg:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-6 space-y-1">
            <a href="{{ route('home') }}"
                class="block px-3 py-2 rounded-md font-bold text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.home') }}</a>
            <a href="{{ route('about.vision') }}"
                class="block px-3 py-2 rounded-md font-bold text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.about') }}</a>
            <a href="{{ route('about.vision') }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.vision') }}</a>
            <a href="{{ route('about.history') }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.history') }}</a>
            <a href="{{ route('about.team') }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.team') }}</a>
            <div class="px-3 py-2 font-bold text-slate-700">{{ __('site.nav.schemes') }}</div>
            @foreach($navigationSchemeLinks ?? [] as $navigationSchemeLink)
                <a href="{{ $navigationSchemeLink['href'] }}"
                    class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ $navigationSchemeLink['label'] }}</a>
            @endforeach
            <a href="{{ route('publications') }}"
                class="block px-3 py-2 rounded-md font-bold text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.publications') }}</a>
            <a href="{{ route('publications', ['category' => 'Welfare Benefits Act']) }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.publications.categories.welfare_benefits_act') }}</a>
            <a href="{{ route('publications', ['category' => 'Gazettes']) }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.publications.categories.gazettes') }}</a>
            <a href="{{ route('publications', ['category' => 'Circulars']) }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.publications.categories.circulars') }}</a>
            <a href="{{ route('publications', ['category' => 'Annual Reports']) }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.publications.categories.annual_reports') }}</a>
            <a href="{{ route('publications', ['category' => 'Training Materials']) }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.publications.categories.training_materials') }}</a>
            <a href="{{ route('publications', ['category' => 'forms-handbooks']) }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.publications.categories.forms_handbooks') }}</a>
            <div class="px-3 py-2 font-bold text-slate-700">{{ __('site.nav.citizen_services') }}</div>
            <a href="{{ route('social-registry') }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.social_registry') }}</a>
            <a href="{{ route('social-registry') }}#social-protection"
                class="block px-3 py-2 pl-10 rounded-md text-sm font-normal text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.social_protection') }}</a>
            <a href="{{ route('social-registry') }}#what-is-a-social-registry"
                class="block px-3 py-2 pl-10 rounded-md text-sm font-normal text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.what_is_social_registry') }}</a>
            <a href="{{ route('social-registry') }}#scope-and-coverage"
                class="block px-3 py-2 pl-14 rounded-md text-xs font-normal text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.scope_and_coverage') }}</a>
            <a href="{{ route('social-registry') }}#inclusion-criteria"
                class="block px-3 py-2 pl-10 rounded-md text-sm font-normal text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.inclusion_criteria') }}</a>
            <a href="{{ route('faq') }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.faq') }}</a>
            <a href="{{ route('contact.index') }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.complaints') }}</a>
            <a href="https://eservices.wbb.gov.lk/aswesuma/2025" target="_blank" rel="noopener noreferrer"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.go_to_social_registry') }}</a>
            <a href="https://eservices.wbb.gov.lk/" target="_blank" rel="noopener noreferrer"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.appeals_objections') }}</a>
            <a href="https://iwms.wbb.gov.lk/household/search" target="_blank" rel="noopener noreferrer"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.beneficiary_data') }}</a>
            <div class="px-3 py-2 font-bold text-slate-700">{{ __('site.nav.media_press') }}</div>
            <a href="{{ route('media', ['category' => 'Latest News']) }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.latest_news') }}</a>
            <a href="{{ route('media', ['status' => 'archived']) }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.archived_news') }}</a>
            <a href="{{ route('media', ['category' => 'Press Release']) }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.press_release') }}</a>
            <a href="{{ route('media', ['category' => 'Notice']) }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.notice') }}</a>
            <a href="{{ route('media', ['category' => 'Workshop']) }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.workshop') }}</a>
            <a href="{{ route('events') }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.events') }}</a>
            <a href="{{ route('newsletters') }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.newsletter') }}</a>
            <a href="{{ route('videos') }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.video_gallery') }}</a>
            <div class="px-3 py-2 font-bold text-slate-700">{{ __('site.nav.rti_short') }}</div>
            <a href="{{ route('rti.act') }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.rti_act') }}</a>
            <a href="{{ route('rti.regulations') }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.rti_regulations') }}</a>
            <a href="{{ route('rti.application-form') }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.rti_application_form') }}</a>
            <a href="{{ route('rti.information-officer') }}"
                class="block px-3 py-2 pl-6 rounded-md text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.rti_information_officer') }}</a>
            <a href="{{ route('procurements') }}"
                class="block px-3 py-2 rounded-md font-bold text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.procurements') }}</a>
            <a href="{{ route('contact.index') }}"
                class="block px-3 py-2 rounded-md font-bold text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.contact_us') }}</a>
            <a href="{{ route('search') }}"
                class="block px-3 py-2 rounded-md font-bold text-slate-700 hover:bg-blue-50 hover:text-wbb-700">{{ __('site.nav.search') }}</a>

            <div class="pt-3 border-t border-slate-200 space-y-2">
                <a href="https://eservices.wbb.gov.lk/aswesuma/2025" target="_blank" rel="noopener noreferrer"
                    class="block text-center font-bold text-xs py-2 px-3 rounded-lg bg-wbb-800 text-white">
                    {{ __('site.nav.social_registry') }}
                </a>
            </div>

            <div class="pt-4 border-t border-slate-200 flex justify-end">
                <a href="tel:1924" class="text-xs text-amber-700 font-bold flex items-center gap-1">
                    <i data-lucide="phone" class="w-3.5 h-3.5"></i>
                    {{ __('site.hotline') }}
                </a>
            </div>
        </nav>
    </div>
    </header>

    <!-- Main Content Container -->
    <main class="grow">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-lg flex items-start gap-3 shadow-sm">
                    <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5"></i>
                    <div>
                        <div class="font-semibold text-sm">{{ __('site.success') }}</div>
                        <div class="text-xs sm:text-sm">{{ session('success') }}</div>
                    </div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-rose-50 border border-rose-300 text-rose-800 px-4 py-3 rounded-lg flex items-start gap-3 shadow-sm">
                    <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5"></i>
                    <div>
                        <div class="font-semibold text-sm">{{ __('site.notice') }}</div>
                        <div class="text-xs sm:text-sm">{{ session('error') }}</div>
                    </div>
                </div>
            </div>
        @endif
        @yield('content')
    </main>

    <!-- Pre-Footer Hotline Banner -->
    <section class="relative z-20 bg-slate-100 py-8 border-t border-slate-200" aria-labelledby="footer-assistance-heading">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex flex-col items-center gap-4 text-center md:flex-row md:text-left">
                <div
                    class="w-14 h-14 rounded-full bg-amber-100 border border-amber-400 flex items-center justify-center shrink-0 mx-auto md:mx-0">
                    <i data-lucide="headphones" class="w-7 h-7 text-amber-700"></i>
                </div>
                <div>
                    <h3 id="footer-assistance-heading" class="text-lg font-bold text-black">{{ __('site.footer.need_assistance') }}</h3>
                    <p class="text-black text-sm font-medium">{{ __('site.footer.hotline_hours') }}</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="tel:1924"
                   class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-400 text-slate-950 px-5 py-3 rounded-xl font-semibold text-sm shadow-lg hover:shadow-xl transition">
                    <i data-lucide="phone-call" class="w-4 h-4"></i>
                    <span>{{ __('site.footer.dial') }}</span>
                </a>
                <a href="{{ route('contact.index') }}"
                    class="inline-flex items-center gap-2 bg-wbb-800 hover:bg-wbb-700 text-white px-5 py-3 rounded-xl font-semibold text-sm transition">
                    <i data-lucide="mail" class="w-4 h-4"></i>
                    <span>{{ __('site.footer.send_message') }}</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Main Government Footer -->
    <footer class="relative z-20 bg-wbb-900 text-slate-400 text-sm border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
                <!-- Org Overview -->
                <div class="space-y-4">
                    <div>
                        <img src="{{ asset('images/wbb-footer-brand.png') }}"
                            alt="{{ __('site.home.board_name') }}"
                            class="h-16 w-auto max-w-full object-contain object-left sm:h-20">
                    </div>
                    <p class="text-sm leading-relaxed text-slate-300">
                        {{ __('site.footer.established') }}
                    </p>
                    <nav aria-label="Social media" class="flex items-center gap-2 pt-1">
                        <a href="https://www.facebook.com/p/Welfare-Benefits-Board-100086129425425/" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-700 bg-slate-800 text-slate-300 transition hover:border-amber-400 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400">
                            <i data-lucide="facebook" class="h-4 w-4" aria-hidden="true"></i>
                        </a>
                        <a href="https://www.youtube.com/@welfarebenefitboardlk8935" target="_blank" rel="noopener noreferrer" aria-label="YouTube" title="YouTube"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-700 bg-slate-800 text-slate-300 transition hover:border-amber-400 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400">
                            <i data-lucide="youtube" class="h-4 w-4" aria-hidden="true"></i>
                        </a>
                    </nav>
                    <div class="pt-2 text-xs text-slate-300">
                        <div class="font-semibold text-white mb-1">{{ __('site.footer.bank_partners') }}</div>
                        <div class="flex flex-wrap gap-2 text-[11px]">
                            <span class="bg-slate-800 px-2 py-1 rounded border border-slate-700">Bank of Ceylon</span>
                            <span class="bg-slate-800 px-2 py-1 rounded border border-slate-700">People's Bank</span>
                            <span class="bg-slate-800 px-2 py-1 rounded border border-slate-700">National Savings
                                Bank</span>
                            <span class="bg-slate-800 px-2 py-1 rounded border border-slate-700">Regional Development
                                Bank</span>
                        </div>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="space-y-3">
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider border-b border-slate-800 pb-2">
                        {{ __('site.footer.organization') }}
                    </h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('about.vision') }}"
                                class="hover:text-amber-400 transition flex items-center gap-1.5"><i
                                    data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                {{ __('site.nav.vision') }}</a></li>
                        <li><a href="{{ route('about.history') }}"
                                class="hover:text-amber-400 transition flex items-center gap-1.5"><i
                                    data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                {{ __('site.nav.history') }}</a></li>
                        <li><a href="{{ route('about.team') }}"
                                class="hover:text-amber-400 transition flex items-center gap-1.5"><i
                                    data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                {{ __('site.nav.team') }}</a></li>
                        <li><a href="{{ route('publications') }}"
                                class="hover:text-amber-400 transition flex items-center gap-1.5"><i
                                    data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                {{ __('site.footer.acts_gazettes') }}</a></li>
                        <li><a href="{{ route('careers') }}"
                                class="hover:text-amber-400 transition flex items-center gap-1.5"><i
                                    data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                {{ __('site.nav.careers') }}</a></li>
                        <li><a href="{{ route('procurements') }}"
                                class="hover:text-amber-400 transition flex items-center gap-1.5"><i
                                    data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                {{ __('site.nav.procurements') }}</a></li>
                    </ul>
                </div>

                <!-- External Welfare Portals -->
                <div class="space-y-3">
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider border-b border-slate-800 pb-2">
                        {{ __('site.footer.external_portals') }}
                    </h4>
                    <ul class="space-y-2 text-sm">
                        <li>
                            <a href="https://eservices.wbb.gov.lk" target="_blank"
                                class="hover:text-amber-400 transition flex items-center justify-between">
                                <span class="flex items-center gap-1.5"><i data-lucide="external-link"
                                        class="w-3.5 h-3.5 text-amber-400"></i>
                                    {{ __('site.footer.external_appeals') }}</span>
                                <span class="text-[10px] text-slate-300">eservices.wbb.gov.lk</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://eservices.wbb.gov.lk/aswesuma/2025" target="_blank"
                                class="hover:text-amber-400 transition flex items-center justify-between">
                                <span class="flex items-center gap-1.5"><i data-lucide="external-link"
                                        class="w-3.5 h-3.5 text-amber-400"></i>
                                    {{ __('site.nav.social_registry') }}</span>
                                <span class="text-[10px] text-slate-300">eservices.wbb.gov.lk</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://www.treasury.gov.lk" target="_blank"
                                class="hover:text-amber-400 transition flex items-center justify-between">
                                <span class="flex items-center gap-1.5"><i data-lucide="external-link"
                                        class="w-3.5 h-3.5 text-amber-400"></i>
                                    {{ __('site.footer.finance_ministry') }}</span>
                                <span class="text-[10px] text-slate-300">treasury.gov.lk</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Headquarters Location & Contact -->
                <div class="space-y-3">
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider border-b border-slate-800 pb-2">
                        {{ __('site.footer.headquarters') }}
                    </h4>
                    <div class="space-y-2 text-sm">
                        <div class="flex items-start gap-2">
                            <i data-lucide="map-pin" class="w-4 h-4 text-amber-400 shrink-0 mt-0.5"></i>
                            <div>
                                <strong class="text-white">J.R. Jayawardena Centre</strong><br>
                                191 Srimath Anagarika Dharmapala Mawatha,<br>
                                Town Hall, Colombo 00700, Sri Lanka
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <i data-lucide="phone" class="w-4 h-4 text-amber-400 shrink-0"></i>
                            <span>{{ __('site.footer.general_phone') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i data-lucide="mail" class="w-4 h-4 text-amber-400 shrink-0"></i>
                            <a href="mailto:info@iwms.wbb.gov.lk"
                                class="hover:text-white transition">info@iwms.wbb.gov.lk</a>
                        </div>
                        <div class="flex items-center gap-2">
                            <i data-lucide="external-link" class="w-4 h-4 text-amber-400 shrink-0"></i>
                            <a href="https://maps.google.com/?q=J+R+Jayawardena+Centre+Colombo" target="_blank"
                                class="text-amber-400 hover:underline">
                                {{ __('site.footer.view_map') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright & Compliance -->
            <div class="mt-12 pt-8 border-t border-slate-800/80 text-center text-xs text-slate-400">
                <nav aria-label="{{ __('site.footer.legal') }}" class="mb-4 flex flex-wrap items-center justify-center gap-x-5 gap-y-2">
                    <a href="{{ route('legal.privacy') }}" @class(['transition hover:text-amber-400', 'text-amber-400' => request()->routeIs('legal.privacy')])>{{ __('site.footer.privacy_policy') }}</a>
                    <a href="{{ route('legal.copyright') }}" @class(['transition hover:text-amber-400', 'text-amber-400' => request()->routeIs('legal.copyright')])>{{ __('site.footer.copyright_notice') }}</a>
                    <a href="{{ route('legal.disclaimer') }}" @class(['transition hover:text-amber-400', 'text-amber-400' => request()->routeIs('legal.disclaimer')])>{{ __('site.footer.disclaimer') }}</a>
                    <a href="{{ route('admin.login') }}" class="transition hover:text-amber-400">{{ __('site.cms_login') }}</a>
                    <button type="button" data-cookie-settings class="transition hover:text-amber-400">{{ __('site.cookies.settings') }}</button>
                </nav>
                {{ __('site.footer.copyright', ['year' => date('Y')]) }}
            </div>
            <!-- <p class="mt-4 text-right text-[10px] text-slate-400/20">Developer - Avantha Jayathunga</p> -->
        </div>
    </footer>

    @include('frontend.partials.accessibility-tools')

    <!-- Fixed Right-Edge Language Switcher -->
    <nav
        id="side-language-switcher"
        aria-label="{{ __('site.language') }}"
        aria-hidden="true"
        inert
        class="side-language-switcher fixed right-0 top-1/2 z-40 hidden -translate-y-1/2 flex-col overflow-hidden rounded-l-xl border border-r-0 border-white/15 bg-wbb-900/95 shadow-xl shadow-wbb-950/30 backdrop-blur-sm md:flex"
    >
        @foreach ([
            'en' => ['label' => 'En', 'name' => 'English'],
            'si' => ['label' => 'Si', 'name' => 'සිංහල'],
            'ta' => ['label' => 'Ta', 'name' => 'தமிழ்'],
        ] as $code => $label)
            <a
                href="{{ \App\Support\LocalizedUrl::current($code, true) }}"
                lang="{{ $code }}"
                @if (app()->getLocale() === $code) aria-current="true" @endif
                aria-label="{{ $label['name'] }}"
                class="px-2.5 py-2 text-center text-[11px] leading-tight transition focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-amber-400 sm:px-3 sm:py-2.5 sm:text-xs {{ $loop->first ? '' : 'border-t border-white/10' }} {{ app()->getLocale() === $code ? 'bg-amber-500 font-bold text-slate-950' : 'font-medium text-slate-100 hover:bg-wbb-800 hover:text-amber-300' }}"
            >{{ $label['label'] }}</a>
        @endforeach
    </nav>

    <button
        type="button"
        id="scroll-to-top"
        class="fixed bottom-6 left-1/2 z-40 hidden h-12 w-12 -translate-x-1/2 items-center justify-center rounded-full bg-wbb-900 text-white shadow-lg ring-1 ring-white/20 transition hover:bg-wbb-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-400"
        aria-label="{{ __('site.scroll_to_top') }}"
    >
        <i data-lucide="arrow-up" class="h-5 w-5" aria-hidden="true"></i>
    </button>

    @stack('scripts')
</body>

</html>