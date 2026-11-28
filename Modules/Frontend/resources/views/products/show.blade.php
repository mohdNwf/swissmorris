@extends('frontend::layouts.master')

@php
    $title = trim(($product->brand->title ?? '') . ' ' . $product->name);
    $productUrl = route('frontend.products.show', $product->slug);
    $enquiryUrl = route('frontend.contact_us.index', ['product' => $product->slug]);
    $whatsappUrl = whatsapp_buy_now_url($title . ($product->reference_number ? ' (Ref: ' . $product->reference_number . ')' : ''), $productUrl);
    $phone = $commonCms->contact_number ?? null;
    $inStock = $product->stock_status === 'in_stock';
    $saving = $product->has_offer ? $product->price - $product->offer_price : 0;
    $highlights = $specs->whereIn('code', ['movement', 'case_size', 'water_resistance', 'case_material'])->values();
    $plainDescription = trim(preg_replace('/\s+/', ' ', strip_tags((string) $product->description)));
@endphp

@section('meta_title', $product->meta_title ?: $title)
@section('meta_description', $product->meta_description ?: \Illuminate\Support\Str::limit($plainDescription ?: $title, 160))
@section('meta_keywords', $product->meta_keywords ?? '')
@section('meta_canonical', $productUrl)

@section('content')
    <section class="pd-page">
        <div class="container">
            {{-- Breadcrumb --}}
            <nav class="pd-breadcrumb" aria-label="breadcrumb">
                <a href="{{ route('frontend.home') }}">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('frontend.products.index') }}">Watches</a>
                @if ($product->brand)
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('frontend.products.index', ['brand' => [$product->brand->slug]]) }}">{{ $product->brand->title }}</a>
                @endif
                <span aria-hidden="true">/</span>
                <span class="pd-breadcrumb__current">{{ $product->name }}</span>
            </nav>

            <div class="row g-4 g-xl-5">
                {{-- ===== Gallery ===== --}}
                <div class="col-lg-7">
                    <div class="pd-gallery" id="pdGallery">
                        @if ($images->count() > 1)
                            <div class="pd-gallery__thumbs" role="tablist" aria-label="Product images">
                                @foreach ($images as $i => $image)
                                    <button type="button" class="pd-gallery__thumb {{ $i === 0 ? 'active' : '' }}" role="tab"
                                        aria-selected="{{ $i === 0 ? 'true' : 'false' }}" aria-label="Show image {{ $i + 1 }}"
                                        data-src="{{ $image['url'] }}" data-alt="{{ $image['alt'] }}">
                                        <img src="{{ $image['url'] }}" alt="" loading="lazy">
                                    </button>
                                @endforeach
                            </div>
                        @endif

                        <div class="pd-gallery__main">
                            @if ($product->has_offer)
                                <span class="product-card__badge product-card__badge--offer">-{{ round((1 - $product->offer_price / $product->price) * 100) }}%</span>
                            @elseif ($product->is_featured)
                                <span class="product-card__badge">Featured</span>
                            @endif

                            <img src="{{ $images[0]['url'] }}" alt="{{ $images[0]['alt'] }}" id="pdMainImage" class="pd-gallery__img" fetchpriority="high">

                            @if ($images->count() > 1)
                                <button type="button" class="pd-gallery__nav pd-gallery__nav--prev" data-dir="-1" aria-label="Previous image"><i class="bi bi-chevron-left"></i></button>
                                <button type="button" class="pd-gallery__nav pd-gallery__nav--next" data-dir="1" aria-label="Next image"><i class="bi bi-chevron-right"></i></button>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- ===== Summary ===== --}}
                <div class="col-lg-5">
                    <div class="pd-summary">
                        @if ($product->brand)
                            <a href="{{ route('frontend.products.index', ['brand' => [$product->brand->slug]]) }}" class="pd-summary__brand">{{ $product->brand->title }}</a>
                        @endif
                        <h1 class="pd-summary__title">{{ $product->name }}</h1>

                        <div class="pd-summary__meta">
                            @if ($product->reference_number)
                                <span>Ref. <strong>{{ $product->reference_number }}</strong></span>
                            @endif
                            <span>{{ \App\Models\Product::GENDERS[$product->gender] ?? '' }}</span>
                            <span class="pd-stock {{ $inStock ? 'pd-stock--in' : 'pd-stock--out' }}">
                                <i class="bi {{ $inStock ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }}" aria-hidden="true"></i>
                                {{ \App\Models\Product::STOCK_STATUSES[$product->stock_status] ?? '' }}
                            </span>
                        </div>

                        <div class="pd-price">
                            <span class="pd-price__now">{{ currency($product->final_price) }}</span>
                            @if ($product->has_offer)
                                <del class="pd-price__was">{{ currency($product->price) }}</del>
                                <span class="pd-price__save">Save {{ currency($saving) }}</span>
                            @endif
                        </div>
                        <p class="pd-price__note">Inclusive of all taxes</p>

                        @if ($highlights->isNotEmpty())
                            <ul class="pd-highlights">
                                @foreach ($highlights as $spec)
                                    <li>
                                        <span class="pd-highlights__label">{{ trim(str_replace('(M)', '', $spec['name'])) }}</span>
                                        <span class="pd-highlights__value">{{ $spec['value'] }}{{ $spec['code'] === 'water_resistance' ? ' m' : '' }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <div class="pd-actions">
                            @if ($whatsappUrl)
                                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="pd-btn pd-btn--whatsapp">
                                    <i class="bi bi-whatsapp" aria-hidden="true"></i> Enquire on WhatsApp
                                </a>
                            @endif
                            <a href="{{ $enquiryUrl }}" class="pd-btn {{ $whatsappUrl ? 'pd-btn--outline' : '' }}">
                                <i class="bi bi-envelope" aria-hidden="true"></i> Send an Enquiry
                            </a>
                            @if ($phone)
                                <a href="{{ \App\Models\CommonCms::telLink($phone) }}" class="pd-btn pd-btn--ghost">
                                    <i class="bi bi-telephone" aria-hidden="true"></i> Call {{ $phone }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===== Description + specifications ===== --}}
            <div class="pd-details">
                <ul class="nav pd-tabs" role="tablist">
                    @if ($plainDescription)
                        <li class="nav-item" role="presentation">
                            <button class="pd-tabs__btn active" id="pd-desc-tab" data-bs-toggle="tab" data-bs-target="#pd-desc" type="button" role="tab" aria-controls="pd-desc" aria-selected="true">Description</button>
                        </li>
                    @endif
                    <li class="nav-item" role="presentation">
                        <button class="pd-tabs__btn {{ $plainDescription ? '' : 'active' }}" id="pd-specs-tab" data-bs-toggle="tab" data-bs-target="#pd-specs" type="button" role="tab" aria-controls="pd-specs" aria-selected="{{ $plainDescription ? 'false' : 'true' }}">Specifications</button>
                    </li>
                </ul>

                <div class="tab-content">
                    @if ($plainDescription)
                        <div class="tab-pane fade show active pd-description" id="pd-desc" role="tabpanel" aria-labelledby="pd-desc-tab" tabindex="0">
                            {!! $product->description !!}
                        </div>
                    @endif

                    <div class="tab-pane fade {{ $plainDescription ? '' : 'show active' }}" id="pd-specs" role="tabpanel" aria-labelledby="pd-specs-tab" tabindex="0">
                        <dl class="pd-specs">
                            @if ($product->brand)
                                <div><dt>Brand</dt><dd>{{ $product->brand->title }}</dd></div>
                            @endif
                            <div><dt>Model</dt><dd>{{ $product->name }}</dd></div>
                            @if ($product->reference_number)
                                <div><dt>Reference</dt><dd>{{ $product->reference_number }}</dd></div>
                            @endif
                            <div><dt>Gender</dt><dd>{{ \App\Models\Product::GENDERS[$product->gender] ?? '-' }}</dd></div>
                            @foreach ($specs as $spec)
                                <div><dt>{{ $spec['name'] }}</dt><dd>{{ $spec['value'] }}</dd></div>
                            @endforeach
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== Related ===== --}}
    @if ($related->isNotEmpty())
        <section class="pd-related">
            <div class="container">
                <div class="pd-related__head">
                    <h2 class="pd-related__title">You May Also Like</h2>
                    <a href="{{ route('frontend.products.index') }}" class="pd-related__all">View all watches <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="row g-3 g-md-4">
                    @foreach ($related as $item)
                        <div class="col-lg-3 col-sm-6">
                            @include('frontend::products.card', ['product' => $item])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@push('js')
    @vite(['Modules/Frontend/resources/assets/js/products/show.js'])
@endpush
