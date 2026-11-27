@php
    $pageTitle = trim($__env->yieldPushContent('title')) ?: 'CMS Admin';

@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle }} - {{ config('app.name', 'Laravel') }}</title>
    <link rel="icon" href="{{ $faviconUrl }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <!-- Summernote CSS/JS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>

    <!-- Tagify CSS/JS -->
    <link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>

    @vite('Modules/Backend/resources/assets/js/app.js')
    @stack('vite')
    @stack('css')

</head>

<body>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div class="admin-brand">
                @if ($sidebarLogo = setting_file_url('admin_sidebar_logo'))
                    <img src="{{ $sidebarLogo }}" alt="{{ config('app.name', 'Laravel') }}" class="admin-brand-logo">
                @else
                    <span class="admin-brand-icon"><i class="bi bi-smartwatch"></i></span>
                    <div>
                        <div class="admin-brand-title">{{ config('app.name', 'Laravel') }}</div>
                    </div>
                @endif
            </div>

            @include('backend::layouts.sidebar')
        </aside>

        <main class="admin-main">
            <!-- Global Admin Header -->
            @include('backend::layouts.header')

            <div class="admin-content">
                @include('backend::layouts.toaster')

                @yield('content')
            </div>
        </main>
    </div>

    <!-- Global Modal Components -->
    @include('backend::components.ajax-modal')
    @include('backend::components.confirm-modal')
    @include('backend::components.image-preview-modal')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    @stack('js')
</body>

</html>
