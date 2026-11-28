@php
    $blogUrl = route('frontend.blogs.show', $blog->slug);
@endphp
<div class="card h-100 border-0 blog-grid-card">
    <a href="{{ $blogUrl }}" class="blog-card-img-wrapper">
        <img src="{{ $blog->thumbnail_image ? getImage($blog->thumbnail_image) : asset('assets/images/default/no-image.png') }}"
             class="blog-card-img"
             alt="{{ $blog->thumbnail_image_alt ?: $blog->title }}"
             loading="lazy">
    </a>
    <div class="card-body p-3 p-md-4 d-flex flex-column">
        <h3 class="blog-card-title">
            <a href="{{ $blogUrl }}" class="text-decoration-none text-dark hover-teal">
                {{ $blog->title }}
            </a>
        </h3>
        <p class="blog-card-excerpt">
            {!! strip_tags($blog->description) !!}
        </p>
        <div class="d-flex align-items-center justify-content-between mt-auto pt-1">
            <div class="d-flex align-items-center gap-2">
                @if ($blog->author_name)
                    <img src="{{ $blog->author_image ? getImage($blog->author_image) : asset('assets/images/default/avatar.jpg') }}"
                         class="rounded-circle object-fit-cover"
                         style="width: 26px; height: 26px;"
                         alt="{{ $blog->author_image_alt ?: $blog->author_name }}">
                    <span class="fw-bold text-dark fs-13px">{{ $blog->author_name }}</span>
                @endif
            </div>
            @if ($blog->created_at)
                <span class="text-muted fs-12px">{{ $blog->created_at->format('M d, Y') }}</span>
            @endif
        </div>
    </div>
</div>
