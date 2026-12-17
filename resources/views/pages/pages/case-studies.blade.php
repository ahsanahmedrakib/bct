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
                    x-data="{ active: 'all', filtering: false, busy: false, selectCategory(id) { if (this.busy || String(this.active) === String(id)) return; this.busy = true; this.filtering = true; const grid = this.$refs.filterGrid; const startHeight = grid ? grid.offsetHeight : 0; if (grid) { grid.style.height = startHeight + 'px'; grid.style.overflow = 'hidden'; } setTimeout(() => { this.active = id; this.filtering = false; this.$nextTick(() => { if (!grid) { this.busy = false; return; } grid.style.height = 'auto'; const endHeight = grid.offsetHeight; grid.style.height = startHeight + 'px'; void grid.offsetHeight; grid.style.transition = 'height 0.35s ease, opacity 0.25s ease'; grid.style.height = endHeight + 'px'; setTimeout(() => { grid.style.height = ''; grid.style.overflow = ''; grid.style.transition = ''; this.busy = false; }, 360); }); }, 160); } }">
                    {{-- Filter Buttons --}}
                    <x-category-filter :categories="$categories"
                        class="reveal reveal-fade-up flex flex-wrap items-center justify-center gap-3 mb-12" />

                    <div class="reveal reveal-fade-up grid sm:grid-cols-2 lg:grid-cols-3 gap-8 transition-all duration-300 ease-out"
                        x-ref="filterGrid" :class="filtering ? 'opacity-0' : 'opacity-100'">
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
