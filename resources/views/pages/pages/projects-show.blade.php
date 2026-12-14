@extends('layouts.app')

@section('title', $project->title . ' - Projects - Bismillah Computer & Technology')
@section('description', \Illuminate\Support\Str::limit(strip_tags((string) $project->description), 150) ?: $project->title)

@section('content')

    @include('partials.page-hero', ['pageTitle' => $project->title, 'eyebrow' => $category->title])

    <section class="py-20 bg-white">
        <div class="max-w-365 mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal reveal-fade-up mb-10 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('pages.projects') }}"
                    class="inline-flex items-center gap-2 text-sm font-semibold text-brand-blue hover:text-brand-hover transition-colors">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                    Back to Projects
                </a>
                <span
                    class="inline-flex w-fit items-center gap-2 rounded-full bg-brand-blue/10 px-4 py-2 text-xs font-bold uppercase tracking-wider text-brand-blue">
                    <i class="fa-solid fa-tag text-[10px]"></i>
                    {{ $category->title }}
                </span>
            </div>

            <div class="reveal reveal-fade-up overflow-hidden rounded-2xl border border-brand-subtle-border bg-white shadow-sm">
                @if ($project->image)
                    <div class="relative max-h-[28rem] overflow-hidden bg-brand-light-bg">
                        <img src="{{ asset($project->image) }}" alt="{{ $project->title }}"
                            class="w-full object-cover" />
                    </div>
                @endif

                <div class="p-7 sm:p-10">
                    <h1 class="text-3xl md:text-4xl font-extrabold text-heading">{{ $project->title }}</h1>

                    @if ($project->description)
                        <div class="blog-content mt-6 text-body-muted leading-relaxed">
                            {!! $project->description !!}
                        </div>
                    @else
                        <p class="mt-4 text-body-muted">Detailed information about this project will be available soon.</p>
                    @endif

                    @if ($project->galleryImages->isNotEmpty())
                        <div class="mt-10">
                            <h2 class="mb-4 text-lg font-bold text-heading">Project Gallery</h2>
                            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                                @foreach ($project->galleryImages as $galleryImage)
                                    <button type="button"
                                        class="project-gallery-trigger group overflow-hidden rounded-xl border border-brand-subtle-border bg-brand-light-bg cursor-pointer"
                                        data-src="{{ asset($galleryImage->image) }}"
                                        data-alt="{{ $project->title }} gallery image">
                                        <img src="{{ asset($galleryImage->image) }}" alt="{{ $project->title }} gallery image"
                                            loading="lazy"
                                            class="h-40 w-full object-cover transition-transform duration-500 group-hover:scale-110">
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        @if ($project->url)
                            <a href="{{ $project->url }}" target="_blank" rel="noopener noreferrer"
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
                        <a href="{{ route('pages.projects') }}"
                            class="inline-flex items-center gap-2 rounded-full border border-brand-subtle-border px-6 py-3 text-sm font-semibold text-heading transition-colors hover:border-brand-blue hover:text-brand-blue">
                            <i class="fa-solid fa-arrow-left text-xs"></i>
                            All Projects
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($project->galleryImages->isNotEmpty())
        <div id="projectGalleryLightbox" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/90 p-4">
            <button type="button" id="projectGalleryClose"
                class="absolute right-4 top-4 inline-flex size-11 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20"
                aria-label="Close">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
            <button type="button" id="projectGalleryPrev"
                class="absolute left-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20 sm:left-5"
                aria-label="Previous image">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <img id="projectGalleryLightboxImg" src="" alt=""
                class="max-h-[88vh] max-w-[92vw] rounded-lg object-contain shadow-2xl">
            <button type="button" id="projectGalleryNext"
                class="absolute right-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20 sm:right-5"
                aria-label="Next image">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
            <div id="projectGalleryCounter" class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full bg-white/10 px-4 py-1.5 text-xs font-semibold text-white"></div>
        </div>
    @endif

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const triggers = Array.from(document.querySelectorAll('.project-gallery-trigger'));
            const lightbox = document.getElementById('projectGalleryLightbox');
            if (!triggers.length || !lightbox) return;

            const img = document.getElementById('projectGalleryLightboxImg');
            const counter = document.getElementById('projectGalleryCounter');
            const closeBtn = document.getElementById('projectGalleryClose');
            const prevBtn = document.getElementById('projectGalleryPrev');
            const nextBtn = document.getElementById('projectGalleryNext');
            let index = 0;

            function render() {
                const t = triggers[index];
                img.src = t.dataset.src;
                img.alt = t.dataset.alt || '';
                counter.textContent = (index + 1) + ' / ' + triggers.length;
                const many = triggers.length > 1;
                prevBtn.style.display = many ? '' : 'none';
                nextBtn.style.display = many ? '' : 'none';
            }

            function open(i) {
                index = i;
                render();
                lightbox.classList.remove('hidden');
                lightbox.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }

            function close() {
                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');
                img.src = '';
                document.body.style.overflow = '';
            }

            function move(step) {
                index = (index + step + triggers.length) % triggers.length;
                render();
            }

            triggers.forEach((t, i) => t.addEventListener('click', () => open(i)));
            closeBtn.addEventListener('click', close);
            prevBtn.addEventListener('click', (e) => { e.stopPropagation(); move(-1); });
            nextBtn.addEventListener('click', (e) => { e.stopPropagation(); move(1); });
            lightbox.addEventListener('click', (e) => { if (e.target === lightbox) close(); });
            document.addEventListener('keydown', (e) => {
                if (lightbox.classList.contains('hidden')) return;
                if (e.key === 'Escape') close();
                if (e.key === 'ArrowLeft') move(-1);
                if (e.key === 'ArrowRight') move(1);
            });
        });
    </script>
@endpush
