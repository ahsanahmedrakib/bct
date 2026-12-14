@extends('layouts.app')

@section('title', 'Projects - Bismillah Computer & Technology')
@section('description', 'Explore our project categories and the work we have delivered.')

@section('content')

    @include('partials.page-hero', ['pageTitle' => 'Projects', 'eyebrow' => 'Projects'])

    <section class="py-20 bg-white">
        <div class="max-w-365 mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal reveal-fade-up text-center mb-12 max-w-3xl mx-auto">
                <span class="inline-block text-brand-blue font-bold text-sm uppercase tracking-wider mb-3">Our Work</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-heading">Transforming Ideas into Digital Experiences</h2>
                <p class="mt-4 text-body-muted text-lg">Pick a category to see the projects we delivered in it.</p>
            </div>

            @if (empty($categories) || empty($projects))
                <div class="reveal reveal-fade-up flex flex-col items-center justify-center py-16 text-center">
                    <span class="flex size-16 items-center justify-center rounded-full bg-brand-light-bg text-brand-blue">
                        <i class="fa-solid fa-folder-open text-2xl"></i>
                    </span>
                    <p class="mt-4 text-lg font-semibold text-heading">No projects published yet</p>
                    <p class="mt-1 text-body-muted">Please check back soon.</p>
                </div>
            @else
                <div x-data="{ active: 'all' }">
                    <div class="reveal reveal-fade-up flex flex-wrap items-center justify-center gap-3 mb-12">
                        <button @click="active = 'all'"
                            :class="active === 'all' ? 'bg-brand-blue text-white shadow-md' :
                                'bg-brand-light-bg text-heading hover:bg-brand-blue hover:text-white'"
                            class="px-6 py-2.5 rounded-full text-sm font-semibold transition-all duration-300">All</button>
                        @foreach ($categories as $category)
                            <button @click="active = {{ $category->id }}"
                                :class="active === {{ $category->id }} ? 'bg-brand-blue text-white shadow-md' :
                                    'bg-brand-light-bg text-heading hover:bg-brand-blue hover:text-white'"
                                class="px-6 py-2.5 rounded-full text-sm font-semibold transition-all duration-300">{{ $category->title }}</button>
                        @endforeach
                    </div>

                    <div class="reveal reveal-fade-up grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach ($projects as $item)
                            <div x-show="active === 'all' || active === {{ $item['category_id'] }}"
                                x-transition:enter="transition ease-out duration-500"
                                x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-300"
                                x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">
                                @include('partials.media-card', [
                                    'image' => $item['image'],
                                    'title' => $item['title'],
                                    'kicker' => $item['category'],
                                    'url' => $item['url'],
                                ])
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

@endsection
