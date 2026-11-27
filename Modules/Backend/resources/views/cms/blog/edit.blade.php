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
            <form action="{{ route('admin.blog_cms_update', ['id' => encrypt($cms->id)]) }}" method="post">
                @csrf

                <div class="row">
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
                        <label class="form-label ol-form-label" for="hero_category_title">{{ 'Hero Category Title (Popular Label)' }}</label>
                        <input type="text" class="form-control ol-form-control @error('hero_category_title') is-invalid @enderror"
                            name="hero_category_title" id="hero_category_title" placeholder="{{ 'e.g. Popular:' }}"
                            value="{{ old('hero_category_title', $cms->hero_category_title) }}">
                        @error('hero_category_title')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Displayed beside the category quick-filter tags under the search bar.</small>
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
