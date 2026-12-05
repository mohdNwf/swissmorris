{{-- Site footer (dark green). Content: Admin → CMS Pages → Common, plus brands, latest products
     and legal documents ($commonCms, $footerBrands, $footerProducts, $footerLegal from AppServiceProvider).
     Columns: 4 across (lg+), 2×2 (md), about + brands|watches + contact (sm), one column (xs). --}}
@php
    $phone = $commonCms->footer_phone ?: $commonCms->contact_number;
    $email = $commonCms->footer_email;
    $socialLinks = $commonCms->socialLinks();
    $logoUrl = $commonCms->footer_logo_url;
@endphp

<footer class="site-footer">
    <div class="site-footer__main">
        <div class="container">
            {{-- Narrower side gutter on phones: g-5's -24px row margins would stick out past the
                 container's 12px padding and make the page scroll sideways --}}
            <div class="row gx-4 gx-sm-5 gy-5">
                {{-- Brand / about --}}
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('frontend.home') }}" class="site-footer__brand">
                        @if ($logoUrl)
                            <img src="{{ $logoUrl }}" alt="{{ $commonCms->footer_logo_alt ?: config('app.name') }}" class="site-footer__logo">
                        @endif
                    </a>

                    @if ($commonCms->footer_description)
                        <p class="site-footer__about">{{ $commonCms->footer_description }}</p>
                    @endif

                    @if ($socialLinks)
                        <ul class="site-footer__social" aria-label="Social media">
                            @foreach ($socialLinks as $social)
                                <li>
                                    <a href="{{ $social['link'] }}" target="_blank" rel="noopener noreferrer"
                                        aria-label="{{ $social['name'] }}" title="{{ $social['name'] }}">
                                        @if ($social['image'])
                                            <img src="{{ $social['image'] }}" alt="{{ $social['alt'] }}" width="16" height="16">
                                        @else
                                            <i class="{{ $social['icon'] }}" aria-hidden="true"></i>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                {{-- Brands --}}
                @if ($footerBrands->isNotEmpty())
                    <div class="col-lg-2 col-sm-6">
                        <h2 class="site-footer__title">{{ $commonCms->brand_title ?: 'Brands' }}</h2>
                        <ul class="site-footer__list site-footer__list--split">
                            @foreach ($footerBrands as $brand)
                                <li><a href="{{ route('frontend.products.index', ['brand' => [$brand->slug]]) }}">{{ $brand->title }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Latest products --}}
                @if ($footerProducts->isNotEmpty())
                    <div class="col-lg-3 col-sm-6">
                        <h2 class="site-footer__title">{{ $commonCms->latest_product_title ?: 'Latest Watches' }}</h2>
                        <ul class="site-footer__products">
                            @foreach ($footerProducts as $product)
                                <li>
                                    <a href="{{ route('frontend.products.show', $product->slug) }}">
                                        <span class="site-footer__product-thumb">
                                            <img src="{{ $product->thumbnail_image ? getImage($product->thumbnail_image) : asset('assets/images/default/no-image.png') }}"
                                                alt="{{ $product->thumbnail_image_alt ?: $product->name }}" loading="lazy">
                                        </span>
                                        <span class="site-footer__product-body">
                                            @if ($product->brand)
                                                <span class="site-footer__product-brand">{{ $product->brand->title }}</span>
                                            @endif
                                            <span class="site-footer__product-name">{{ $product->name }}</span>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Contact + legal --}}
                <div class="col-lg-3 col-md-6">
                    <h2 class="site-footer__title">{{ $commonCms->footer_contact_title ?: 'Get in Touch' }}</h2>
                    <ul class="site-footer__contact">
                        @if ($phone)
                            <li>
                                <i class="bi bi-telephone" aria-hidden="true"></i>
                                <a href="{{ \App\Models\CommonCms::telLink($phone) }}">{{ $phone }}</a>
                            </li>
                        @endif
                        @if ($email)
                            <li>
                                <i class="bi bi-envelope" aria-hidden="true"></i>
                                <a href="mailto:{{ $email }}">{{ $email }}</a>
                            </li>
                        @endif
                    </ul>

                    @if ($footerLegal->isNotEmpty())
                        <h2 class="site-footer__title site-footer__title--sm">{{ $commonCms->footer_legal_title ?: 'Policies' }}</h2>
                        <ul class="site-footer__list">
                            @foreach ($footerLegal as $doc)
                                <li><a href="{{ route('frontend.legal.details', $doc->slug) }}">{{ $doc->title }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom bar --}}
    <div class="site-footer__bottom">
        <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
            <span>&copy; {{ date('Y') }} {{ $commonCms->copyright_text ?: config('app.name') . '. All rights reserved.' }}</span>
            @if ($footerLegal->isNotEmpty())
                <ul class="site-footer__bottom-links">
                    @foreach ($footerLegal->take(3) as $doc)
                        <li><a href="{{ route('frontend.legal.details', $doc->slug) }}">{{ $doc->title }}</a></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</footer>
