@extends('frontend::layouts.master')

@php
    $slides = $cms->slides();
    $stats = $cms->statisticItems();
@endphp

@section('meta_title', $cms->meta_title ?: config('app.name'))
@section('meta_description', $cms->meta_description ?? '')
@section('meta_keywords', $cms->meta_keywords ?? '')
@section('meta_canonical', route('frontend.home'))
{{-- With slides, the hero runs up behind the fixed header --}}
@section('body_class', $slides ? 'has-hero' : '')

@section('content')
    {{-- ================= 1. Hero slider ================= --}}
    @if ($slides)
        <section class="home-hero">
            <div id="homeHero" class="carousel slide carousel-fade" data-bs-ride="{{ count($slides) > 1 ? 'carousel' : 'false' }}" data-bs-interval="6000" data-bs-pause="false" aria-label="Featured">
                @if (count($slides) > 1)
                    <div class="carousel-indicators home-hero__dots">
                        @foreach ($slides as $i => $slide)
                            <button type="button" data-bs-target="#homeHero" data-bs-slide-to="{{ $i }}" class="{{ $i === 0 ? 'active' : '' }}"
                                @if ($i === 0) aria-current="true" @endif aria-label="Slide {{ $i + 1 }}"></button>
                        @endforeach
                    </div>
                @endif

                <div class="carousel-inner">
                    @foreach ($slides as $i => $slide)
                        <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                            <img src="{{ $slide['image_url'] }}" alt="{{ $slide['image_alt'] ?? '' }}" class="home-hero__img"
                                @if ($i === 0) fetchpriority="high" @else loading="lazy" @endif>
                            <div class="home-hero__content">
                                <div class="home-hero__text">
                                    @if (! empty($slide['title']))
                                        {{-- First slide title is the page H1 --}}
                                        <{{ $i === 0 ? 'h1' : 'h2' }} class="home-hero__title">{{ $slide['title'] }}</{{ $i === 0 ? 'h1' : 'h2' }}>
                                    @endif
                                    @if (! empty($slide['description']))
                                        <p class="home-hero__desc">{{ $slide['description'] }}</p>
                                    @endif
                                    @if (! empty($slide['button_text']) && ! empty($slide['button_link']))
                                        <a href="{{ url($slide['button_link']) }}" class="home-hero__btn">
                                            {{ $slide['button_text'] }} <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if (count($slides) > 1)
                    <button class="carousel-control-prev home-hero__arrow" type="button" data-bs-target="#homeHero" data-bs-slide="prev" aria-label="Previous slide">
                        <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button class="carousel-control-next home-hero__arrow" type="button" data-bs-target="#homeHero" data-bs-slide="next" aria-label="Next slide">
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </button>
                @endif
            </div>
        </section>
    @else
        <section class="home-hero home-hero--plain">
            <div class="container text-center">
                <h1 class="home-hero__title">{{ config('app.name') }}</h1>
                <p class="home-hero__desc mx-auto">Discover the world's finest watches.</p>
                <a href="{{ route('frontend.products.index') }}" class="home-btn">Shop Watches <i class="bi bi-arrow-right"></i></a>
            </div>
        </section>
    @endif

    {{-- ================= 2. New arrivals (scroll row) ================= --}}
    @if ($newArrivals->isNotEmpty())
        <section class="home-section">
            <div class="container">
                <div class="home-head">
                    <div>
                        <span class="home-head__eyebrow">{{ $cms->new_arrival_pretitle ?: 'Just In' }}</span>
                        <h2 class="home-head__title">{{ $cms->new_arrival_title ?: 'New Arrivals' }}</h2>
                    </div>
                    <div class="home-head__actions">
                        <button type="button" class="home-scroll-btn" data-scroll-target="#newArrivals" data-dir="-1" aria-label="Scroll left"><i class="bi bi-arrow-left"></i></button>
                        <button type="button" class="home-scroll-btn" data-scroll-target="#newArrivals" data-dir="1" aria-label="Scroll right"><i class="bi bi-arrow-right"></i></button>
                        <a href="{{ route('frontend.products.index') }}" class="home-link">{{ $cms->new_arrival_button_text ?: 'View all' }}</a>
                    </div>
                </div>

                <div class="home-scroller" id="newArrivals" tabindex="0" aria-label="{{ $cms->new_arrival_title ?: 'New Arrivals' }}">
                    @foreach ($newArrivals as $product)
                        <div class="home-scroller__item">
                            @include('frontend::products.card', ['product' => $product])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= 3. Statistics ================= --}}
    @if ($stats)
        <section class="home-stats {{ $cms->statistics_background_image ? 'home-stats--image' : '' }}">
            @if ($cms->statistics_background_image)
                <img src="{{ getImage($cms->statistics_background_image) }}" alt="{{ $cms->statistics_background_image_alt ?? '' }}" class="home-stats__bg" loading="lazy">
            @endif
            <div class="container">
                <div class="row g-4 justify-content-center">
                    @foreach ($stats as $stat)
                        @php preg_match('/^(\D*)([\d.,]+)(.*)$/', (string) $stat['count'], $m); @endphp
                        <div class="col-md-4">
                            <div class="home-stat">
                                <div class="home-stat__count"
                                    @if ($m) data-count-to="{{ str_replace(',', '', $m[2]) }}" data-prefix="{{ $m[1] }}" data-suffix="{{ $m[3] }}" @endif>
                                    {{ $stat['count'] }}
                                </div>
                                <div class="home-stat__title">{{ $stat['title'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= 4. Featured ================= --}}
    @if ($featured->isNotEmpty())
        <section class="home-section">
            <div class="container">
                <div class="home-head home-head--center">
                    <span class="home-head__eyebrow">{{ $cms->featured_pretitle ?: 'Handpicked' }}</span>
                    <h2 class="home-head__title">{{ $cms->featured_title ?: 'Featured Watches' }}</h2>
                </div>
                <div class="row g-3 g-md-4">
                    @foreach ($featured as $product)
                        <div class="col-xl-3 col-lg-4 col-sm-6">
                            @include('frontend::products.card', ['product' => $product])
                        </div>
                    @endforeach
                </div>
                <div class="text-center mt-5">
                    <a href="{{ route('frontend.products.index') }}" class="home-btn home-btn--outline">{{ $cms->featured_button_text ?: 'Explore the Collection' }} <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </section>
    @endif

    {{-- ================= 5. Brands ================= --}}
    @if ($brands->isNotEmpty())
        <section class="home-section home-section--tint">
            <div class="container">
                <div class="home-head home-head--center">
                    <span class="home-head__eyebrow">{{ $cms->brand_pretitle ?: 'Our Maisons' }}</span>
                    <h2 class="home-head__title">{{ $cms->brand_title ?: 'Shop by Brand' }}</h2>
                </div>
                <div class="home-brands">
                    @foreach ($brands as $brand)
                        <a href="{{ route('frontend.products.index', ['brand' => [$brand->slug]]) }}" class="home-brand" title="{{ $brand->title }}">
                            @if ($brand->image)
                                <img src="{{ getImage($brand->image) }}" alt="{{ $brand->image_alt ?: $brand->title }}" loading="lazy">
                                                                <span class="home-brand__name">{{ $brand->title }}</span>

                            @else
                                <span class="home-brand__name">{{ $brand->title }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= 6. Testimonials ================= --}}
    @if ($testimonials->isNotEmpty())
        <section class="home-section">
            <div class="container">
                <div class="home-head home-head--center">
                    <span class="home-head__eyebrow">{{ $cms->testimonial_pretitle ?: 'Testimonials' }}</span>
                    <h2 class="home-head__title">{{ $cms->testimonial_title ?: 'What Our Customers Say' }}</h2>
                </div>
                <div class="row g-4">
                    @foreach ($testimonials->take(3) as $testimonial)
                        <div class="col-lg-4 col-md-6">
                            <figure class="home-review">
                                <div class="home-review__stars" aria-label="{{ $testimonial->rating }} out of 5 stars">
                                    @for ($s = 1; $s <= 5; $s++)
                                        <i class="bi {{ $s <= $testimonial->rating ? 'bi-star-fill' : 'bi-star' }}" aria-hidden="true"></i>
                                    @endfor
                                </div>
                                <blockquote class="home-review__text">{{ trim(strip_tags($testimonial->feedback)) }}</blockquote>
                                <figcaption class="home-review__author">
                                    <img src="{{ $testimonial->image ? getImage($testimonial->image) : asset('assets/images/default/avatar.jpg') }}"
                                        alt="{{ $testimonial->image_alt ?: $testimonial->name }}" loading="lazy">
                                    <span>
                                        <strong>{{ $testimonial->name }}</strong>
                                        @if ($testimonial->designation)
                                            <small>{{ $testimonial->designation }}</small>
                                        @endif
                                    </span>
                                </figcaption>
                            </figure>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= 7. Shop / boutique ================= --}}
    @if ($cms->shop_title || $cms->shop_image)
        <section class="home-shop">
            <div class="container">
                <div class="row g-0 align-items-stretch home-shop__card">
                    @if ($cms->shop_image)
                        <div class="col-lg-7">
                            <img src="{{ getImage($cms->shop_image) }}" alt="{{ $cms->shop_image_alt ?: $cms->shop_title }}" class="home-shop__img" loading="lazy">
                        </div>
                    @endif
                    <div class="{{ $cms->shop_image ? 'col-lg-5' : 'col-12' }}">
                        <div class="home-shop__body">
                            @if ($cms->shop_title)
                                <h2 class="home-head__title">{{ $cms->shop_title }}</h2>
                            @endif
                            @if ($cms->shop_location)
                                <p class="home-shop__location">
                                    <i class="bi bi-geo-alt" aria-hidden="true"></i>
                                    <span>{!! nl2br(e($cms->shop_location)) !!}</span>
                                </p>
                            @endif
                            <div class="d-flex flex-wrap gap-3">
                                @if ($cms->shop_location)
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($cms->shop_location) }}" target="_blank" rel="noopener noreferrer" class="home-btn">
                                        Get Directions <i class="bi bi-arrow-up-right"></i>
                                    </a>
                                @endif
                                <a href="{{ route('frontend.contact_us.index') }}" class="home-btn home-btn--outline">{{ $cms->shop_button_text ?: 'Book an Appointment' }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ================= 8. Blog ================= --}}
    @if ($blogs->isNotEmpty())
        <section class="home-section">
            <div class="container">
                <div class="home-head">
                    <div>
                        <span class="home-head__eyebrow">{{ $cms->blog_pretitle ?: 'The Watch Guide' }}</span>
                        <h2 class="home-head__title">{{ $cms->blog_title ?: 'Latest Stories' }}</h2>
                    </div>
                    <a href="{{ route('frontend.blogs.index') }}" class="home-link">{{ $cms->blog_button_text ?: 'All articles' }}</a>
                </div>
                <div class="row g-4">
                    @foreach ($blogs as $blog)
                        <div class="col-lg-4 col-md-6">
                            @include('frontend::blog.card', ['blog' => $blog])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@push('js')
    @vite(['Modules/Frontend/resources/assets/js/home/index.js'])
@endpush
