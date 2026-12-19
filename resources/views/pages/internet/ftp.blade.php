@extends('layouts.app')

@section('title', 'FTP & Media Server - Bismillah Computer & Technology')
@section('description', 'Browse the BCT FTP and TV media servers. Access movie, series and live TV libraries available to BCT internet subscribers.')

@section('content')

    {{-- Hero --}}
    <section class="relative bg-linear-to-t from-hero-gradient to-white pt-24 pb-32 lg:pt-32">
        <div
            class="reveal reveal-fade-up max-w-365 mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-24 items-center relative z-10">
            <div class="space-y-8 order-2 lg:order-1">
                <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight text-slate-900 leading-[1.1]">
                    FTP &amp; Media
                    <span class="text-blue-600 block mt-2">Server</span>
                </h1>
                <p class="text-lg text-justify md:text-xl text-slate-700 font-medium leading-relaxed">Movies, series and
                    live TV in one place. Browse every BCT FTP and TV server - free for our internet subscribers, with no
                    buffering and no extra cost.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-2 md:w-3/4 w-full">
                    <a href="#servers"
                        class="group flex cursor-pointer items-center justify-between px-6 py-4 bg-navy text-white text-sm font-semibold rounded-xl shadow-md hover:bg-navy-active hover:-translate-y-0.5 hover:shadow-lg transition-all">
                        FTP & TV Servers
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="size-4 ml-2 transition-transform group-hover:translate-x-1">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                        </svg>
                    </a>
                    <a href="{{ route('internet') }}"
                        class="group flex cursor-pointer items-center justify-between px-6 py-4 bg-navy text-white text-sm font-semibold rounded-xl shadow-md hover:bg-navy-active hover:-translate-y-0.5 hover:shadow-lg transition-all">
                        Internet Plans
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="size-4 ml-2 transition-transform group-hover:translate-x-1">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                        </svg>
                    </a>
                </div>
                <div class="pt-6 border-t border-slate-200/60 flex flex-col items-start gap-3">
                    <p class="text-sky-700 font-semibold text-sm">Need help getting connected?</p>
                    <a href="{{ route('contact') }}"
                        class="px-6 py-2.5 bg-white border border-brand-active text-sky-700 text-xs font-bold tracking-wider uppercase rounded-lg shadow-sm hover:bg-navy-active hover:text-white transition-colors">Contact
                        Us</a>
                </div>
            </div>
            <div class="flex justify-center lg:justify-end order-1 lg:order-2">
                <img src="/images/internet/ftp.png" alt="FTP and media servers hosted in the BCT cloud" height="400"
                    width="600" class="rounded-lg w-full max-w-md lg:max-w-none" loading="eager">
            </div>
        </div>
        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none">
            <svg class="relative block w-full h-16" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path
                    d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V0C73.23,28.79,158.46,59.39,235.9,67.65,264.44,70.67,293.12,61.7,321.39,56.44Z"
                    fill="#ffffff"></path>
            </svg>
        </div>
    </section>

    @php
        $typeLabels = ['ftp' => 'FTP Server', 'tv' => 'TV Server'];
        $typeIcons = ['ftp' => 'fa-server', 'tv' => 'fa-tv'];
        $typeLabel = fn ($type) => $typeLabels[$type] ?? Str::headline($type);
        $typeIcon = fn ($type) => $typeIcons[$type] ?? 'fa-network-wired';
    @endphp

    <section id="servers" class="bg-slate-50 py-16 lg:py-24 scroll-mt-24">
        <div class="mx-auto max-w-365 px-4 sm:px-6 lg:px-8">
            @if ($servers->isEmpty())
                <div
                    class="flex flex-col items-center gap-3 rounded-lg border-2 border-dashed border-blue-200 bg-blue-50/40 px-8 py-16 text-center">
                    <i class="fa-solid fa-server text-4xl text-blue-300"></i>
                    <p class="text-sm font-medium text-blue-300">Media servers are being updated. Please check back soon.</p>
                    <a href="{{ route('contact') }}"
                        class="text-sm font-medium text-blue-600 transition-colors hover:text-blue-800">Contact us for
                        help</a>
                </div>
            @else
                <div class="space-y-14">
                    @foreach ($groups as $type => $items)
                        <div>
                            <div class="mb-6 flex flex-wrap items-center gap-3 border-l-4 border-brand-blue pl-4">
                                <h2 class="text-2xl font-extrabold tracking-tight text-blue-900 md:text-3xl">
                                    {{ $typeLabel($type) }}s</h2>
                                <span
                                    class="rounded-full bg-brand-blue/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-brand-blue">{{ $items->count() }}</span>
                            </div>

                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                                @foreach ($items as $server)
                                    <a href="{{ $server->url }}" target="_blank" rel="noopener noreferrer"
                                        class="group relative flex flex-col overflow-hidden rounded-xl border-2 border-brand-blue bg-white p-5 shadow-[0_8px_24px_-12px_rgba(21,124,193,0.25)] transition-all duration-300 hover:-translate-y-1 hover:border-brand-secondary hover:shadow-[0_18px_38px_-14px_rgba(218,56,37,0.35)]">
                                        <div class="flex items-start justify-between gap-3">
                                            <span
                                                class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-linear-to-br from-brand-blue to-brand-active text-white shadow-md shadow-brand-blue/25 transition-all duration-300 group-hover:from-brand-secondary group-hover:to-brand-secondary-hover group-hover:shadow-brand-secondary/30">
                                                <i class="fa-solid {{ $typeIcon($server->type) }}"></i>
                                            </span>
                                            <span
                                                class="rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-brand-blue transition-colors group-hover:bg-brand-secondary/10 group-hover:text-brand-secondary">{{ $typeLabel($server->type) }}</span>
                                        </div>
                                        <h3 class="mt-4 text-lg font-bold text-heading">{{ $server->name }}</h3>
                                        <p class="mt-1 truncate text-xs font-medium text-body-muted"
                                            title="{{ $server->url }}">{{ $server->url }}</p>
                                        @if ($server->description)
                                            <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-body-muted">
                                                {{ $server->description }}</p>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

@endsection
