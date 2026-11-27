@extends('backend::layouts.admin')

@push('title', 'Home Page CMS')

@php
    // Open the tab holding the first validation error
    $firstError = array_key_first($errors->getMessages()) ?? '';
    $activeTab = match (true) {
        str_starts_with($firstError, 'hero_slides') => 'hero',
        str_starts_with($firstError, 'statistics') => 'statistics',
        str_starts_with($firstError, 'shop_') => 'shop',
        str_starts_with($firstError, 'meta_') => 'seo',
        $firstError !== '' => 'titles',
        default => 'hero',
    };
    $tabs = [
        'hero' => ['icon' => 'bi-images', 'label' => 'Hero Slider'],
        'titles' => ['icon' => 'bi-type-h1', 'label' => 'Section Titles'],
        'statistics' => ['icon' => 'bi-bar-chart', 'label' => 'Statistics'],
        'shop' => ['icon' => 'bi-shop', 'label' => 'Shop'],
        'seo' => ['icon' => 'bi-search', 'label' => 'SEO'],
    ];
@endphp

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard.index') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">CMS Pages</li>
            </ol>
            <h4 class="fw-bold mb-0" style="color: var(--admin-text); font-size: 22px;">{{ 'Home Page CMS' }}</h4>
        </div>
    </div>

    <div class="ol-card p-4">
        <div class="ol-card-body">
            <form action="{{ route('admin.home_cms_update', ['id' => encrypt($cms->id)]) }}" method="post" enctype="multipart/form-data" novalidate>
                @csrf
                <div class="cms-tab-nav mb-4" id="home-cms-tab" role="tablist">
                    @foreach ($tabs as $key => $tab)
                        <button class="nav-link {{ $activeTab === $key ? 'active' : '' }}" id="home-{{ $key }}-tab" data-bs-toggle="pill" data-bs-target="#home-{{ $key }}" type="button" role="tab"
                            aria-controls="home-{{ $key }}" aria-selected="{{ $activeTab === $key ? 'true' : 'false' }}">
                            <span class="tab-icon"><i class="bi {{ $tab['icon'] }}"></i></span>
                            <span>{{ $tab['label'] }}</span>
                        </button>
                    @endforeach
                </div>

                <div class="tab-content w-100">
                    <div class="tab-pane fade {{ $activeTab === 'hero' ? 'show active' : '' }}" id="home-hero" role="tabpanel" aria-labelledby="home-hero-tab" tabindex="0">
                        @include('backend::cms.home.hero')
                    </div>
                    <div class="tab-pane fade {{ $activeTab === 'titles' ? 'show active' : '' }}" id="home-titles" role="tabpanel" aria-labelledby="home-titles-tab" tabindex="0">
                        @include('backend::cms.home.titles')
                    </div>
                    <div class="tab-pane fade {{ $activeTab === 'statistics' ? 'show active' : '' }}" id="home-statistics" role="tabpanel" aria-labelledby="home-statistics-tab" tabindex="0">
                        @include('backend::cms.home.statistics')
                    </div>
                    <div class="tab-pane fade {{ $activeTab === 'shop' ? 'show active' : '' }}" id="home-shop" role="tabpanel" aria-labelledby="home-shop-tab" tabindex="0">
                        @include('backend::cms.home.shop')
                    </div>
                    <div class="tab-pane fade {{ $activeTab === 'seo' ? 'show active' : '' }}" id="home-seo" role="tabpanel" aria-labelledby="home-seo-tab" tabindex="0">
                        @include('backend::cms.partials.seo')
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn ol-btn-primary">
                        <i class="bi bi-check2 me-1"></i> {{ 'Save Changes' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('js')
    @vite(['Modules/Backend/resources/assets/js/cms/home.js'])
@endpush
