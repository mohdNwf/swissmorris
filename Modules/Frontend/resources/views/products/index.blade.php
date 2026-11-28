@extends('frontend::layouts.master')

@section('meta_title', $cms->meta_title ?: ($cms->banner_title ?: 'Watches'))
@section('meta_description', $cms->meta_description ?? '')
@section('meta_keywords', $cms->meta_keywords ?? '')
@section('meta_canonical', route('frontend.products.index'))

{{-- With a banner image, it runs up behind the fixed header --}}
@section('body_class', $cms->banner_image ? 'has-hero' : '')

@section('content')
    {{-- ===== Banner (Product CMS) ===== --}}
    @php $banner = $cms->banner_image ? getImage($cms->banner_image) : null; @endphp
    <section class="products-hero {{ $banner ? 'hero-banner' : '' }}">
        @if ($banner)
            <img src="{{ $banner }}" alt="{{ $cms->banner_image_alt ?: '' }}" class="hero-banner__img" fetchpriority="high">
        @endif
        <div class="container">
            <nav class="products-hero__breadcrumb" aria-label="breadcrumb">
                <a href="{{ route('frontend.home') }}" class="breadcrumb-link">Home</a>
                <span class="breadcrumb-sep" aria-hidden="true">/</span>
                <span class="breadcrumb-active">Watches</span>
            </nav>
            <h1 class="products-hero__title">{{ $cms->banner_title ?: 'Watches' }}</h1>
        </div>
    </section>

    <section class="products-page">
        <div class="container">
            <div class="row g-4 g-xl-5">
                {{-- ===== Filters (left; off-canvas on mobile) ===== --}}
                <div class="col-lg-3">
                    <div class="offcanvas-lg offcanvas-start products-sidebar" tabindex="-1" id="filtersPanel" aria-labelledby="filtersPanelLabel">
                        <div class="offcanvas-body p-0">
                            @include('frontend::products.filters')
                        </div>
                    </div>
                </div>

                {{-- ===== Grid ===== --}}
                <div class="col-lg-9">
                    <div class="products-toolbar">
                        <button type="button" class="products-toolbar__filters d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#filtersPanel" aria-controls="filtersPanel">
                            <i class="bi bi-sliders2" aria-hidden="true"></i> Filters
                            @if ($activeChips)
                                <span class="filter-group__count">{{ count($activeChips) }}</span>
                            @endif
                        </button>

                        <p class="products-toolbar__count mb-0">
                            <strong>{{ $products->total() }}</strong> {{ \Illuminate\Support\Str::plural('watch', $products->total()) }}
                        </p>

                        <label class="products-toolbar__sort">
                            <span>Sort by</span>
                            <select form="productFilters" name="sort" class="js-filter-input" aria-label="Sort watches">
                                @foreach ($sorts as $value => $label)
                                    <option value="{{ $value }}" {{ $selected['sort'] === $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>

                    @if ($activeChips)
                        <div class="products-chips">
                            @foreach ($activeChips as $chip)
                                <a href="{{ $chip['url'] }}" class="products-chip" aria-label="Remove filter {{ $chip['label'] }}">
                                    {{ $chip['label'] }} <i class="bi bi-x" aria-hidden="true"></i>
                                </a>
                            @endforeach
                            <a href="{{ route('frontend.products.index') }}" class="products-chips__clear">Clear all</a>
                        </div>
                    @endif

                    <div class="row g-3 g-md-4">
                        @forelse ($products as $product)
                            <div class="col-xl-4 col-sm-6">
                                @include('frontend::products.card', ['product' => $product])
                            </div>
                        @empty
                            <div class="col-12">
                                @include('frontend::components.empty', [
                                    'title' => 'No Watches Found',
                                    'description' => $activeChips ? 'No watches match these filters. Try removing some of them.' : 'New watches are coming soon. Please check back later.',
                                    'show_button' => (bool) $activeChips,
                                    'button_text' => 'Clear filters',
                                    'button_url' => route('frontend.products.index'),
                                    'button_icon' => 'bi bi-arrow-counterclockwise',
                                ])
                            </div>
                        @endforelse
                    </div>

                    @if ($products->hasPages())
                        <div class="d-flex justify-content-center mt-5">
                            {{ $products->links('frontend::blog.pagination') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection

@push('js')
    @vite(['Modules/Frontend/resources/assets/js/products/index.js'])
@endpush
