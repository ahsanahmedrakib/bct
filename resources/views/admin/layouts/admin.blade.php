<!DOCTYPE html>
<html lang="en" class="admin-layout h-full antialiased">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - BCT</title>
    <meta name="robots" content="noindex, nofollow">

    <script>
        (function() {
            if (!localStorage.getItem('bct_admin_token')) {
                window.location.replace(@json(route('admin.login')));
            }
        })();
    </script>

    <link rel="icon" type="image/png" href="{{ asset('/favicon.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/admin.js'])
    @stack('styles')

    <style>
        /* Slightly larger base size so the whole admin panel is easier to read. */
        html.admin-layout {
            font-size: 18px;
        }

        /* Bigger, bolder buttons so actions stand out. */
        main button {
            font-weight: 700;
        }

        main button:not(.size-6):not(.size-8):not([data-page]) {
            min-height: 2.4rem;
            font-size: 0.8125rem;
        }

        /* Selects (category filter, page size, forms) match the button size. */
        main select {
            min-height: 2.4rem;
            font-size: 0.8125rem;
            font-weight: 600;
        }

        /* Larger edit / delete icons and their labels. */
        main [data-action] {
            font-size: 0.8125rem;
        }

        main [data-action] i {
            font-size: 0.9rem;
        }

        /* Category filter, Refresh and Edit controls get a 2px border. */
        main #filterCategory,
        main #refreshBtn,
        main [data-action="edit"] {
            border-width: 2px !important;
            border-style: solid !important;
        }

        main [data-action="edit"] {
            border-color: #94a3b8 !important;
        }

        main [data-action="edit"]:hover {
            border-color: #157cc1 !important;
            background-color: #eff6ff !important;
            color: #157cc1 !important;
        }

        /* Icon-only action buttons get a bigger hit area. */
        main button.size-8[data-action],
        main button.size-8[data-close-modal] {
            width: 2.5rem;
            height: 2.5rem;
        }

        main button[data-close-modal] i {
            font-size: 0.95rem;
        }

        /* Bigger remove (x) buttons on multi-image previews. */
        main [data-remove-gallery],
        main [data-remove-new-gallery] {
            width: 1.75rem;
            height: 1.75rem;
            font-size: 0.85rem;
        }

        /* Delete and cancel buttons are filled red. */
        main [data-action="delete"],
        main button[data-close-modal] {
            background-color: #dc2626 !important;
            border-color: #dc2626 !important;
            color: #ffffff !important;
        }

        main [data-action="delete"]:hover,
        main button[data-close-modal]:hover {
            background-color: #b91c1c !important;
            border-color: #b91c1c !important;
            color: #ffffff !important;
        }

        main [data-action="delete"] i,
        main button[data-close-modal] i {
            color: #ffffff !important;
        }

        /* Square upload box: show the "+ upload" placeholder only while
           there is no preview image inside it. */
        .upload-box:has(.upload-preview:not(.hidden)) .upload-placeholder {
            display: none;
        }

        .upload-box:has(.upload-preview:not(.hidden)) {
            border-style: solid;
        }

        /* Regular admins can add, update and view, but never delete. */
        html[data-admin-role="admin"] [data-action="delete"] {
            display: none !important;
        }
    </style>
</head>

<body class="h-full bg-slate-100 text-slate-900">
    {{-- Full-page skeleton shown until the admin session is verified.
         The sidebar is static, so the skeleton only covers the content area. --}}
    <style>
        @media (min-width: 1024px) {
            #adminAuthSkeleton {
                left: 16rem;
            }
        }
    </style>
    <div id="adminAuthSkeleton" aria-hidden="true"
        class="fixed inset-0 z-100 flex bg-slate-100 transition-opacity duration-200">
        <div class="flex min-w-0 flex-1 flex-col">
            <div class="flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6">
                <div class="space-y-2">
                    <div class="h-5 w-36 animate-pulse rounded bg-slate-200"></div>
                    <div class="hidden h-3 w-48 animate-pulse rounded bg-slate-100 sm:block"></div>
                </div>
                <div class="size-9 animate-pulse rounded-full bg-slate-200"></div>
            </div>
            <div class="space-y-6 p-4 sm:p-6">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="h-28 animate-pulse rounded-xl border border-slate-200 bg-white"></div>
                    <div class="h-28 animate-pulse rounded-xl border border-slate-200 bg-white"></div>
                    <div class="h-28 animate-pulse rounded-xl border border-slate-200 bg-white"></div>
                    <div class="h-28 animate-pulse rounded-xl border border-slate-200 bg-white"></div>
                </div>
                <div class="h-72 animate-pulse rounded-xl border border-slate-200 bg-white"></div>
            </div>
        </div>
    </div>

    <div class="min-h-full">
        <aside id="adminSidebar"
            class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-[#0b1526] text-white transition-transform duration-200 lg:translate-x-0">
            <div class="flex h-16 shrink-0 items-center justify-center gap-3 border-b border-white/10 px-6">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('logo-white.svg') }}" alt="Logo">
                </a>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4">
                <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Menu</p>
                <a href="{{ route('admin.dashboard-view') }}"
                    class="mt-1 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.dashboard-view') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-gauge w-5 text-center {{ request()->routeIs('admin.dashboard-view') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Dashboard
                </a>
                <a href="{{ route('admin.icons') }}"
                    class="mt-0.5 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.icons') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-icons w-5 text-center {{ request()->routeIs('admin.icons') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Icon
                </a>

                <p class="mt-4 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Administration
                </p>
                <a href="{{ route('admin.admin-users') }}"
                    class="mt-1 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.admin-users') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-user-shield w-5 text-center {{ request()->routeIs('admin.admin-users') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Admin Users
                </a>

                <p class="mt-4 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500">HOMEPAGE</p>
                <a href="{{ route('admin.hero-slides') }}"
                    class="mt-1 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.hero-slides') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-image w-5 text-center {{ request()->routeIs('admin.hero-slides') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Hero Slides
                </a>
                <a href="{{ route('admin.marquee') }}"
                    class="mt-0.5 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.marquee') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-star w-5 text-center {{ request()->routeIs('admin.marquee') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Marquee
                </a>
                <a href="{{ route('admin.testimonials') }}"
                    class="mt-0.5 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.testimonials') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-quote-right w-5 text-center {{ request()->routeIs('admin.testimonials') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Testimonials
                </a>

                @php
                    $categoryNavActive = fn($type) => request()->routeIs('admin.categories') &&
                        request()->query('type') === $type;
                @endphp

                <p class="mt-4 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500">WEB</p>
                <a href="{{ route('admin.categories', ['type' => 'web']) }}"
                    class="mt-1 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ $categoryNavActive('web') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-tags w-5 text-center {{ $categoryNavActive('web') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Portfolio Category
                </a>
                <a href="{{ route('admin.portfolio') }}"
                    class="mt-0.5 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.portfolio') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-folder-open w-5 text-center {{ request()->routeIs('admin.portfolio') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Portfolio
                </a>

                <p class="mt-4 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500">DOMAIN AND
                    HOSTING</p>
                <a href="{{ route('admin.categories', ['type' => 'domain-hosting']) }}"
                    class="mt-1 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ $categoryNavActive('domain-hosting') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-tags w-5 text-center {{ $categoryNavActive('domain-hosting') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Domain &amp; Hosting Category
                </a>
                <a href="{{ route('admin.domain-hosting-plans') }}"
                    class="mt-0.5 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.domain-hosting-plans') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-globe w-5 text-center {{ request()->routeIs('admin.domain-hosting-plans') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Domain &amp; Hosting Plans
                </a>

                <p class="mt-4 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500">INTERNET</p>
                <a href="{{ route('admin.categories', ['type' => 'pricing']) }}"
                    class="mt-1 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ $categoryNavActive('pricing') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-tags w-5 text-center {{ $categoryNavActive('pricing') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Pricing Category
                </a>
                <a href="{{ route('admin.pricing-plans') }}"
                    class="mt-0.5 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.pricing-plans') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-tags w-5 text-center {{ request()->routeIs('admin.pricing-plans') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Pricing Plans
                </a>
                <a href="{{ route('admin.internet-hero-slides') }}"
                    class="mt-0.5 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.internet-hero-slides') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-image w-5 text-center {{ request()->routeIs('admin.internet-hero-slides') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Hero Slides
                </a>
                <a href="{{ route('admin.coverage') }}"
                    class="mt-0.5 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.coverage') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-map-location-dot w-5 text-center {{ request()->routeIs('admin.coverage') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Coverage
                </a>
                <a href="{{ route('admin.ftp-servers') }}"
                    class="mt-0.5 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.ftp-servers') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-server w-5 text-center {{ request()->routeIs('admin.ftp-servers') ? 'text-white' : 'text-brand-blue' }}"></i>
                    FTP &amp; Media Servers
                </a>

                <p class="mt-4 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500">PAGES</p>
                <a href="{{ route('admin.categories', ['type' => 'projects']) }}"
                    class="mt-1 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ $categoryNavActive('projects') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-folder-tree w-5 text-center {{ $categoryNavActive('projects') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Project Category
                </a>
                <a href="{{ route('admin.projects') }}"
                    class="mt-0.5 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.projects') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-diagram-project w-5 text-center {{ request()->routeIs('admin.projects') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Projects
                </a>
                <a href="{{ route('admin.categories', ['type' => 'case-study']) }}"
                    class="mt-2 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ $categoryNavActive('case-study') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-tags w-5 text-center {{ $categoryNavActive('case-study') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Case Study Category
                </a>
                <a href="{{ route('admin.case-studies') }}"
                    class="mt-0.5 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.case-studies') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-diagram-project w-5 text-center {{ request()->routeIs('admin.case-studies') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Case Studies
                </a>
                <a href="{{ route('admin.locations') }}"
                    class="mt-2 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.locations') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-location-dot w-5 text-center {{ request()->routeIs('admin.locations') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Our Locations
                </a>
                <a href="{{ route('admin.services') }}"
                    class="mt-2 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.services') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-briefcase w-5 text-center {{ request()->routeIs('admin.services') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Services
                </a>
                <a href="{{ route('admin.faqs') }}"
                    class="mt-0.5 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.faqs') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-circle-question w-5 text-center {{ request()->routeIs('admin.faqs') ? 'text-white' : 'text-brand-blue' }}"></i>
                    FAQs
                </a>
                <a href="{{ route('admin.team') }}"
                    class="mt-2 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.team') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-users w-5 text-center {{ request()->routeIs('admin.team') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Team Members
                </a>
                <a href="{{ route('admin.gallery') }}"
                    class="mt-0.5 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.gallery') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-images w-5 text-center {{ request()->routeIs('admin.gallery') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Gallery
                </a>
                <a href="{{ route('admin.blogs') }}"
                    class="mt-2 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.blogs') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-newspaper w-5 text-center {{ request()->routeIs('admin.blogs') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Blogs
                </a>

                <p class="mt-4 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Site</p>
                <a href="{{ route('admin.footer') }}"
                    class="mt-1 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.footer') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-shoe-prints w-5 text-center {{ request()->routeIs('admin.footer') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Footer
                </a>

                <p class="mt-4 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Inbox</p>
                <a href="{{ route('admin.queries') }}"
                    class="mt-1 ml-3 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.queries') ? 'bg-brand-blue text-white' : 'text-slate-200 hover:bg-white/10' }}"
                    data-smooth>
                    <i
                        class="fa-solid fa-envelope w-5 text-center {{ request()->routeIs('admin.queries') ? 'text-white' : 'text-brand-blue' }}"></i>
                    Contact Queries
                </a>
                <a href="{{ route('admin.login') }}" onclick="event.preventDefault(); window.AdminLogout();"
                    class="mt-4 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-200 hover:bg-white/10">
                    <i class="fa-solid fa-arrow-right-from-bracket w-5 text-center text-brand-secondary"></i>
                    Logout
                </a>
            </nav>
        </aside>

        {{-- Sidebar overlay (mobile) --}}
        <div id="sidebarOverlay" class="fixed inset-0 z-30 hidden bg-black/50 lg:hidden"></div>

        <div class="lg:pl-64">
            <header
                class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <button id="sidebarToggle" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div>
                        <h1 class="text-base font-bold text-slate-900 sm:text-lg">@yield('pageTitle', 'Dashboard')</h1>
                        <p class="hidden text-xs text-slate-500 sm:block">@yield('pageSubtitle', 'Manage your site content')</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div id="adminUserMenuWrap" class="relative">
                        <button id="adminUserMenuBtn" type="button" aria-haspopup="true" aria-expanded="false"
                            class="flex items-center gap-2 rounded-lg p-1 text-left hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-blue/30">
                            <span id="adminName"
                                class="hidden text-sm font-medium text-slate-600 sm:inline">Admin</span>
                            <span
                                class="flex size-9 items-center justify-center rounded-full bg-brand-blue text-sm font-bold text-white">
                                A
                            </span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-slate-400"></i>
                        </button>
                        <div id="adminUserMenu"
                            class="absolute right-0 mt-2 hidden w-44 overflow-hidden rounded-lg border border-slate-200 bg-white py-1 shadow-lg">
                            <a href="{{ route('admin.admin-users') }}"
                                class="flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                                <i class="fa-solid fa-user-pen"></i>
                                My Profile
                            </a>
                            <a href="{{ route('admin.login') }}"
                                onclick="event.preventDefault(); window.AdminLogout();"
                                class="flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-red-600 hover:bg-red-50">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                                Logout
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <main class="p-4 sm:p-6">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Toast container --}}
    <div id="toastContainer" class="fixed bottom-5 right-5 z-50 flex flex-col gap-3"></div>

    <script>
        const adminToken = () => localStorage.getItem('bct_admin_token');
    </script>
</body>

</html>
