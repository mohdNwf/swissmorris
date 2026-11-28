@extends('frontend::layouts.master')

@section('meta_title', $cms->meta_title ?: ($cms->hero_title ?: 'Blogs'))
@section('meta_description', $cms->meta_description ?: \Illuminate\Support\Str::limit(strip_tags($cms->hero_description ?? ''), 160))
@section('meta_keywords', $cms->meta_keywords ?? '')
@section('meta_canonical', request()->url())

{{-- With a banner image, it runs up behind the fixed header --}}
@section('body_class', $cms->hero_banner_image ? 'has-hero' : '')

@section('content')
<div class="blog-page-wrapper">
    <!-- Hero: banner image from Blog CMS (light green background when none) -->
    @php $heroBanner = $cms->hero_banner_image ? getImage($cms->hero_banner_image) : null; @endphp
    <section class="blog-figma-hero {{ $heroBanner ? 'hero-banner' : '' }}">
        @if ($heroBanner)
            <img src="{{ $heroBanner }}" alt="{{ $cms->hero_banner_image_alt ?: '' }}" class="hero-banner__img" fetchpriority="high">
        @endif
        <div class="container">
            <!-- Breadcrumb -->
            <div class="blog-figma-breadcrumb">
                <a href="{{ route('frontend.home') }}" class="breadcrumb-link">Home</a>
                <span class="breadcrumb-sep">/</span>
                <span class="breadcrumb-active">Blogs</span>
            </div>

            <!-- Hero Header -->
            <div class="blog-hero-header">
                <h1 class="blog-hero-title">
                    {{ $cms?->hero_title }}
                </h1>
                <div class="blog-hero-desc">
                    {!! $cms?->hero_description !!}
                </div>

                <!-- Search Bar -->
                <form action="{{ route('frontend.blogs.index') }}" method="GET" class="blog-search-form">
                    @if (request()->has('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <div class="blog-search-card">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" name="search" class="search-input"
                               placeholder="Search articles, topics, or keywords.."
                               value="{{ request('search') }}">
                        @php
                            $clearQueries = request()->query();
                            unset($clearQueries['search'], $clearQueries['page']);
                        @endphp
                        <button type="button" class="search-clear-btn {{ filled(request('search')) ? '' : 'd-none' }}"
                                aria-label="Clear search"
                                data-active="{{ filled(request('search')) ? '1' : '0' }}"
                                data-clear-url="{{ route('frontend.blogs.index', $clearQueries) }}">
                            <i class="bi bi-x-lg"></i>
                        </button>
                        <button type="submit" class="search-btn">
                            Search
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Featured Blog Card (Immediately below hero) -->
    @if ($featured_blog)
        <section class="blog-featured-section py-4 py-md-5">
            <div class="container">
                <div class="featured-blog-card p-3 p-md-4">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-6">
                            <a href="{{ route('frontend.blogs.show', $featured_blog->slug) }}" class="d-block overflow-hidden featured-img-wrapper" style="height: 340px;">
                                <img src="{{ $featured_blog->thumbnail_image ? getImage($featured_blog->thumbnail_image) : asset('assets/images/default/no-image.png') }}"
                                     class="w-100 h-100 object-fit-cover featured-img"
                                     alt="{{ $featured_blog->thumbnail_image_alt ?: $featured_blog->title }}">
                            </a>
                        </div>
                        <div class="col-lg-6 ps-lg-4">
                            @if ($featured_blog->category)
                                <div class="featured-category-badge mb-2">
                                    {{ $featured_blog->category->title }}
                                </div>
                            @endif
                            <h2 class="featured-blog-title mb-3">
                                <a href="{{ route('frontend.blogs.show', $featured_blog->slug) }}" class="text-decoration-none text-dark hover-teal">
                                    {{ $featured_blog->title }}
                                </a>
                            </h2>
                            <p class="featured-blog-desc mb-3">
                                {!! strip_tags($featured_blog->description) !!}
                            </p>
                            <div class="d-flex align-items-center mb-4 text-muted fs-13px">
                                <img src="{{ $featured_blog->author_image ? getImage($featured_blog->author_image) : asset('assets/images/default/avatar.jpg') }}"
                                     class="rounded-circle object-fit-cover me-2"
                                     style="width: 26px; height: 26px;"
                                     alt="{{ $featured_blog->author_image_alt ?: $featured_blog->author_name }}">
                                @if ($featured_blog->author_name)
                                    <span class="fw-bold text-dark">{{ $featured_blog->author_name }}</span>
                                    <span class="meta-dot">&bull;</span>
                                @endif
                                <span>{{ $featured_blog->created_at->format('M d, Y') }}</span>
                            </div>
                            <div>
                                <a href="{{ route('frontend.blogs.show', $featured_blog->slug) }}" class="read-article-link text-decoration-none d-inline-flex align-items-center">
                                    Read Article <span class="ms-1">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Section 1: Explore Topics (Blogs Title) & Blog Grid -->
    <section class="blog-topics-section pb-5 pt-2" style="margin-bottom: 40px;">
        <div class="container">
            @php
                // Keep title & tabs while filtering so users can switch/clear filters
                $showTopicsHeader = $blogs->isNotEmpty() || request()->filled('search') || request()->filled('category');
            @endphp

            @if ($showTopicsHeader)
            <!-- Section 1 Title -->
            <h2 class="text-center fw-bold mb-4" style="color: #0f172a; font-size: 1.85rem;">
                {{ $cms?->blogs_title }}
            </h2>

            <!-- Category Tabs / Filter Pills -->
            <div class="d-flex flex-wrap justify-content-center gap-2 mb-4 mb-md-5">
                @php
                    $allQueries = request()->query();
                    unset($allQueries['page'], $allQueries['category']);
                    $topicList = $categories;
                @endphp
                <a href="{{ route('frontend.blogs.index', $allQueries) }}"
                   class="topic-tab-pill {{ !request('category') ? 'active' : '' }}">
                    All Article
                </a>
                @foreach ($topicList as $cat)
                    @php
                        $topicQueries = request()->query();
                        unset($topicQueries['page']);
                        $topicQueries['category'] = $cat->slug;
                    @endphp
                    <a href="{{ route('frontend.blogs.index', $topicQueries) }}"
                       class="topic-tab-pill {{ request('category') == $cat->slug ? 'active' : '' }}">
                        {{ $cat->title }}
                    </a>
                @endforeach
            </div>
            @endif

            <!-- 3-Column Blog Grid matching Figma -->
            <div class="row g-4">
                @forelse ($blogs as $blog)
                    <div class="col-lg-4 col-md-6">
                        @include('frontend::blog.card', ['blog' => $blog])
                    </div>
                @empty
                    @if (!$featured_blog)
                    <div class="col-12">
                        @include('frontend::components.empty', [
                            'title' => 'No Articles Found',
                            'description' => 'We couldn\'t find any articles matching your search or filter criteria.',
                            'button_url' => route('frontend.blogs.index')
                        ])
                    </div>
                    @endif
                @endforelse
            </div>

            <!-- Pagination matching Figma -->
            @if ($blogs->hasPages())
                <div class="d-flex justify-content-center">
                    {{ $blogs->links('frontend::blog.pagination') }}
                </div>
            @endif
        </div>
    </section>
</div>
@endsection

@push('js')
    @vite(['Modules/Frontend/resources/assets/js/blog/index.js'])
@endpush
