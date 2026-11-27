@extends('backend::layouts.admin')
@push('title', 'Create Blog')

@push('vite')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @vite(['Modules/Backend/resources/assets/js/blog/form.js'])
@endpush

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard.index') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.blog.index') }}">Blogs</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ 'Create Blog' }}</li>
            </ol>
            <h4 class="fw-bold mb-0" style="color: var(--admin-text); font-size: 22px;">
                {{ 'Add new Blog' }}
            </h4>
        </div>
        <a href="{{ route('admin.blog.index') }}" class="btn ol-btn-primary d-flex align-items-center cg-10px">
            <i class="bi bi-arrow-left"></i>
            <span>{{ 'Back' }}</span>
        </a>
    </div>

    <div class="row mb-5">
        <div class="col-lg-12">
            <div class="ol-card p-4">
                <div class="ol-card-body">
                    <form action="{{ route('admin.blog.store') }}" method="post" enctype="multipart/form-data" novalidate>
                        @csrf
                        <div class="cms-tab-nav mb-4" id="blog-tab" role="tablist">
                            <button class="nav-link active" id="blog-general-tab" data-bs-toggle="pill" data-bs-target="#blog-general" type="button" role="tab"
                                aria-controls="blog-general" aria-selected="true">
                                <span class="tab-icon"><i class="bi bi-file-earmark-text"></i></span>
                                <span>{{ 'General' }}</span>
                            </button>
                            <button class="nav-link" id="blog-seo-tab" data-bs-toggle="pill" data-bs-target="#blog-seo" type="button" role="tab"
                                aria-controls="blog-seo" aria-selected="false">
                                <span class="tab-icon"><i class="bi bi-search"></i></span>
                                <span>{{ 'SEO' }}</span>
                            </button>
                        </div>

                        <div class="tab-content w-100" id="blog-tabContent">
                        <div class="tab-pane fade show active" id="blog-general" role="tabpanel" aria-labelledby="blog-general-tab" tabindex="0">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="title" class="form-label ol-form-label">{{ 'Title' }} <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control ol-form-control" id="title"
                                    value="{{ old('title') }}" placeholder="{{ 'Enter blog title' }}">
                                @error('title')
                                    <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="blog_category_id"
                                    class="form-label ol-form-label">{{ 'Blog Category' }} <span
                                        class="text-danger">*</span></label>
                                <select class="form-control ol-select2" data-toggle="select2" name="blog_category_id"
                                    id="blog_category_id">
                                    <option value="">{{ 'Select a category' }}</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('blog_category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->title }}</option>
                                    @endforeach
                                </select>
                                @error('blog_category_id')
                                    <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="description" class="form-label ol-form-label">{{ 'Description' }}
                                    <span class="text-danger">*</span></label>
                                <textarea name="description" rows="4" class="form-control ol-form-control text_editor" id="description">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="thumbnail_image"
                                    class="form-label ol-form-label">{{ 'Thumbnail Image' }}</label>
                                @include('backend::components.upload-field', ['upload' => [
                                    'name' => 'thumbnail_image',
                                    'title' => 'Thumbnail Image',
                                    'types' => 'jpg,jpeg,png,webp',
                                    'maxKb' => 2048,
                                ]])
                                @error('thumbnail_image')
                                    <div class="text-danger mt-1 fs-12px d-block">{{ $message }}</div>
                                @enderror
                                <label for="thumbnail_image_alt" class="form-label ol-form-label mt-3">{{ 'Thumbnail Alt Text' }}</label>
                                <input type="text" name="thumbnail_image_alt" class="form-control ol-form-control" id="thumbnail_image_alt" value="{{ old('thumbnail_image_alt') }}" placeholder="{{ 'Enter thumbnail image alt text' }}">
                                @error('thumbnail_image_alt')
                                    <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="banner_image"
                                    class="form-label ol-form-label">{{ 'Banner Image' }}</label>
                                @include('backend::components.upload-field', ['upload' => [
                                    'name' => 'banner_image',
                                    'title' => 'Banner Image',
                                    'types' => 'jpg,jpeg,png,webp',
                                    'maxKb' => 2048,
                                ]])
                                @error('banner_image')
                                    <div class="text-danger mt-1 fs-12px d-block">{{ $message }}</div>
                                @enderror
                                <label for="banner_image_alt" class="form-label ol-form-label mt-3">{{ 'Banner Alt Text' }}</label>
                                <input type="text" name="banner_image_alt" class="form-control ol-form-control" id="banner_image_alt" value="{{ old('banner_image_alt') }}" placeholder="{{ 'Enter banner image alt text' }}">
                                @error('banner_image_alt')
                                    <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="author_name"
                                    class="form-label ol-form-label">{{ 'Author Name' }}</label>
                                <input type="text" name="author_name" class="form-control ol-form-control"
                                    id="author_name" value="{{ old('author_name') }}"
                                    placeholder="{{ 'Enter author name' }}">
                                @error('author_name')
                                    <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="author_image"
                                    class="form-label ol-form-label">{{ 'Author Image' }}</label>
                                @include('backend::components.upload-field', ['upload' => [
                                    'name' => 'author_image',
                                    'title' => 'Author Image',
                                    'types' => 'jpg,jpeg,png,webp',
                                    'maxKb' => 2048,
                                ]])
                                @error('author_image')
                                    <div class="text-danger mt-1 fs-12px d-block">{{ $message }}</div>
                                @enderror
                                <label for="author_image_alt" class="form-label ol-form-label mt-3">{{ 'Author Image Alt Text' }}</label>
                                <input type="text" name="author_image_alt" class="form-control ol-form-control" id="author_image_alt" value="{{ old('author_image_alt') }}" placeholder="{{ 'Enter author image alt text' }}">
                                @error('author_image_alt')
                                    <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="sort_order"
                                    class="form-label ol-form-label">{{ 'Sort Order' }}</label>
                                <input type="number" min="0" step="1" name="sort_order" class="form-control ol-form-control"
                                    id="sort_order" value="{{ old('sort_order') }}"
                                    placeholder="{{ 'Leave empty to add at the end' }}">
                                @error('sort_order')
                                    <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label ol-form-label">{{ 'Status' }}</label>
                                <div class="d-flex align-items-center mt-2">
                                    <label class="status-pill-toggle">
                                        <input type="checkbox" name="status" value="active" id="status" checked>
                                        <span class="status-pill-toggle__track"><span class="status-pill-toggle__text status-pill-toggle__text--on">Active</span><span class="status-pill-toggle__text status-pill-toggle__text--off">Inactive</span><span class="status-pill-toggle__knob"></span></span>
                                    </label>
                                </div>
                                @error('status')
                                    <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        </div>

                        <div class="tab-pane fade" id="blog-seo" role="tabpanel" aria-labelledby="blog-seo-tab" tabindex="0">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="meta_title"
                                    class="form-label ol-form-label">{{ 'Meta Title' }}</label>
                                <input type="text" name="meta_title" class="form-control ol-form-control"
                                    id="meta_title" value="{{ old('meta_title') }}"
                                    placeholder="{{ 'Enter meta title' }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="meta_keywords"
                                    class="form-label ol-form-label">{{ 'Meta Keywords' }}</label>
                                <input type="text" name="meta_keywords" class="form-control ol-form-control"
                                    id="meta_keywords" value="{{ old('meta_keywords') }}"
                                    placeholder="{{ 'Enter meta keywords' }}">
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="meta_description"
                                    class="form-label ol-form-label">{{ 'Meta Description' }}</label>
                                <textarea name="meta_description" rows="4" class="form-control ol-form-control" id="meta_description"
                                    placeholder="{{ 'Enter meta description' }}">{{ old('meta_description') }}</textarea>
                            </div>
                        </div>
                        </div>
                        </div>

                        <div class="mt-4 text-end">
                            <button type="submit" class="btn ol-btn-primary">{{ 'Submit' }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#thumbnail_image, #author_image').on('change', function() {
                const maxBytes = 2 * 1024 * 1024;
                if (this.files && this.files[0] && this.files[0].size > maxBytes) {
                    let errContainer = $(this).parent().find('.file-size-error');
                    if (!errContainer.length) {
                        errContainer = $(
                                '<div class="text-danger mt-1 fs-12px d-block file-size-error"></div>')
                            .appendTo($(this).parent());
                    }
                    errContainer.text('File size exceeds the 2MB limit. Please select a smaller file.');
                    $(this).addClass('is-invalid').val('');
                } else {
                    $(this).removeClass('is-invalid');
                    $(this).parent().find('.file-size-error').remove();
                }
            });

            $('#banner_image').on('change', function() {
                const maxBytes = 4 * 1024 * 1024;
                if (this.files && this.files[0] && this.files[0].size > maxBytes) {
                    let errContainer = $(this).parent().find('.file-size-error');
                    if (!errContainer.length) {
                        errContainer = $(
                                '<div class="text-danger mt-1 fs-12px d-block file-size-error"></div>')
                            .appendTo($(this).parent());
                    }
                    errContainer.text('File size exceeds the 4MB limit. Please select a smaller file.');
                    $(this).addClass('is-invalid').val('');
                } else {
                    $(this).removeClass('is-invalid');
                    $(this).parent().find('.file-size-error').remove();
                }
            });
        });
    </script>
@endpush
