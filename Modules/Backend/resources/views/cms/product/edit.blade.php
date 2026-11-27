@extends('backend::layouts.admin')

@push('title', 'Product CMS')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard.index') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">CMS Pages</li>
            </ol>
            <h4 class="fw-bold mb-0" style="color: var(--admin-text); font-size: 22px;">{{ 'Product CMS' }}</h4>
        </div>
    </div>

    <div class="ol-card p-4">
        <div class="ol-card-body">
            <form action="{{ route('admin.product_cms_update', ['id' => encrypt($cms->id)]) }}" method="post" enctype="multipart/form-data" novalidate>
                @csrf

                <div class="card shadow-sm">
                    <div class="card-header fw-bold d-flex align-items-center gap-2">
                        <i class="bi bi-image"></i>
                        <span>{{ 'Banner' }}</span>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label ol-form-label" for="banner_image">{{ 'Banner Image' }}</label>
                                @include('backend::components.upload-field', ['upload' => [
                                    'name' => 'banner_image',
                                    'path' => $cms->banner_image,
                                    'title' => 'Banner Image',
                                    'types' => 'jpg,jpeg,png,webp',
                                    'maxKb' => 4096,
                                    'hint' => 'Recommended: 1920 × 400 px',
                                ]])
                                @error('banner_image')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label ol-form-label" for="banner_title">{{ 'Banner Title' }}</label>
                                <input type="text" name="banner_title" id="banner_title"
                                    class="form-control ol-form-control @error('banner_title') is-invalid @enderror"
                                    value="{{ old('banner_title', $cms->banner_title) }}" placeholder="{{ 'e.g. Luxury Watches' }}">
                                @error('banner_title')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror

                                <label class="form-label ol-form-label mt-3" for="banner_image_alt">{{ 'Banner Image Alt Text' }}</label>
                                <input type="text" name="banner_image_alt" id="banner_image_alt"
                                    class="form-control ol-form-control @error('banner_image_alt') is-invalid @enderror"
                                    value="{{ old('banner_image_alt', $cms->banner_image_alt) }}" placeholder="{{ 'Enter banner image alt text' }}">
                                @error('banner_image_alt')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                @include('backend::cms.partials.seo')

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn ol-btn-primary">
                        <i class="bi bi-check2 me-1"></i> {{ 'Save Changes' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
