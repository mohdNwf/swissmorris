@if ($paginator->hasPages())
<nav aria-label="Blog pagination" class="blog-pagination-nav">
    <ul class="blog-figma-pagination-list justify-content-center align-items-center mb-0 gap-2">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <li class="page-item disabled">
                <span class="prev-next-btn disabled-btn">&larr; Previous</span>
            </li>
        @else
            <li class="page-item">
                <a class="prev-next-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">&larr; Previous</a>
            </li>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <li class="page-item disabled">
                    <span class="dots-item">{{ $element }}</span>
                </li>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li class="page-item active" aria-current="page">
                            <span class="page-number-btn active">{{ $page }}</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-number-btn" href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <li class="page-item">
                <a class="prev-next-btn" href="{{ $paginator->nextPageUrl() }}" rel="next">Next &rarr;</a>
            </li>
        @else
            <li class="page-item disabled">
                <span class="prev-next-btn disabled-btn">Next &rarr;</span>
            </li>
        @endif
    </ul>
</nav>
@endif
