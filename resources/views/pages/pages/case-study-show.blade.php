@extends('layouts.app')

@section('title', $caseStudy->title . ' - Case Studies - Bismillah Computer & Technology')
@section('description', \Illuminate\Support\Str::limit(strip_tags((string) $caseStudy->description), 150) ?: $caseStudy->title)

@section('content')

    @include('partials.page-hero', [
        'pageTitle' => $caseStudy->title,
        'eyebrow' => $caseStudy->category->name ?? 'Case Study',
    ])

    <section class="py-20 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal reveal-fade-up mb-10 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('pages.case-studies') }}"
                    class="inline-flex items-center gap-2 text-sm font-semibold text-brand-blue hover:text-brand-hover transition-colors">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                    All case studies
                </a>
                @if ($caseStudy->category)
                    <span
                        class="inline-flex w-fit items-center gap-2 rounded-full bg-brand-blue/10 px-4 py-2 text-xs font-bold uppercase tracking-wider text-brand-blue">
                        <i class="fa-solid fa-tag text-[10px]"></i>
                        {{ $caseStudy->category->name }}
                    </span>
                @endif
            </div>

            <article
                class="reveal reveal-fade-up overflow-hidden rounded-2xl border border-brand-subtle-border bg-white shadow-sm">
                @if ($caseStudy->image)
                    <div class="relative max-h-[30rem] overflow-hidden bg-brand-light-bg">
                        <img src="{{ asset($caseStudy->image) }}" alt="{{ $caseStudy->title }}"
                            class="w-full object-cover" />
                    </div>
                @endif

                <div class="p-7 sm:p-10">
                    <h1 class="text-3xl md:text-4xl font-extrabold text-heading">{{ $caseStudy->title }}</h1>

                    @if ($caseStudy->description)
                        <div class="blog-content mt-6 text-body-muted leading-relaxed">
                            {!! $caseStudy->description !!}
                        </div>
                    @else
                        <p class="mt-4 text-body-muted">Detailed information about this case study will be available soon.
                        </p>
                    @endif

                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        @if ($caseStudy->link)
                            <a href="{{ $caseStudy->link }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-full bg-brand-blue px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-brand-hover">
                                Visit Project
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="shrink-0">
                                    <path d="M15 3h6v6"></path>
                                    <path d="M10 14 21 3"></path>
                                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                </svg>
                            </a>
                        @endif
                        <a href="{{ route('pages.case-studies') }}"
                            class="inline-flex items-center gap-2 rounded-full border border-brand-subtle-border px-6 py-3 text-sm font-semibold text-heading transition-colors hover:border-brand-blue hover:text-brand-blue">
                            <i class="fa-solid fa-arrow-left text-xs"></i>
                            Back to case studies
                        </a>
                    </div>
                </div>
            </article>

            @if ($related->isNotEmpty())
                <div class="mt-16">
                    <h2 class="text-2xl font-extrabold text-heading mb-8">Related Case Studies</h2>
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach ($related as $item)
                            @include('partials.media-card', [
                                'image' => $item->image,
                                'title' => $item->title,
                                'kicker' => $item->category->name ?? 'Case Study',
                                'url' => route('pages.case-study-show', $item->slug),
                            ])
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

@endsection
