{{-- Shared create / edit brand form. Pass $brand when editing. --}}
@php
    $isEdit = isset($brand);
    $isActive = old('_token') ? (bool) old('status') : (! $isEdit || $brand->status == 'active');
@endphp

<form action="{{ $isEdit ? route('admin.brand.update', $brand->id) : route('admin.brand.store') }}" method="post" enctype="multipart/form-data" novalidate>
    @csrf
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="title" class="form-label ol-form-label">{{ 'Title' }} <span class="text-danger">*</span></label>
            <input type="text" name="title" id="title" class="form-control ol-form-control @error('title') is-invalid @enderror"
                value="{{ old('title', $isEdit ? $brand->title : '') }}" placeholder="{{ 'Enter brand title' }}">
            @error('title')
                <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="slug" class="form-label ol-form-label">{{ 'Slug' }}</label>
            <input type="text" name="slug" id="slug" class="form-control ol-form-control @error('slug') is-invalid @enderror"
                value="{{ old('slug', $isEdit ? $brand->slug : '') }}" placeholder="{{ 'Leave empty to generate from the title' }}"
                data-touched="{{ $isEdit || old('slug') ? '1' : '' }}">
            @error('slug')
                <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="image" class="form-label ol-form-label">{{ 'Image' }}</label>
            @include('backend::components.upload-field', ['upload' => [
                'name' => 'image',
                'path' => $isEdit ? $brand->image : null,
                'title' => 'Brand Image',
                'types' => 'jpg,jpeg,png,webp,svg',
                'maxKb' => 2048,
                'hint' => 'Brand logo, transparent background recommended',
            ]])
            @error('image')
                <div class="text-danger mt-1 fs-12px d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="image_alt" class="form-label ol-form-label">{{ 'Image Alt Text' }}</label>
            <input type="text" name="image_alt" id="image_alt" class="form-control ol-form-control @error('image_alt') is-invalid @enderror"
                value="{{ old('image_alt', $isEdit ? $brand->image_alt : '') }}" placeholder="{{ 'Enter image alt text' }}">
            @error('image_alt')
                <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="sort_order" class="form-label ol-form-label">{{ 'Sort Order' }}</label>
            <input type="number" min="0" step="1" name="sort_order" id="sort_order" class="form-control ol-form-control @error('sort_order') is-invalid @enderror"
                value="{{ old('sort_order', $isEdit ? $brand->sort_order : '') }}" placeholder="{{ 'Leave empty to add at the end' }}">
            @error('sort_order')
                <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label ol-form-label">{{ 'Status' }}</label>
            <div class="d-flex align-items-center mt-2">
                <label class="status-pill-toggle">
                    <input type="checkbox" name="status" value="active" id="status" {{ $isActive ? 'checked' : '' }}>
                    <span class="status-pill-toggle__track"><span class="status-pill-toggle__text status-pill-toggle__text--on">Active</span><span class="status-pill-toggle__text status-pill-toggle__text--off">Inactive</span><span class="status-pill-toggle__knob"></span></span>
                </label>
            </div>
        </div>
    </div>

    <div class="mt-4 text-end">
        <button type="submit" class="btn ol-btn-primary">{{ $isEdit ? 'Update' : 'Submit' }}</button>
    </div>
</form>

@push('js')
    <script>
        // Fill the slug from the title until the admin edits the slug themselves
        $(function () {
            const $slug = $('#slug');
            const toSlug = (v) => v.toString().toLowerCase().trim()
                .replace(/[^a-z0-9\s-]/g, '').replace(/[\s_-]+/g, '-').replace(/^-+|-+$/g, '');

            $slug.on('input', function () { $slug.data('touched', this.value !== '' ? '1' : ''); });
            $('#title').on('input', function () {
                if (!$slug.data('touched')) $slug.val(toSlug(this.value));
            });
        });
    </script>
@endpush
