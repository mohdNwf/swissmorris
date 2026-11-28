<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <link rel="icon" href="{{ $faviconUrl }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>@yield('meta_title', config('app.name'))</title>
    <meta name="description" content="@yield('meta_description')">
    <meta name="keywords" content="@yield('meta_keywords', '')">
    @php
        $canonical = View::yieldContent('meta_canonical', request()->url());
    @endphp
    <link rel="canonical" href="{{ $canonical }}">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:title" content="@yield('meta_title', config('app.name'))">
    <meta property="og:description" content="@yield('meta_description')">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,500&display=swap" rel="stylesheet" />

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @stack('style')
    <!-- JQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    {{-- Vite Assets --}}
    @vite('Modules/Frontend/resources/assets/js/app.js')
    @stack('vite')

    {{-- Head scripts from Admin → Settings → SEO & Scripts (trusted admin input, printed as-is) --}}
    {!! get_setting('script_header') !!}
</head>

<body class="@yield('body_class')">
    {{-- Body scripts from Admin → Settings → SEO & Scripts --}}
    {!! get_setting('script_body') !!}

    @include('frontend::layouts.partials.toaster')

    @include('frontend::layouts.partials.header')

    <main class="site-main">
        @yield('content')
    </main>

    @include('frontend::layouts.partials.footer')

    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('js')
</body>

</html>
