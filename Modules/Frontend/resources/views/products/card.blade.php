{{-- Product card: image, brand, name, price, "Enquire on WhatsApp" (or contact enquiry when no number is set). --}}
@php
    $title = trim(($product->brand->title ?? '') . ' ' . $product->name);
    $productUrl = route('frontend.products.show', $product->slug);
    $enquiryUrl = route('frontend.contact_us.index', ['product' => $product->slug]);
    $whatsappUrl = whatsapp_buy_now_url($title . ($product->reference_number ? ' (Ref: ' . $product->reference_number . ')' : ''), $productUrl);
@endphp
<article class="product-card">
    <div class="product-card__media">
        @if ($product->has_offer)
            <span class="product-card__badge product-card__badge--offer">-{{ round((1 - $product->offer_price / $product->price) * 100) }}%</span>
        @elseif ($product->is_featured)
            <span class="product-card__badge">Featured</span>
        @endif
        @if ($product->stock_status === 'out_of_stock')
            <span class="product-card__badge product-card__badge--muted product-card__badge--right">Sold Out</span>
        @endif

        <a href="{{ $productUrl }}" class="product-card__media-link" tabindex="-1" aria-hidden="true">
            <img src="{{ $product->thumbnail_image ? getImage($product->thumbnail_image) : asset('assets/images/default/no-image.png') }}"
                alt="{{ $product->thumbnail_image_alt ?: $title }}" loading="lazy">
        </a>
    </div>

    <div class="product-card__body">
        @if ($product->brand)
            <span class="product-card__brand">{{ $product->brand->title }}</span>
        @endif
        <h3 class="product-card__name">
            <a href="{{ $productUrl }}">{{ $product->name }}</a>
        </h3>
        @if ($product->reference_number)
            <span class="product-card__ref">Ref. {{ $product->reference_number }}</span>
        @endif

        <div class="product-card__price">
            <span class="product-card__price-now">{{ currency($product->final_price) }}</span>
            @if ($product->has_offer)
                <del class="product-card__price-was">{{ currency($product->price) }}</del>
            @endif
        </div>

        @if ($whatsappUrl)
            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="product-card__btn product-card__btn--whatsapp">
                <i class="bi bi-whatsapp" aria-hidden="true"></i>
                <span>Enquire on WhatsApp</span>
            </a>
        @else
            <a href="{{ $enquiryUrl }}" class="product-card__btn">
                <i class="bi bi-chat-dots" aria-hidden="true"></i>
                <span>Enquire Now</span>
            </a>
        @endif
    </div>
</article>
