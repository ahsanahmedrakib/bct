@extends('layouts.app')

@section('title', 'Our Services - Bismillah Computer & Technology')
@section('description',
    'Explore our comprehensive range of IT services including web development, cloud consulting, IT
    strategy, and more.')

@section('content')

    @include('partials.page-hero', ['pageTitle' => 'Our Services', 'eyebrow' => 'Our Services'])

    {{-- Services Area --}}
    <section class="py-20 bg-white">
        <div class="max-w-365 mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal reveal-fade-up text-center mb-16 max-w-3xl mx-auto">
                <span class="inline-block text-brand-blue font-bold text-sm uppercase tracking-wider mb-3">What We're
                    Offering</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-heading mb-6">Dealing in all professional IT services
                </h2>
                <p class="text-body-muted text-lg">IT solutions refer to a broad range of services and technologies designed
                    to address specific business needs, streamline operations, and drive growth.</p>
            </div>
            @if (empty($services))
                <div class="reveal reveal-fade-up flex flex-col items-center justify-center py-16 text-center">
                    <span class="flex size-16 items-center justify-center rounded-full bg-brand-light-bg text-brand-blue">
                        <i class="fa-solid fa-briefcase text-2xl"></i>
                    </span>
                    <p class="mt-4 text-lg font-semibold text-heading">No services published yet</p>
                    <p class="mt-1 text-body-muted">Please check back soon.</p>
                </div>
            @else
                <div class="reveal reveal-fade-up grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($services as $service)
                        @include('partials.media-card', [
                            'image' => $service['image'],
                            'title' => $service['title'],
                            'kicker' => 'Service',
                            'url' => $service['link'] ?? null,
                        ])
                    @endforeach
                </div>
            @endif
        </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="py-16 bg-brand-dark-bg">
        <div class="max-w-365 mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="reveal reveal-fade-up">
                <h2 class="text-3xl md:text-4xl font-extrabold text-white mb-4">Have any project to work with us</h2>
                <p class="text-white/60 text-lg mb-8">Grab up to 35% off — Limited time offer, don't miss the opportunity
                </p>
                <a href="{{ route('contact') }}"
                    class="inline-flex items-center gap-2 bg-brand-blue hover:bg-brand-hover text-white font-semibold rounded-full px-8 py-3.5 transition-all duration-300">
                    Contact With Us
                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

@endsection
