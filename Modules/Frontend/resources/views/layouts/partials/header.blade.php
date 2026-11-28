{{-- Site header: floating "pill" bar. Logo | menu | social icons | Call us (dropdown of phone numbers).
     Mobile (< 1024px): logo, phone button (same dropdown) and a hamburger that opens a full-screen drawer.
     Content: Admin → CMS Pages → Common ($commonCms from AppServiceProvider). Behaviour: assets/js/app.js. --}}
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
    $callText = $commonCms->header_button_text ?: 'Call Us';

    // Outline (stroke) icons, drawn on a 24×24 grid
    $socialIcons = [
        'facebook' => '<path d="M15 3h-2.5A3.5 3.5 0 0 0 9 6.5V10H6.5v3.5H9V21h3.5v-7.5H15l.5-3.5h-3V7a1 1 0 0 1 1-1H15z"/>',
        'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".6" fill="currentColor"/>',
        'youtube' => '<rect x="2.5" y="5" width="19" height="14" rx="4"/><path d="m10 9 5 3-5 3z"/>',
        'twitter' => '<path d="M4 4l16 16M20 4 4 20"/>',
        'linkedin' => '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 10v7M8 7v.01M12 17v-4a2 2 0 0 1 4 0v4M12 10v7"/>',
    ];
    $phoneIcon = '<path d="M5 4h3.5l1.5 4.5-2 1.5a11 11 0 0 0 6 6l1.5-2 4.5 1.5V19a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>';
    $svg = fn ($paths, $size = 18) => '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths . '</svg>';
@endphp

<header class="sm-header" id="siteHeader">
    <div class="sm-header__bar">
        {{-- Logo --}}
        <a class="sm-header__logo" href="{{ route('frontend.home') }}" aria-label="{{ config('app.name') }} home">
            @if ($logoUrl)
                <img src="{{ $logoUrl }}" alt="{{ $commonCms->header_logo_alt ?: config('app.name') }}" height="46">
            @else
                <span class="sm-header__logo-text">{{ config('app.name') }}</span>
            @endif
        </a>

        {{-- Main navigation (desktop) --}}
        <nav class="sm-header__nav" aria-label="Main navigation">
            <ul>
                @foreach ($menu as $item)
                    @php $isActive = request()->routeIs($item['active']); @endphp
                    <li>
                        <a href="{{ route($item['route']) }}" class="sm-header__link {{ $isActive ? 'is-active' : '' }}"
                            @if ($isActive) aria-current="page" @endif>{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="sm-header__end">
            {{-- Social icons (desktop) --}}
            @if ($socialLinks)
                <ul class="sm-header__social" aria-label="Social media">
                    @foreach ($socialLinks as $social)
                        <li>
                            <a href="{{ $social['link'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['name'] }}">
                                {!! $svg($socialIcons[$social['key']] ?? $socialIcons['instagram']) !!}
                            </a>
                        </li>
                    @endforeach
                </ul>
                <span class="sm-header__divider" aria-hidden="true"></span>
            @endif

            {{-- Call us: button (desktop) / icon (mobile) + numbers dropdown --}}
            @if ($phones)
                <div class="sm-call" data-call>
                    <button type="button" class="sm-call__btn" aria-haspopup="true" aria-expanded="false" aria-controls="callMenu" data-call-toggle>
                        {!! $svg($phoneIcon) !!}
                        <span>{{ $callText }}</span>
                        {!! $svg('<path d="m6 9 6 6 6-6"/>', 16) !!}
                    </button>
                    <button type="button" class="sm-header__icon-btn sm-call__icon" aria-haspopup="true" aria-expanded="false" aria-controls="callMenu"
                        aria-label="{{ $callText }}" data-call-toggle>
                        {!! $svg($phoneIcon, 20) !!}
                    </button>

                    <div class="sm-call__menu" id="callMenu" hidden>
                        <p class="sm-call__heading">Talk to us</p>
                        @foreach ($phones as $phone)
                            <a href="{{ \App\Models\CommonCms::telLink($phone) }}" class="sm-call__item">
                                <span class="sm-call__dot">{!! $svg($phoneIcon, 16) !!}</span>
                                <span>{{ $phone }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Hamburger (mobile) --}}
            <button type="button" class="sm-header__icon-btn sm-header__burger" aria-label="Open menu" aria-expanded="false" aria-controls="mobileDrawer" data-drawer-open>
                {!! $svg('<path d="M4 7h16M4 12h16M4 17h16"/>', 22) !!}
            </button>
        </div>
    </div>

    {{-- Mobile drawer --}}
    <div class="sm-drawer" id="mobileDrawer" role="dialog" aria-modal="true" aria-label="Menu" hidden>
        <div class="sm-drawer__top">
            <a class="sm-drawer__logo" href="{{ route('frontend.home') }}" aria-label="{{ config('app.name') }} home">
                @if ($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $commonCms->header_logo_alt ?: config('app.name') }}" height="40">
                @else
                    {{ config('app.name') }}
                @endif
            </a>
            <button type="button" class="sm-drawer__close" aria-label="Close menu" data-drawer-close>
                {!! $svg('<path d="M6 6l12 12M18 6 6 18"/>', 24) !!}
            </button>
        </div>

        <nav class="sm-drawer__nav" aria-label="Main navigation">
            <ul>
                @foreach ($menu as $item)
                    @php $isActive = request()->routeIs($item['active']); @endphp
                    <li>
                        <a href="{{ route($item['route']) }}" class="{{ $isActive ? 'is-active' : '' }}" @if ($isActive) aria-current="page" @endif>{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="sm-drawer__bottom">
            @if ($phones)
                <p class="sm-drawer__heading">Talk to us</p>
                @foreach ($phones as $phone)
                    <a href="{{ \App\Models\CommonCms::telLink($phone) }}" class="sm-drawer__phone">
                        {!! $svg($phoneIcon, 18) !!} <span>{{ $phone }}</span>
                    </a>
                @endforeach
            @endif
            @if ($socialLinks)
                <ul class="sm-drawer__social" aria-label="Social media">
                    @foreach ($socialLinks as $social)
                        <li>
                            <a href="{{ $social['link'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['name'] }}">
                                {!! $svg($socialIcons[$social['key']] ?? $socialIcons['instagram'], 20) !!}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</header>
