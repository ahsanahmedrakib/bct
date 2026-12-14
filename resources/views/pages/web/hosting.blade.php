@extends('layouts.app')

@section('content')

    {{-- Do not remove this just comment --}}
    {{-- ==================== HERO ==================== --}}
    {{-- <section class="relative bg-linear-to-t from-hero-gradient to-white pt-24 pb-32 lg:pt-32">
        <div
            class="reveal reveal-fade-up max-w-365 mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-3 gap-24 items-center relative z-10"> --}}
    {{-- Hero Content --}}
    {{-- <div class="space-y-8 order-2 lg:order-1 lg:col-span-2">
                <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight text-slate-900 leading-[1.1]">
                    Reliable
                    <span class="text-blue-600 block mt-2">Domain &amp; Hosting</span>
                </h1>
                <p class="text-lg text-justify md:text-xl text-slate-700 font-medium leading-relaxed">Fast, secure, and
                    dependable hosting solutions to keep your website online 24/7.</p>
                <p class="text-lg text-justify md:text-xl text-slate-700 font-medium leading-relaxed mt-2">From domain
                    registration to managed hosting, we provide everything you need for a powerful online presence.</p> --}}

    {{-- Support Link --}}
    {{-- <div class="pt-6 border-t border-slate-200/60 flex flex-col items-start gap-3">
                    <p class="text-sky-700 font-semibold text-sm">Need help?</p>
                    <a href="{{ route('contact') }}"
                        class="px-6 py-2.5 bg-white border border-brand-active text-sky-700 text-xs font-bold tracking-wider uppercase rounded-lg shadow-sm cursor-pointer transition-colors hover:bg-navy-active hover:text-white">Contact
                        Us</a>
                </div>
            </div> --}}

    {{-- Hero Image --}}
    {{-- <div class="flex justify-center lg:justify-end order-1 lg:order-2 lg:col-span-1">
                <img alt="BG Image" src="/images/web/development/hero.png" class="rounded-lg w-full max-w-md lg:max-w-lg" />
            </div>
        </div> --}}

    {{-- Curved bottom shape --}}
    {{-- <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none">
            <svg class="relative block w-full h-16" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path
                    d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V0C73.23,28.79,158.46,59.39,235.9,67.65,264.44,70.67,293.12,61.7,321.39,56.44Z"
                    fill="#ffffff"></path>
            </svg>
        </div>
    </section> --}}


    <x-domain-search tall />

    {{-- ==================== DOMAIN PLANS ==================== --}}
    <section class="relative overflow-hidden bg-slate-50 py-16 lg:py-24">
        <div class="pointer-events-none absolute -top-20 right-0 size-72 rounded-full bg-blue-100/60 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-0 size-72 rounded-full bg-blue-200/30 blur-3xl"></div>

        <div class="reveal reveal-fade-up relative mx-auto max-w-365 px-6 lg:px-8" x-data="{ active: 'all' }">
            <div class="mb-12 text-center">
                <span
                    class="inline-flex items-center gap-2 rounded-full bg-blue-100 px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-blue-700">
                    <i class="fa-solid fa-globe text-[11px]"></i> Domains
                </span>
                <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-blue-900 sm:text-4xl">Reliable Domain Plans</h2>
                <p class="mx-auto mt-3 max-w-xl text-slate-600">Register your perfect domain from our range of extensions,
                    backed by reliable infrastructure and local support.</p>
            </div>

            @if ($domainCategories->count())
                <div class="mb-12 flex flex-wrap items-center justify-center gap-3">
                    <button type="button" @click="active = 'all'"
                        :class="active === 'all' ? 'bg-brand-blue text-white shadow-md' :
                            'bg-brand-light-bg text-heading hover:bg-brand-blue hover:text-white'"
                        class="rounded-full px-6 py-2.5 text-sm font-semibold transition-all duration-300">All</button>
                    @foreach ($domainCategories as $category)
                        <button type="button" @click="active = '{{ $category->id }}'"
                            :class="active === '{{ $category->id }}' ? 'bg-brand-blue text-white shadow-md' :
                                'bg-brand-light-bg text-heading hover:bg-brand-blue hover:text-white'"
                            class="rounded-full px-6 py-2.5 text-sm font-semibold transition-all duration-300">{{ $category->name }}</button>
                    @endforeach
                </div>
            @endif

            @if ($domainPlans->count())
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($domainPlans as $plan)
                        <div x-show="active === 'all' || active === '{{ $plan->category_id }}'"
                            x-transition:enter="transition ease-out duration-500"
                            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-300"
                            x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                            class="group relative flex h-full flex-col overflow-hidden rounded-3xl bg-white p-7 shadow-[0_12px_40px_-14px_rgba(21,124,193,0.25)] transition-all duration-300 hover:-translate-y-1.5 hover:shadow-[0_26px_50px_-18px_rgba(21,124,193,0.45)] {{ $plan->featured ? 'ring-2 ring-inset ring-brand-blue' : 'ring-1 ring-inset ring-blue-100 hover:ring-blue-300' }}">
                            {{-- Accent bar --}}
                            <div class="absolute inset-x-0 top-0 z-10 h-1.5 bg-linear-to-r from-brand-blue via-brand-hover to-brand-active"></div>
                            {{-- Soft hover glow --}}
                            <div
                                class="pointer-events-none absolute -right-10 -top-10 size-32 rounded-full bg-brand-blue/0 blur-2xl transition-all duration-300 group-hover:bg-brand-blue/20">
                            </div>


                            @if ($plan->featured)
                                <span
                                    class="absolute top-5 right-5 inline-flex items-center gap-1 rounded-full bg-amber-500 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white shadow-lg shadow-amber-500/30">
                                    <i class="fa-solid fa-star text-[8px]"></i> Popular
                                </span>
                            @endif

                            <div class="relative mb-3 flex items-center gap-3">
                                <span
                                    class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-linear-to-br from-brand-blue to-brand-active text-white shadow-lg shadow-brand-blue/25">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10" />
                                        <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20" />
                                        <path d="M2 12h20" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <h3 class="truncate text-xl font-bold text-slate-900">{{ $plan->name }}</h3>
                                    @if ($plan->category)
                                        <span
                                            class="text-[11px] font-semibold uppercase tracking-wider text-brand-blue">{{ $plan->category->name }}</span>
                                    @endif
                                </div>
                            </div>

                            @if ($plan->tagline)
                                <p class="relative text-sm text-slate-500">{{ $plan->tagline }}</p>
                            @endif

                            <div class="relative mt-4 mb-5 flex items-end gap-1">
                                @if ($plan->price_prefix)
                                    <span
                                        class="pb-1.5 text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $plan->price_prefix }}</span>
                                @endif
                                <span
                                    class="text-4xl font-extrabold tracking-tight text-transparent bg-clip-text bg-linear-to-r from-brand-blue to-brand-active">{{ $plan->price }}</span>
                                @if ($plan->period)
                                    <span class="pb-1.5 text-sm font-medium text-slate-500">{{ $plan->period }}</span>
                                @endif
                            </div>

                            <div class="relative mb-5 h-px bg-linear-to-r from-blue-200 via-blue-100 to-transparent"></div>

                            @if (!empty($plan->features))
                                <ul class="relative mb-7 flex-1 space-y-3">
                                    @foreach ($plan->features as $feature)
                                        <li class="flex items-start">
                                            <span
                                                class="mr-2.5 mt-0.5 flex size-5 shrink-0 items-center justify-center rounded-full bg-blue-100 text-brand-blue">
                                                <svg class="size-3" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M4.5 12.75l6 6 9-13.5" />
                                                </svg>
                                            </span>
                                            <span class="text-sm text-slate-600">{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            <a href="{{ $plan->link ?: route('contact') }}" target="_blank" rel="noopener noreferrer"
                                class="relative mt-auto flex items-center justify-center gap-2 rounded-full bg-linear-to-r from-brand-blue to-brand-hover px-8 py-3 text-center text-sm font-semibold text-white shadow-lg shadow-brand-blue/25 transition-all duration-300 hover:from-brand-hover hover:to-brand-active hover:-translate-y-0.5 hover:shadow-xl">
                                Get Started
                                <i
                                    class="fa-solid fa-arrow-right text-[10px] transition-transform duration-300 group-hover:translate-x-1"></i>
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <div
                    class="flex flex-col items-center gap-3 rounded-3xl border-2 border-dashed border-blue-200 bg-blue-50/40 px-8 py-16 text-center">
                    <i class="fa-solid fa-globe text-4xl text-blue-300"></i>
                    <p class="text-sm font-medium text-blue-300">Domain plans are being updated. Please check back soon.</p>
                    <a href="{{ route('contact') }}"
                        class="text-sm font-medium text-blue-600 transition-colors hover:text-blue-800">Contact us for a
                        custom quote</a>
                </div>
            @endif
        </div>
    </section>

    {{-- ==================== WHY CHOOSE OUR HOSTING ==================== --}}
    <section class="py-20 px-4 sm:px-6 lg:px-8 max-w-365 mx-auto">
        <div class="reveal reveal-fade-up">
            <h2 class="text-3xl text-center font-bold text-blue-900 mb-12">Why Choose Our Hosting</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">

                {{-- Domain Registration --}}
                <div
                    class="border-2 rounded-2xl p-6 relative shadow-[0_8px_30px_rgb(0,0,0,0.04)] bg-white transition-all h-full border-blue-100 hover:border-blue-300">
                    <div class="absolute top-0 left-8 w-16 h-1 bg-blue-600 rounded-b-md"></div>
                    <div class="flex justify-center pb-6 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-globe">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20" />
                            <path d="M2 12h20" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-blue-900 text-center mb-3">Domain Registration</h3>
                    <p class="text-slate-600 text-sm text-justify">Register your perfect domain name with easy management
                        and renewal options.</p>
                </div>

                {{-- Fast Servers --}}
                <div
                    class="border-2 rounded-2xl p-6 relative shadow-[0_8px_30px_rgb(0,0,0,0.04)] bg-white transition-all h-full border-blue-100 hover:border-blue-300">
                    <div class="absolute top-0 left-8 w-16 h-1 bg-blue-600 rounded-b-md"></div>
                    <div class="flex justify-center pb-6 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-server">
                            <rect width="20" height="8" x="2" y="2" rx="2" ry="2" />
                            <rect width="20" height="8" x="2" y="14" rx="2" ry="2" />
                            <line x1="6" x2="6.01" y1="6" y2="6" />
                            <line x1="6" x2="6.01" y1="18" y2="18" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-blue-900 text-center mb-3">Fast Servers</h3>
                    <p class="text-slate-600 text-sm text-justify">High-performance servers with SSD storage for
                        lightning-fast load times.</p>
                </div>

                {{-- SSL Certificates --}}
                <div
                    class="border-2 rounded-2xl p-6 relative shadow-[0_8px_30px_rgb(0,0,0,0.04)] bg-white transition-all h-full border-blue-100 hover:border-blue-300">
                    <div class="absolute top-0 left-8 w-16 h-1 bg-blue-600 rounded-b-md"></div>
                    <div class="flex justify-center pb-6 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-shield">
                            <path
                                d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-blue-900 text-center mb-3">SSL Certificates</h3>
                    <p class="text-slate-600 text-sm text-justify">Free SSL certificates to secure your website and build
                        trust with your visitors.</p>
                </div>

                {{-- Backup & Recovery --}}
                <div
                    class="border-2 rounded-2xl p-6 relative shadow-[0_8px_30px_rgb(0,0,0,0.04)] bg-white transition-all h-full border-blue-100 hover:border-blue-300">
                    <div class="absolute top-0 left-8 w-16 h-1 bg-blue-600 rounded-b-md"></div>
                    <div class="flex justify-center pb-6 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-hard-drive">
                            <line x1="22" x2="2" y1="12" y2="12" />
                            <path
                                d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z" />
                            <line x1="6" x2="6.01" y1="16" y2="16" />
                            <line x1="10" x2="10.01" y1="16" y2="16" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-blue-900 text-center mb-3">Backup & Recovery</h3>
                    <p class="text-slate-600 text-sm text-justify">Automated daily backups with easy restoration to keep
                        your data safe.</p>
                </div>

                {{-- Easy Management --}}
                <div
                    class="border-2 rounded-2xl p-6 relative shadow-[0_8px_30px_rgb(0,0,0,0.04)] bg-white transition-all h-full border-blue-100 hover:border-blue-300">
                    <div class="absolute top-0 left-8 w-16 h-1 bg-blue-600 rounded-b-md"></div>
                    <div class="flex justify-center pb-6 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-refresh-ccw">
                            <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                            <path d="M3 3v5h5" />
                            <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16" />
                            <path d="M16 16h5v5" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-blue-900 text-center mb-3">Easy Management</h3>
                    <p class="text-slate-600 text-sm text-justify">User-friendly control panel to manage your hosting,
                        emails, and domains.</p>
                </div>

                {{-- 24/7 Support --}}
                <div
                    class="border-2 rounded-2xl p-6 relative shadow-[0_8px_30px_rgb(0,0,0,0.04)] bg-white transition-all h-full border-blue-100 hover:border-blue-300">
                    <div class="absolute top-0 left-8 w-16 h-1 bg-blue-600 rounded-b-md"></div>
                    <div class="flex justify-center pb-6 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-headphones">
                            <path
                                d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-blue-900 text-center mb-3">24/7 Support</h3>
                    <p class="text-slate-600 text-sm text-justify">Round-the-clock technical support to help you with any
                        hosting issues.</p>
                </div>

            </div>
        </div>
    </section>

    {{-- ==================== HOSTING PLANS ==================== --}}
    <section class="relative overflow-hidden py-16 lg:py-24 bg-white">
        <div class="pointer-events-none absolute -top-20 left-1/2 size-72 -translate-x-1/2 rounded-full bg-blue-100/60 blur-3xl">
        </div>

        <div class="reveal reveal-fade-up relative max-w-365 mx-auto px-6 lg:px-8" x-data="{ active: 'all' }">
            <div class="mb-12 text-center">
                <span
                    class="inline-flex items-center gap-2 rounded-full bg-blue-100 px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-blue-700">
                    <i class="fa-solid fa-server text-[11px]"></i> Hosting
                </span>
                <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-blue-900 sm:text-4xl">Reliable Hosting Plans</h2>
                <p class="mx-auto mt-3 max-w-xl text-slate-600">Fast, secure and dependable hosting built on reliable
                    infrastructure to keep your website online 24/7.</p>
            </div>

            @if ($hostingCategories->count())
                <div class="mb-12 flex flex-wrap items-center justify-center gap-3">
                    <button type="button" @click="active = 'all'"
                        :class="active === 'all' ? 'bg-brand-blue text-white shadow-md' :
                            'bg-brand-light-bg text-heading hover:bg-brand-blue hover:text-white'"
                        class="rounded-full px-6 py-2.5 text-sm font-semibold transition-all duration-300">All</button>
                    @foreach ($hostingCategories as $category)
                        <button type="button" @click="active = '{{ $category->id }}'"
                            :class="active === '{{ $category->id }}' ? 'bg-brand-blue text-white shadow-md' :
                                'bg-brand-light-bg text-heading hover:bg-brand-blue hover:text-white'"
                            class="rounded-full px-6 py-2.5 text-sm font-semibold transition-all duration-300">{{ $category->name }}</button>
                    @endforeach
                </div>
            @endif

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($hostingPlans as $plan)
                    <div x-show="active === 'all' || active === '{{ $plan->category_id }}'"
                        x-transition:enter="transition ease-out duration-500"
                        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-300"
                        x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                        class="group relative flex h-full flex-col overflow-hidden rounded-3xl bg-white p-7 shadow-[0_12px_40px_-14px_rgba(21,124,193,0.25)] transition-all duration-300 hover:-translate-y-1.5 hover:shadow-[0_26px_50px_-18px_rgba(21,124,193,0.45)] {{ $plan->featured ? 'ring-2 ring-inset ring-brand-blue' : 'ring-1 ring-inset ring-blue-100 hover:ring-blue-300' }}">
                        {{-- Accent bar --}}
                        <div class="absolute inset-x-0 top-0 z-10 h-1.5 bg-linear-to-r from-brand-blue via-brand-hover to-brand-active"></div>
                        {{-- Soft hover glow --}}
                        <div
                            class="pointer-events-none absolute -right-10 -top-10 size-32 rounded-full bg-brand-blue/0 blur-2xl transition-all duration-300 group-hover:bg-brand-blue/20">
                        </div>

                        @if ($plan->featured)
                            <span
                                class="absolute top-5 right-5 inline-flex items-center gap-1 rounded-full bg-amber-500 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white shadow-lg shadow-amber-500/30">
                                <i class="fa-solid fa-star text-[8px]"></i> Popular
                            </span>
                        @endif

                        <div class="relative mb-3 flex items-center gap-3">
                            <span
                                class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-linear-to-br from-brand-blue to-brand-active text-white shadow-lg shadow-brand-blue/25">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect width="20" height="8" x="2" y="2" rx="2" ry="2" />
                                    <rect width="20" height="8" x="2" y="14" rx="2" ry="2" />
                                    <line x1="6" x2="6.01" y1="6" y2="6" />
                                    <line x1="6" x2="6.01" y1="18" y2="18" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <h3 class="truncate text-xl font-bold text-slate-900">{{ $plan->name }}</h3>
                                @if ($plan->category)
                                    <span
                                        class="text-[11px] font-semibold uppercase tracking-wider text-brand-blue">{{ $plan->category->name }}</span>
                                @endif
                            </div>
                        </div>

                        @if ($plan->tagline)
                            <p class="relative text-sm text-slate-500">{{ $plan->tagline }}</p>
                        @endif

                        <div class="relative mt-4 mb-5 flex items-end gap-1">
                            @if ($plan->price_prefix)
                                <span
                                    class="pb-1.5 text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $plan->price_prefix }}</span>
                            @endif
                            <span
                                class="text-4xl font-extrabold tracking-tight text-transparent bg-clip-text bg-linear-to-r from-brand-blue to-brand-active">{{ $plan->price }}</span>
                            @if ($plan->period)
                                <span class="pb-1.5 text-sm font-medium text-slate-500">{{ $plan->period }}</span>
                            @endif
                        </div>

                        <div class="relative mb-5 h-px bg-linear-to-r from-blue-200 via-blue-100 to-transparent"></div>

                        @if (!empty($plan->features))
                            <ul class="relative mb-7 flex-1 space-y-3">
                                @foreach ($plan->features as $feature)
                                    <li class="flex items-start">
                                        <span
                                            class="mr-2.5 mt-0.5 flex size-5 shrink-0 items-center justify-center rounded-full bg-blue-100 text-brand-blue">
                                            <svg class="size-3" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M4.5 12.75l6 6 9-13.5" />
                                            </svg>
                                        </span>
                                        <span class="text-sm text-slate-600">{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <a href="{{ $plan->link ?: route('contact') }}"
                            class="relative mt-auto flex items-center justify-center gap-2 rounded-full bg-linear-to-r from-brand-blue to-brand-hover px-8 py-3 text-center text-sm font-semibold text-white shadow-lg shadow-brand-blue/25 transition-all duration-300 hover:from-brand-hover hover:to-brand-active hover:-translate-y-0.5 hover:shadow-xl">
                            Learn More
                            <i
                                class="fa-solid fa-arrow-right text-[10px] transition-transform duration-300 group-hover:translate-x-1"></i>
                        </a>
                    </div>
                @empty
                    <div class="col-span-full text-center">
                        <div
                            class="rounded-3xl border-2 border-dashed border-blue-200 bg-blue-50/40 px-8 py-16 flex flex-col items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="size-10 text-blue-300">
                                <rect width="20" height="8" x="2" y="2" rx="2" ry="2"></rect>
                                <rect width="20" height="8" x="2" y="14" rx="2" ry="2"></rect>
                                <line x1="6" x2="6.01" y1="6" y2="6"></line>
                                <line x1="6" x2="6.01" y1="18" y2="18"></line>
                            </svg>
                            <p class="text-blue-300 font-medium text-sm">Hosting plans are being updated. Please check back
                                soon.</p>
                            <a href="{{ route('contact') }}"
                                class="text-blue-600 font-medium text-sm hover:text-blue-800 transition-colors">Contact
                                us for a custom quote</a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ==================== DOMAIN & HOSTING MADE SIMPLE ==================== --}}
    <section class="py-16 lg:py-24 bg-white">
        <div class="reveal reveal-fade-up max-w-365 mx-auto px-6 lg:px-8 grid lg:grid-cols-2 gap-16 items-center">
            <div class="order-2 lg:order-1">
                <div
                    class="bg-white p-10 rounded-xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border-2 transition-all relative h-full border-blue-100 hover:border-blue-300 hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)]">
                    <div class="absolute top-0 left-8 w-16 h-1 bg-blue-600 rounded-b-md"></div>
                    <h2 class="text-3xl font-bold text-blue-900 mb-6 mt-2">Domain & Hosting Made Simple</h2>
                    <p class="text-slate-600 mb-6 leading-relaxed">We provide reliable domain registration and web hosting
                        services tailored for businesses of all sizes. Our infrastructure ensures maximum uptime and fast
                        performance for your website.</p>
                    <p class="text-slate-600 mb-6 leading-relaxed">With our local support team and easy-to-use control
                        panel,
                        managing your hosting has never been easier. Focus on your business while we take care of the
                        technical
                        details.</p>
                    <a href="{{ route('contact') }}"
                        class="text-blue-600 font-medium flex items-center hover:text-blue-800">
                        <svg class="size-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                        </svg>
                        Get Started Today
                    </a>
                </div>
            </div>
            <div class="flex justify-center order-1 lg:order-2">
                <img src="/images/web/hosting/server.webp" alt="Working seamlessly online"
                    class="object-cover w-full max-w-md" />
            </div>
        </div>
    </section>

@endsection
