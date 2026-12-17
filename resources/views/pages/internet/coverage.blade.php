@extends('layouts.app')

@section('title', 'Coverage Area - Bismillah Computer & Technology')
@section('description', 'Check the availability of BCT internet coverage areas. Our network covers Dhaka and surrounding regions.')

@section('content')

    {{-- One Alpine scope for the search box AND the locations below, so
         typing filters the list instantly (no reload) and clearing the box
         brings every location back. --}}
    <div x-data="{
            q: '',
            areas: {{ Js::from($areas->map(fn ($area) => ['region' => $area->region, 'name' => $area->name])->values()) }},
            areaMatches(region, name) {
                const s = this.q.trim().toLowerCase();
                return s === '' || name.toLowerCase().includes(s) || region.toLowerCase().includes(s);
            },
            regionHasMatch(region) {
                const s = this.q.trim().toLowerCase();
                if (s === '') return true;
                if (region.toLowerCase().includes(s)) return true;
                return this.areas.some((a) => a.region === region && this.areaMatches(a.region, a.name));
            },
            get matchList() {
                return this.areas.filter((a) => this.areaMatches(a.region, a.name));
            },
        }">

        {{-- ==================== COVERAGE HERO ==================== --}}
        <section class="relative overflow-hidden bg-brand-dark-bg bg-cover bg-center"
            style="background-image: url('/images/internet/coverage/coverage-bg.svg');">
            <div
                class="pointer-events-none absolute inset-0 bg-linear-to-r from-brand-dark-bg/80 via-brand-dark-bg/50 to-transparent">
            </div>

            <div class="relative mx-auto max-w-365 px-4 py-20 sm:px-6 lg:px-8 lg:py-24">
                <div class="reveal reveal-fade-up mx-auto max-w-3xl text-center">
                    <span
                        class="inline-flex items-center gap-2 rounded-full border-2 border-brand-secondary bg-brand-secondary px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-white">
                        <i class="fa-solid fa-location-dot text-[11px]"></i> Coverage Area
                    </span>
                    <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-white md:text-5xl">Coverage area</h1>
                    <p class="mx-auto mt-4 max-w-2xl text-lg text-white/70">
                        BCT Internet's coverage area is wide. We are spread across Dhaka city and nearby regions. Check
                        the availability of all coverage areas below.
                    </p>

                    {{-- Area search --}}
                    <div class="mx-auto mt-8 max-w-xl">
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </span>
                            <input type="text" x-model="q" placeholder="Search your area... (e.g. Uttara)"
                                class="w-full rounded-none border-2 border-white/20 bg-white px-4 py-3.5 pl-11 pr-11 text-base text-slate-900 placeholder:text-slate-400 focus:border-brand-blue focus:outline-none" />
                            <button type="button" x-show="q !== ''" x-cloak @click="q = ''" aria-label="Clear search"
                                class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 hover:text-brand-secondary">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>

                        @if ($areas->isEmpty())
                            <p class="mt-6 text-sm text-white/70">Coverage areas are being updated. Please contact us to
                                check availability for your location.</p>
                        @else
                            {{-- Live availability result (updates while typing) --}}
                            <div class="mt-4 text-left" x-show="q.trim() !== ''" x-cloak>
                                <p class="mb-2 px-1 text-xs font-semibold uppercase tracking-wider text-white/50">
                                    <span x-text="matchList.length"></span>
                                    <span x-text="matchList.length === 1 ? 'area found' : 'areas found'"></span>
                                </p>

                                <div class="max-h-64 overflow-y-auto">
                                    <template x-for="match in matchList" :key="match.region + '-' + match.name">
                                        <div
                                            class="flex items-center gap-3 border-2 border-b-0 border-white/10 bg-white/5 px-4 py-3 text-left text-white first:border-t-2">
                                            <i class="fa-solid fa-circle-check text-emerald-400"></i>
                                            <span class="text-xs font-semibold uppercase tracking-wider text-white/50"
                                                x-text="match.region"></span>
                                            <span class="text-sm font-semibold" x-text="match.name"></span>
                                            <span
                                                class="ml-auto rounded-full bg-emerald-500/20 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-emerald-300">Available</span>
                                        </div>
                                    </template>

                                    <div class="flex items-center gap-3 border-2 border-white/10 bg-white/5 px-4 py-3 text-white"
                                        x-show="matchList.length === 0">
                                        <i class="fa-solid fa-circle-exclamation text-amber-400"></i>
                                        <span class="text-sm">No matching area found. Try another name or check the
                                            region list below.</span>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- ==================== COVERAGE BY REGION ==================== --}}
        <section class="bg-slate-50 py-16 lg:py-24">
            <div class="mx-auto max-w-365 px-4 sm:px-6 lg:px-8">
                @if ($regions->isEmpty())
                    <div
                        class="flex flex-col items-center gap-3 rounded-lg border-2 border-dashed border-blue-200 bg-blue-50/40 px-8 py-16 text-center">
                        <i class="fa-solid fa-map-location-dot text-4xl text-blue-300"></i>
                        <p class="text-sm font-medium text-blue-300">Coverage areas are being updated. Please check back soon.
                        </p>
                        <a href="{{ route('contact') }}"
                            class="text-sm font-medium text-blue-600 transition-colors hover:text-blue-800">Contact us to
                            check your area</a>
                    </div>
                @else
                    <div class="space-y-14">
                        @foreach ($regions as $region => $regionAreas)
                            <div class="reveal reveal-fade-up"
                                x-show="regionHasMatch(@js($region))">
                                <div class="mb-6 flex flex-wrap items-center gap-3 border-l-4 border-brand-blue pl-4">
                                    <h2 class="text-2xl font-extrabold tracking-tight text-blue-900 md:text-3xl">
                                        {{ $region }}</h2>
                                    <span
                                        class="rounded-full bg-brand-blue/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-brand-blue">{{ $regionAreas->count() }}
                                        {{ Str::plural('area', $regionAreas->count()) }}</span>
                                    <span class="text-sm text-slate-500">Available coverage in the {{ $region }} Region</span>
                                </div>

                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                                    @foreach ($regionAreas as $area)
                                        <div x-show="areaMatches(@js($area->region), @js($area->name))"
                                            class="group flex items-center gap-4 rounded-lg border-2 border-blue-100 bg-white px-5 py-4 shadow-[0_8px_24px_-12px_rgba(21,124,193,0.25)] transition-all duration-300 hover:-translate-y-0.5 hover:border-brand-blue hover:shadow-[0_16px_36px_-14px_rgba(21,124,193,0.4)]">
                                            <span
                                                class="flex size-11 shrink-0 items-center justify-center rounded-lg bg-linear-to-br from-brand-blue to-brand-active text-white shadow-md shadow-brand-blue/25">
                                                <i class="fa-solid fa-location-dot"></i>
                                            </span>
                                            <div class="min-w-0">
                                                <h3 class="truncate text-base font-bold text-slate-900">{{ $area->name }}
                                                </h3>
                                                <p class="text-xs font-semibold text-emerald-600">
                                                    <i class="fa-solid fa-circle-check mr-1 text-[10px]"></i>Available
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- No results for the typed search --}}
                    <div class="flex flex-col items-center gap-2 py-10 text-center"
                        x-show="q.trim() !== '' && matchList.length === 0" x-cloak>
                        <i class="fa-solid fa-magnifying-glass text-3xl text-blue-200"></i>
                        <p class="text-sm font-medium text-slate-500">No coverage area matches
                            "<span x-text="q.trim()"></span>".</p>
                    </div>

                    {{-- CTA --}}
                    <div class="reveal reveal-fade-up mt-16 rounded-lg bg-brand-dark-bg px-8 py-12 text-center">
                        <h2 class="text-2xl font-extrabold text-white md:text-3xl">Can't find your area?</h2>
                        <p class="mx-auto mt-3 max-w-xl text-white/60">Tell us your address and we will check if our network
                            reaches you, or plan an installation for your location.</p>
                        <a href="{{ route('contact') }}"
                            class="mt-6 inline-flex items-center gap-2 rounded-full bg-brand-secondary px-8 py-3.5 font-semibold text-white transition-all duration-300 hover:bg-brand-secondary-hover">
                            Contact Us
                            <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                    </div>
                @endif
            </div>
        </section>
    </div>

@endsection
