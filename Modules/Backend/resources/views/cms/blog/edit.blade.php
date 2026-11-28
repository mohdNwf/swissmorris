@extends('backend::layouts.admin')

@push('title', 'Blog CMS')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard.index') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">CMS Pages</li>
            </ol>
            <h4 class="fw-bold mb-0" style="color: var(--admin-text); font-size: 22px;">{{ 'Blog CMS' }}</h4>
        </div>
    </div>

    <!-- Start Admin area -->
    <div class="ol-card p-4">
        <div class="ol-card-body">
            <form action="{{ route('admin.blog_cms_update', ['id' => encrypt($cms->id)]) }}" method="post" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label ol-form-label" for="hero_banner_image">{{ 'Hero Banner Image' }}</label>
                        @include('backend::components.upload-field', ['upload' => [
                            'name' => 'hero_banner_image',
                            'path' => $cms->hero_banner_image,
                            'title' => 'Hero Banner Image',
                            'types' => 'jpg,jpeg,png,webp',
                            'maxKb' => 4096,
                            'hint' => 'Background of the blog hero. Recommended: 1920 × 500 px',
                        ]])
                        @error('hero_banner_image')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label ol-form-label" for="hero_banner_image_alt">{{ 'Hero Banner Alt Text' }}</label>
                        <input type="text" class="form-control ol-form-control @error('hero_banner_image_alt') is-invalid @enderror"
                            name="hero_banner_image_alt" id="hero_banner_image_alt" placeholder="{{ 'Describe the banner image' }}"
                            value="{{ old('hero_banner_image_alt', $cms->hero_banner_image_alt) }}">
                        @error('hero_banner_image_alt')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Without a banner image, the hero uses the light green background.</small>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label ol-form-label" for="hero_title">{{ 'Hero Title' }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control ol-form-control @error('hero_title') is-invalid @enderror"
                            name="hero_title" id="hero_title" placeholder="{{ 'e.g. Stories from the World of Watches' }}"
                            value="{{ old('hero_title', $cms->hero_title) }}" required>
                        @error('hero_title')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label ol-form-label" for="hero_description">{{ 'Hero Description' }}</label>
                        <textarea rows="3" name="hero_description" id="hero_description"
                            class="form-control ol-form-control summernote @error('hero_description') is-invalid @enderror"
                            placeholder="{{ 'Enter hero description...' }}">{{ old('hero_description', $cms->hero_description) }}</textarea>
                        @error('hero_description')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label ol-form-label" for="blogs_title">{{ 'Blogs Title' }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control ol-form-control @error('blogs_title') is-invalid @enderror"
                            name="blogs_title" id="blogs_title" placeholder="{{ 'e.g. Explore Topics' }}"
                            value="{{ old('blogs_title', $cms->blogs_title) }}" required>
                        @error('blogs_title')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Title shown above the topic filter tabs and blog cards grid.</small>
                    </div>
                </div>

                @include('backend::cms.partials.seo')

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn ol-btn-primary px-4 py-2">
                        <span>{{ 'Update Blog CMS' }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
