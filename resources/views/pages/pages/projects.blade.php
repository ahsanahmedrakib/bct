@extends('layouts.app')

@section('title', 'Projects - Bismillah Computer & Technology')
@section('description', 'Explore our project categories and the work we have delivered.')

@section('content')

    @include('partials.page-hero', ['pageTitle' => 'Projects', 'eyebrow' => 'Projects'])

    <section class="py-20 bg-white">
        <div class="max-w-365 mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal reveal-fade-up text-center mb-12 max-w-3xl mx-auto">
                <span class="inline-block text-brand-blue font-bold text-sm uppercase tracking-wider mb-3">Our Work</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-heading">Browse Projects by Category</h2>
                <p class="mt-4 text-body-muted text-lg">Pick a category to see the projects we delivered in it.</p>
            </div>

            @if (empty($categories))
                <div class="reveal reveal-fade-up flex flex-col items-center justify-center py-16 text-center">
                    <span class="flex size-16 items-center justify-center rounded-full bg-brand-light-bg text-brand-blue">
                        <i class="fa-solid fa-folder-open text-2xl"></i>
                    </span>
                    <p class="mt-4 text-lg font-semibold text-heading">No projects published yet</p>
                    <p class="mt-1 text-body-muted">Please check back soon.</p>
                </div>
            @else
                <div class="reveal reveal-fade-up grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($categories as $category)
                        @include('partials.media-card', [
                            'image' => $category['image'],
                            'title' => $category['title'],
                            'kicker' => $category['count'] . ' ' . \Illuminate\Support\Str::plural('Project', $category['count']),
                            'url' => route('pages.project-category', $category['slug']),
                        ])
                    @endforeach
                </div>
            @endif
        </div>
    </section>

@endsection
