@extends('frontend::layouts.master')

@section('meta_title', $blog->meta_title ?: $blog->title)
@section('meta_description', $blog->meta_description ?: \Illuminate\Support\Str::limit(trim(strip_tags($blog->description)), 160))
@section('meta_keywords', $blog->meta_keywords ?? '')
@section('meta_canonical', request()->url())

@section('content')
    <section class="blog-details-section bd-page">
        <div class="container">
            <!-- Breadcrumb -->
            <nav class="bd-breadcrumb" aria-label="breadcrumb">
                <a href="{{ route('frontend.home') }}">Home</a>
                <span class="bd-breadcrumb__sep">/</span>
                <a href="{{ route('frontend.blogs.index') }}">Blogs</a>
                <span class="bd-breadcrumb__sep">/</span>
                <span class="bd-breadcrumb__current">{{ $blog->title }}</span>
            </nav>

            <div class="row g-4 g-xl-5">
                <div class="col-lg-8">
                    <article class="blog-article bd-article">
                        <div class="bd-meta">
                            @if($blog->category)
                                <span class="bd-meta__category">
                                    {{ $blog->category->title }}
                                </span>
                            @endif
                            <span class="bd-meta__date">{{ $blog->created_at->format('M d, Y') }}</span>
                        </div>

                        <!-- Title -->
                        <h1 class="bd-title">{{ $blog->title }}</h1>

                        <!-- Author Info (if exists) -->
                        @if($blog->author_name)
                            <div class="bd-author">
                                <img src="{{ $blog->author_image ? getImage($blog->author_image) : asset('assets/images/default/avatar.jpg') }}" class="bd-author__img" alt="{{ $blog->author_image_alt ?: $blog->author_name }}">
                                <span class="bd-author__name">{{ $blog->author_name }}</span>
                            </div>
                        @endif

                        <!-- Banner Image -->
                        @if($blog->banner_image)
                            <div class="bd-banner">
                                <img src="{{ getImage($blog->banner_image) }}" alt="{{ $blog->banner_image_alt ?: $blog->title }}">
                            </div>
                        @endif

                        <!-- Description / Content -->
                        <div class="blog-content bd-content">
                            {!! $blog->description !!}
                        </div>
                    </article>
                </div>

                <!-- Sidebar Content -->
                <div class="col-lg-4">
                    <aside class="bd-aside">
                        <!-- Related Blogs Widget -->
                        <div class="bd-related">
                            <h5 class="bd-related__title">Related Posts</h5>
                            <div class="bd-related__list">
                                @forelse($related_blogs as $recent)
                                    <a href="{{ route('frontend.blogs.show', $recent->slug) }}" class="bd-related__item">
                                        <span class="bd-related__thumb">
                                            <img src="{{ $recent->thumbnail_image ? getImage($recent->thumbnail_image) : asset('assets/images/default/no-image.png') }}" alt="{{ $recent->thumbnail_image_alt ?: $recent->title }}">
                                        </span>
                                        <span class="bd-related__body">
                                            <span class="bd-related__name">{{ $recent->title }}</span>
                                            <span class="bd-related__date"><i class="bi bi-calendar3"></i> {{ $recent->created_at->format('M d, Y') }}</span>
                                        </span>
                                    </a>
                                @empty
                                    <p class="bd-related__empty">No related posts available.</p>
                                @endforelse
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
@endsection
