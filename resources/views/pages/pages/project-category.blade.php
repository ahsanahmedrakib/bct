@extends('layouts.app')

@section('title', $category->title . ' Projects - Bismillah Computer & Technology')
@section('description', 'Projects delivered by Bismillah Computer & Technology in ' . $category->title . '.')

@section('content')

    @include('partials.page-hero', ['pageTitle' => $category->title, 'eyebrow' => 'Projects'])

    <section class="py-20 bg-white">
        <div class="max-w-365 mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal reveal-fade-up mb-12 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <a href="{{ route('pages.projects') }}"
                        class="inline-flex items-center gap-2 text-sm font-semibold text-brand-blue hover:text-brand-hover transition-colors">
                        <i class="fa-solid fa-arrow-left text-xs"></i>
                        All categories
                    </a>
                    <h2 class="mt-3 text-3xl md:text-4xl font-extrabold text-heading">{{ $category->title }}</h2>
                </div>
                <span
                    class="inline-flex w-fit items-center gap-2 rounded-full bg-brand-light-bg px-4 py-2 text-sm font-bold text-brand-blue">
                    <i class="fa-solid fa-folder-open"></i>
                    {{ $projects->count() }} {{ \Illuminate\Support\Str::plural('project', $projects->count()) }}
                </span>
            </div>

            @if ($projects->isEmpty())
                <div class="reveal reveal-fade-up flex flex-col items-center justify-center py-16 text-center">
                    <span class="flex size-16 items-center justify-center rounded-full bg-brand-light-bg text-brand-blue">
                        <i class="fa-solid fa-folder-open text-2xl"></i>
                    </span>
                    <p class="mt-4 text-lg font-semibold text-heading">No projects in this category yet</p>
                    <a href="{{ route('pages.projects') }}"
                        class="mt-5 inline-flex items-center gap-2 rounded-full bg-brand-blue px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-brand-hover">
                        Browse other categories
                    </a>
                </div>
            @else
                <div class="reveal reveal-fade-up grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($projects as $project)
                        @include('partials.media-card', [
                            'image' => $project->image,
                            'title' => $project->title,
                            'kicker' => $category->title,
                            'url' => route('pages.project-show', [$category->slug, $project->slug]),
                        ])
                    @endforeach
                </div>
            @endif
        </div>
    </section>

@endsection
