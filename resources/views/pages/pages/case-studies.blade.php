@extends('layouts.app')

@section('title', 'Case Studies - Bismillah Computer & Technology')
@section('description', 'Explore our case studies showing how we transform ideas into innovations for our clients.')

@section('content')

    @include('partials.page-hero', ['pageTitle' => 'Case Studies', 'eyebrow' => 'Case Studies'])

    <section class="py-20 bg-white">
        <div class="max-w-365 mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal reveal-fade-up text-center mb-12">
                <span class="inline-block text-brand-blue font-bold text-sm uppercase tracking-wider mb-3">Case Studies</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-heading">Transforming Ideas into Innovations</h2>
            </div>

            @if ($caseStudies->isEmpty())
                <div class="reveal reveal-fade-up flex flex-col items-center justify-center py-16 text-center">
                    <span class="flex size-16 items-center justify-center rounded-full bg-brand-light-bg text-brand-blue">
                        <i class="fa-solid fa-diagram-project text-2xl"></i>
                    </span>
                    <p class="mt-4 text-lg font-semibold text-heading">No case studies published yet</p>
                    <p class="mt-1 text-body-muted">Please check back soon.</p>
                </div>
            @else
                <div
                    x-data="{ active: 'all', selectCategory(id) { this.active = id; } }">
                    {{-- Filter Buttons --}}
                    <x-category-filter :categories="$categories"
                        class="reveal reveal-fade-up flex flex-wrap items-center justify-center gap-3 mb-12" />

                    <div class="reveal reveal-fade-up grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach ($caseStudies as $caseStudy)
                            <div x-show="active === 'all' || String(active) === '{{ $caseStudy->category_id }}'" x-cloak>
                                @include('partials.media-card', [
                                    'image' => $caseStudy->image,
                                    'title' => $caseStudy->title,
                                    'kicker' => $caseStudy->category->name ?? 'Case Study',
                                    'url' => route('pages.case-study-show', $caseStudy->slug),
                                ])
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

@endsection
