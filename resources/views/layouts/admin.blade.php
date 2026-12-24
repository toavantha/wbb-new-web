<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard') | Welfare Benefits Board - Sri Lanka</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/wbb-mark.png') }}">

    <!-- Google Fonts -->
<!-- Local Fontsource fonts enabled; external Google Fonts disabled -->
<!--    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
-->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-slate-100 text-slate-800 font-sans antialiased flex h-screen overflow-hidden">

    <!-- Sidebar Navigation -->
    <aside id="admin-sidebar" class="w-64 bg-wbb-900 text-slate-300 flex flex-col shrink-0 transition-all duration-300 z-40 fixed inset-y-0 left-0 lg:static lg:translate-x-0 -translate-x-full">
        <!-- Brand Header -->
        <div class="h-20 flex items-center gap-3 px-6 border-b border-slate-800 bg-wbb-900/90">
            <img src="{{ asset('images/wbb-mark.png') }}" alt="Welfare Benefits Board logo" class="h-9 w-9 shrink-0 object-contain">
            <div>
                <div class="font-bold text-white text-base leading-tight">WBB CMS</div>
                <div class="text-[10px] text-amber-400 font-semibold tracking-wider uppercase">Website Admin Panel</div>
            </div>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-1 text-xs font-semibold">
            <div class="text-[10px] font-bold text-slate-400 px-3 py-1 uppercase tracking-wider">Site Administration</div>

            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                <span>Dashboard Overview</span>
            </a>

            @can('manage-cms-users')
                <a href="{{ route('admin.activity.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.activity.*') ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="history" class="w-4 h-4"></i>
                    <span>CMS Activity</span>
                </a>
            @endcan

            <div class="pt-4 text-[10px] font-bold text-slate-400 px-3 py-1 uppercase tracking-wider">Content Modules</div>

            <details id="admin-home-menu" class="group"{{ request()->routeIs('admin.hero-slides.*', 'admin.important-information.*', 'admin.government-affiliations.*') ? ' open' : '' }}>
                <summary class="flex cursor-pointer list-none items-center gap-3 rounded-lg px-3 py-2.5 transition hover:bg-slate-800 hover:text-white {{ request()->routeIs('admin.hero-slides.*', 'admin.important-information.*', 'admin.government-affiliations.*') ? 'text-white' : '' }} [&::-webkit-details-marker]:hidden">
                    <i data-lucide="house" class="h-4 w-4"></i>
                    <span class="flex-1">Home Page</span>
                    <i data-lucide="chevron-right" class="h-4 w-4 transition group-open:rotate-90"></i>
                </summary>
                <div class="mt-1 space-y-1">
                    <a href="{{ route('admin.hero-slides.index') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.hero-slides.*') ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                        <span>Homepage Slideshow</span>
                    </a>
                    <a href="{{ route('admin.important-information.index') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.important-information.*') ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                        <span>Important Information</span>
                    </a>
                    @can('manage-cms-users')
                        <a href="{{ route('admin.government-affiliations.index') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.government-affiliations.*') ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                            <span>Government Affiliation</span>
                        </a>
                    @endcan
                </div>
            </details>

            <details id="admin-about-menu" class="group"{{ request()->routeIs('admin.about.*', 'admin.employees.*', 'admin.board-members.*') ? ' open' : '' }}>
                <summary class="flex cursor-pointer list-none items-center gap-3 rounded-lg px-3 py-2.5 transition hover:bg-slate-800 hover:text-white {{ request()->routeIs('admin.about.*', 'admin.employees.*', 'admin.board-members.*') ? 'text-white' : '' }} [&::-webkit-details-marker]:hidden">
                    <i data-lucide="landmark" class="h-4 w-4"></i>
                    <span class="flex-1">About the Board</span>
                    <i data-lucide="chevron-right" class="h-4 w-4 transition group-open:rotate-90"></i>
                </summary>
                <div class="mt-1 space-y-1">
                    <a href="{{ route('admin.about.edit', 'vision') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.about.*') && request()->route('page') === 'vision' ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                        <span>Vision, Mission and Objectives</span>
                    </a>
                    <a href="{{ route('admin.about.edit', 'history') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.about.*') && request()->route('page') === 'history' ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                        <span>History</span>
                    </a>
                    <a href="{{ route('admin.employees.index') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.employees.*') ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                        <span>Employee Directory</span>
                    </a>
                    @can('manage-cms-users')
                        <a href="{{ route('admin.board-members.index') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.board-members.*') ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                            <span>Board of Directors</span>
                        </a>
                    @endcan
                </div>
            </details>

            <a href="{{ route('admin.welfare-schemes.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.welfare-schemes.*') ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="hand-heart" class="w-4 h-4"></i>
                <span>Welfare Schemes</span>
            </a>

            <details id="admin-documents-menu" class="group"{{ request()->routeIs('admin.publications.*', 'admin.downloads.*') ? ' open' : '' }}>
                <summary class="flex cursor-pointer list-none items-center gap-3 rounded-lg px-3 py-2.5 transition hover:bg-slate-800 hover:text-white {{ request()->routeIs('admin.publications.*', 'admin.downloads.*') ? 'text-white' : '' }} [&::-webkit-details-marker]:hidden">
                    <i data-lucide="file-text" class="h-4 w-4"></i>
                    <span class="flex-1">Key Documents</span>
                    <i data-lucide="chevron-right" class="h-4 w-4 transition group-open:rotate-90"></i>
                </summary>
                <div class="mt-1 space-y-1">
                    <a href="{{ route('admin.publications.index') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.publications.*') ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                        <span>Documents</span>
                    </a>
                    <a href="{{ route('admin.downloads.index') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.downloads.*') ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                        <span>Forms & Handbooks</span>
                    </a>
                </div>
            </details>

            <a href="{{ route('admin.faqs.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.faqs.*') ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="circle-help" class="w-4 h-4"></i>
                <span>FAQs</span>
            </a>

            <details id="admin-media-menu" class="group"{{ request()->routeIs('admin.news.*', 'admin.newsletters.*', 'admin.videos.*', 'admin.events.*') ? ' open' : '' }}>
                <summary class="flex cursor-pointer list-none items-center gap-3 rounded-lg px-3 py-2.5 transition hover:bg-slate-800 hover:text-white {{ request()->routeIs('admin.news.*', 'admin.newsletters.*', 'admin.videos.*', 'admin.events.*') ? 'text-white' : '' }} [&::-webkit-details-marker]:hidden">
                    <i data-lucide="newspaper" class="h-4 w-4"></i>
                    <span class="flex-1">Media</span>
                    <i data-lucide="chevron-right" class="h-4 w-4 transition group-open:rotate-90"></i>
                </summary>
                <div class="mt-1 space-y-1">
                    <a href="{{ route('admin.news.index') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.news.*') ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                        <span>News & Press Releases</span>
                    </a>
                    <a href="{{ route('admin.newsletters.index') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.newsletters.*') ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                        <span>Newsletters</span>
                    </a>
                    <a href="{{ route('admin.videos.index') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.videos.*') ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                        <span>Video Gallery</span>
                    </a>
                    <a href="{{ route('admin.events.index') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.events.*') ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                        <span>Events</span>
                    </a>
                </div>
            </details>

            <details id="admin-rti-menu" class="group"{{ request()->routeIs('admin.rti.*') ? ' open' : '' }}>
                <summary class="flex cursor-pointer list-none items-center gap-3 rounded-lg px-3 py-2.5 transition hover:bg-slate-800 hover:text-white {{ request()->routeIs('admin.rti.*') ? 'text-white' : '' }} [&::-webkit-details-marker]:hidden">
                    <i data-lucide="scale" class="h-4 w-4"></i>
                    <span class="flex-1">RTI</span>
                    <i data-lucide="chevron-right" class="h-4 w-4 transition group-open:rotate-90"></i>
                </summary>
                <div class="mt-1 space-y-1">
                    <a href="{{ route('admin.rti.documents.edit', 'act') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.rti.documents.*') && request()->route('section') === 'act' ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                        <span>RTI Act</span>
                    </a>
                    <a href="{{ route('admin.rti.documents.edit', 'regulations') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.rti.documents.*') && request()->route('section') === 'regulations' ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                        <span>RTI Regulations</span>
                    </a>
                    <a href="{{ route('admin.rti.documents.edit', 'application-form') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.rti.documents.*') && request()->route('section') === 'application-form' ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                        <span>RTI Application Form</span>
                    </a>
                    <a href="{{ route('admin.rti.information-officer.edit') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.rti.information-officer.*') ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                        <span>Information Officer</span>
                    </a>
                </div>
            </details>

            <details id="admin-procurements-menu" class="group"{{ request()->routeIs('admin.procurements.*', 'admin.contract-awards.*') ? ' open' : '' }}>
                <summary class="flex cursor-pointer list-none items-center gap-3 rounded-lg px-3 py-2.5 transition hover:bg-slate-800 hover:text-white {{ request()->routeIs('admin.procurements.*', 'admin.contract-awards.*') ? 'text-white' : '' }} [&::-webkit-details-marker]:hidden">
                    <i data-lucide="clipboard-list" class="h-4 w-4"></i>
                    <span class="flex-1">Procurements & Tenders</span>
                    <i data-lucide="chevron-right" class="h-4 w-4 transition group-open:rotate-90"></i>
                </summary>
                <div class="mt-1 space-y-1">
                    <a href="{{ route('admin.procurements.index') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.procurements.*') ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                        <span>Procurement Notices</span>
                    </a>
                    <a href="{{ route('admin.contract-awards.index') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.contract-awards.*') ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                        <span>Publication of Contract Awards</span>
                    </a>
                </div>
            </details>

            @can('manage-cms-users')
                <a href="{{ route('admin.contact-information.edit') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.contact-information.*') ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="map-pin" class="w-4 h-4"></i>
                    <span>Contact Information</span>
                </a>
            @endcan

            <a href="{{ route('admin.careers.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.careers.*') ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="briefcase" class="w-4 h-4"></i>
                <span>Vacancies & Careers</span>
            </a>

            <details id="admin-legal-menu" class="group"{{ request()->routeIs('admin.legal.*') ? ' open' : '' }}>
                <summary class="flex cursor-pointer list-none items-center gap-3 rounded-lg px-3 py-2.5 transition hover:bg-slate-800 hover:text-white {{ request()->routeIs('admin.legal.*') ? 'text-white' : '' }} [&::-webkit-details-marker]:hidden">
                    <i data-lucide="shield-check" class="h-4 w-4"></i>
                    <span class="flex-1">Legal & Trust Factors</span>
                    <i data-lucide="chevron-right" class="h-4 w-4 transition group-open:rotate-90"></i>
                </summary>
                <div class="mt-1 space-y-1">
                    <a href="{{ route('admin.legal.edit', 'privacy-policy') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.legal.*') && request()->route('slug') === 'privacy-policy' ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                        <span>Privacy Policy</span>
                    </a>
                    <a href="{{ route('admin.legal.edit', 'copyright-notice') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.legal.*') && request()->route('slug') === 'copyright-notice' ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                        <span>Copyright Notice</span>
                    </a>
                    <a href="{{ route('admin.legal.edit', 'disclaimer') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.legal.*') && request()->route('slug') === 'disclaimer' ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                        <span>Disclaimer</span>
                    </a>
                </div>
            </details>

            @can('manage-cms-users')
                <details id="admin-cms-modules-menu" class="group"{{ request()->routeIs('admin.users.*') ? ' open' : '' }}>
                    <summary class="flex cursor-pointer list-none items-center gap-3 rounded-lg px-3 py-2.5 transition hover:bg-slate-800 hover:text-white {{ request()->routeIs('admin.users.*') ? 'text-white' : '' }} [&::-webkit-details-marker]:hidden">
                        <i data-lucide="settings" class="h-4 w-4"></i>
                        <span class="flex-1">CMS Modules</span>
                        <i data-lucide="chevron-right" class="h-4 w-4 transition group-open:rotate-90"></i>
                    </summary>
                    <div class="mt-1 space-y-1">
                        <a href="{{ route('admin.users.current') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.users.current', 'admin.users.edit', 'admin.users.update', 'admin.users.temporary-password', 'admin.users.destroy') ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                            <span>Current CMS Users</span>
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 rounded-lg py-2.5 pr-3 pl-9 transition {{ request()->routeIs('admin.users.index') ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                            <span>User Registrations</span>
                        </a>
                    </div>
                </details>
            @endcan

            @can('view-citizen-inquiries')
                <a href="{{ route('admin.contacts.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.contacts.*') ? 'bg-amber-500 text-slate-950 font-bold shadow-xs' : 'hover:bg-slate-800 hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                        <span>Citizen Inquiries</span>
                    </span>
                    @php
                        $newMsgCount = \App\Models\ContactMessage::where('status', 'New')->count();
                    @endphp
                    @if($newMsgCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ request()->routeIs('admin.contacts.*') ? 'bg-slate-950 text-white' : 'bg-blue-500 text-white' }}">
                            {{ $newMsgCount }}
                        </span>
                    @endif
                </a>
            @endcan

            <div class="pt-4 text-[10px] font-bold text-slate-400 px-3 py-1 uppercase tracking-wider">External Systems</div>

            <a href="https://iwms.wbb.gov.lk" target="_blank" class="flex items-center justify-between px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-amber-400 transition">
                <div class="flex items-center gap-3">
                    <i data-lucide="external-link" class="w-4 h-4"></i>
                    <span>IWMS System</span>
                </div>
                <span class="text-[10px] text-slate-400">External</span>
            </a>

            <a href="https://eservices.wbb.gov.lk" target="_blank" class="flex items-center justify-between px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-amber-400 transition">
                <div class="flex items-center gap-3">
                    <i data-lucide="external-link" class="w-4 h-4"></i>
                    <span>eServices System</span>
                </div>
                <span class="text-[10px] text-slate-400">External</span>
            </a>

            <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition">
                <i data-lucide="globe" class="w-4 h-4"></i>
                <span>View Public Site</span>
            </a>
        </nav>

        <!-- Current User Card & Logout -->
        <div class="p-4 border-t border-slate-800 bg-wbb-900/60">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-full bg-amber-500 text-slate-950 font-bold flex items-center justify-center text-sm shrink-0">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="overflow-hidden">
                    <div class="text-xs font-bold text-white truncate">{{ Auth::user()->name ?? 'Administrator' }}</div>
                    <div class="text-[10px] text-amber-400 font-medium capitalize">{{ Auth::user()->role ?? 'Admin' }}</div>
                </div>
            </div>
            <a href="{{ route('admin.password.edit') }}" class="mb-2 flex w-full items-center justify-center gap-2 rounded-lg bg-slate-800 px-3 py-2 text-xs font-semibold text-slate-300 transition hover:bg-slate-700 hover:text-white">
                <i data-lucide="key-round" class="h-3.5 w-3.5"></i>
                <span>Change Password</span>
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 bg-slate-800 hover:bg-rose-900/60 hover:text-rose-200 text-slate-300 rounded-lg text-xs font-semibold transition">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <!-- Top Header Bar -->
        <header class="h-20 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between shrink-0">
            <div class="flex items-center gap-4">
                <button id="sidebar-toggle" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div>
                    <h1 class="text-base sm:text-lg font-bold text-slate-900">@yield('page_title', 'Administrative Dashboard')</h1>
                    <div class="text-xs text-slate-500">Welfare Benefits Board of Sri Lanka</div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                    <i data-lucide="globe" class="w-3.5 h-3.5 text-slate-500"></i>
                    <span>Public Site</span>
                </a>
                <div class="text-xs text-slate-500 bg-slate-100 px-3 py-1.5 rounded-lg font-mono">
                    {{ date('Y-m-d') }}
                </div>
            </div>
        </header>

        <!-- Main Workspace (Scrollable) -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
            <!-- Flash Notifications -->
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-xl flex items-start gap-3 shadow-xs">
                    <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5"></i>
                    <div class="text-xs sm:text-sm font-medium">{{ session('success') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-rose-50 border border-rose-300 text-rose-800 px-4 py-3 rounded-xl flex items-start gap-3 shadow-xs">
                    <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5"></i>
                    <div class="text-xs sm:text-sm font-medium">{{ session('error') }}</div>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 bg-rose-50 border border-rose-300 text-rose-800 px-4 py-3 rounded-xl shadow-xs">
                    <div class="font-bold text-xs uppercase tracking-wider mb-1 flex items-center gap-1.5">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600"></i>
                        Please resolve the following input errors:
                    </div>
                    <ul class="list-disc list-inside text-xs space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
