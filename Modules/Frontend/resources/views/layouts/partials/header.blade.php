{{-- Site header: top bar (phone numbers + social icons) and main bar (logo, menu, button).
     Content: Admin → CMS Pages → Common ($commonCms from AppServiceProvider). --}}
@php
    $menu = [
        ['label' => 'Home', 'route' => 'frontend.home', 'active' => 'frontend.home'],
        ['label' => 'Watches', 'route' => 'frontend.products.index', 'active' => 'frontend.products.*'],
        ['label' => 'Blogs', 'route' => 'frontend.blogs.index', 'active' => 'frontend.blogs.*'],
        ['label' => 'Contact Us', 'route' => 'frontend.contact_us.index', 'active' => 'frontend.contact_us.*'],
    ];

    $phones = array_values(array_filter([$commonCms->contact_number, $commonCms->alternate_number]));
    $socialLinks = $commonCms->socialLinks();
    $logoUrl = $commonCms->header_logo_url;
    $buttonText = $commonCms->header_button_text;
    $buttonUrl = $commonCms->header_button_link ? url($commonCms->header_button_link) : null;
@endphp

<header class="site-header" id="siteHeader">
    {{-- ===== Top bar ===== --}}
    @if ($phones || $socialLinks)
        <div class="site-topbar">
            <div class="container d-flex align-items-center justify-content-between gap-3">
                <div class="site-topbar__contact">
                    @foreach ($phones as $phone)
                        <a href="{{ \App\Models\CommonCms::telLink($phone) }}" class="site-topbar__link">
                            @if ($loop->first)
                                <i class="bi bi-telephone" aria-hidden="true"></i>
                            @endif
                            <span>{{ $phone }}</span>
                        </a>
                        @unless ($loop->last)
                            <span class="site-topbar__sep" aria-hidden="true"></span>
                        @endunless
                    @endforeach
                </div>

                @if ($socialLinks)
                    <ul class="site-topbar__social" aria-label="Social media">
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
        </div>
    @endif

    {{-- ===== Main bar ===== --}}
    <nav class="site-navbar navbar navbar-expand-lg" aria-label="Main navigation">
        <div class="container site-navbar__inner">
            <a class="site-navbar__brand" href="{{ route('frontend.home') }}">
                @if ($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $commonCms->header_logo_alt ?: config('app.name') }}" class="site-navbar__logo">
                @else
                    <i class="bi bi-smartwatch" aria-hidden="true"></i>
                    <span>{{ config('app.name') }}</span>
                @endif
            </a>

            <button class="site-navbar__toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu"
                aria-controls="mainMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span></span><span></span><span></span>
            </button>

            <div class="collapse navbar-collapse site-navbar__collapse" id="mainMenu">
                <ul class="site-navbar__menu">
                    @foreach ($menu as $item)
                        @php $isActive = request()->routeIs($item['active']); @endphp
                        <li>
                            <a href="{{ route($item['route']) }}" class="site-navbar__link {{ $isActive ? 'active' : '' }}"
                                @if ($isActive) aria-current="page" @endif>
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                @if ($buttonText && $buttonUrl)
                    <div class="site-navbar__action">
                        <a href="{{ $buttonUrl }}" class="site-navbar__btn">{{ $buttonText }}</a>
                    </div>
                @endif
            </div>
        </div>
    </nav>
</header>
