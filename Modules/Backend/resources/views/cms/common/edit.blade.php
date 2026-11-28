@extends('backend::layouts.admin')

@push('title', 'Common CMS')

@php
    // Open the tab holding the first validation error
    $firstError = array_key_first($errors->getMessages()) ?? '';
    $activeTab = match (true) {
        str_starts_with($firstError, 'footer_') || in_array($firstError, ['brand_title', 'latest_product_title', 'copyright_text'], true) => 'footer',
        (bool) preg_match('/^(' . implode('|', array_keys(\App\Models\CommonCms::SOCIAL_PLATFORMS)) . ')_/', $firstError) => 'social',
        default => 'header',
    };
    $tabs = [
        'header' => ['icon' => 'bi-layout-text-window-reverse', 'label' => 'Header'],
        'footer' => ['icon' => 'bi-layout-text-window', 'label' => 'Footer'],
        'social' => ['icon' => 'bi-share', 'label' => 'Social Media'],
    ];
@endphp

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard.index') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">CMS Pages</li>
            </ol>
            <h4 class="fw-bold mb-0" style="color: var(--admin-text); font-size: 22px;">{{ 'Common CMS' }}</h4>
        </div>
    </div>

    <div class="ol-card p-4">
        <div class="ol-card-body">
            <form action="{{ route('admin.common_cms_update', ['id' => encrypt($cms->id)]) }}" method="post" enctype="multipart/form-data" novalidate>
                @csrf
                <div class="cms-tab-nav mb-4" id="common-cms-tab" role="tablist">
                    @foreach ($tabs as $key => $tab)
                        <button class="nav-link {{ $activeTab === $key ? 'active' : '' }}" id="common-{{ $key }}-tab" data-bs-toggle="pill" data-bs-target="#common-{{ $key }}" type="button" role="tab"
                            aria-controls="common-{{ $key }}" aria-selected="{{ $activeTab === $key ? 'true' : 'false' }}">
                            <span class="tab-icon"><i class="bi {{ $tab['icon'] }}"></i></span>
                            <span>{{ $tab['label'] }}</span>
                        </button>
                    @endforeach
                </div>

                <div class="tab-content w-100">
                    <div class="tab-pane fade {{ $activeTab === 'header' ? 'show active' : '' }}" id="common-header" role="tabpanel" aria-labelledby="common-header-tab" tabindex="0">
                        @include('backend::cms.common.header')
                    </div>
                    <div class="tab-pane fade {{ $activeTab === 'footer' ? 'show active' : '' }}" id="common-footer" role="tabpanel" aria-labelledby="common-footer-tab" tabindex="0">
                        @include('backend::cms.common.footer')
                    </div>
                    <div class="tab-pane fade {{ $activeTab === 'social' ? 'show active' : '' }}" id="common-social" role="tabpanel" aria-labelledby="common-social-tab" tabindex="0">
                        @include('backend::cms.common.social_media')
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
