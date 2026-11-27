{{-- Shared create / edit testimonial form. Pass $testimonial when editing. --}}
@php
    $isEdit = isset($testimonial);
    $rating = (int) old('rating', $isEdit ? $testimonial->rating : 5);
    $isActive = old('_token') ? (bool) old('status') : (! $isEdit || $testimonial->status == 'active');
@endphp

<form action="{{ $isEdit ? route('admin.testimonial.update', $testimonial->id) : route('admin.testimonial.store') }}" method="post" enctype="multipart/form-data" novalidate>
    @csrf
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="name" class="form-label ol-form-label">{{ 'Customer Name' }} <span class="text-danger">*</span></label>
            <input type="text" name="name" id="name" class="form-control ol-form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $isEdit ? $testimonial->name : '') }}" placeholder="{{ 'Enter customer name' }}">
            @error('name')
                <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="designation" class="form-label ol-form-label">{{ 'Designation / Location' }}</label>
            <input type="text" name="designation" id="designation" class="form-control ol-form-control @error('designation') is-invalid @enderror"
                value="{{ old('designation', $isEdit ? $testimonial->designation : '') }}" placeholder="{{ 'e.g. Watch Collector, Dubai' }}">
            @error('designation')
                <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="image" class="form-label ol-form-label">{{ 'Customer Photo' }}</label>
            @include('backend::components.upload-field', ['upload' => [
                'name' => 'image',
                'path' => $isEdit ? $testimonial->image : null,
                'title' => 'Customer Photo',
                'types' => 'jpg,jpeg,png,webp',
                'maxKb' => 2048,
                'hint' => 'Recommended: square, 120 × 120 px',
            ]])
            @error('image')
                <div class="text-danger mt-1 fs-12px d-block">{{ $message }}</div>
            @enderror
            <label for="image_alt" class="form-label ol-form-label mt-3">{{ 'Photo Alt Text' }}</label>
            <input type="text" name="image_alt" id="image_alt" class="form-control ol-form-control"
                value="{{ old('image_alt', $isEdit ? $testimonial->image_alt : '') }}" placeholder="{{ 'Enter photo alt text' }}">
            @error('image_alt')
                <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="rating" class="form-label ol-form-label">{{ 'Rating' }} <span class="text-danger">*</span></label>
            <select class="form-select ol-form-control @error('rating') is-invalid @enderror" name="rating" id="rating">
                @for ($star = 5; $star >= 1; $star--)
                    <option value="{{ $star }}" {{ $rating === $star ? 'selected' : '' }}>
                        {{ $star }} {{ $star === 1 ? 'Star' : 'Stars' }} ({{ str_repeat('★', $star) . str_repeat('☆', 5 - $star) }})
                    </option>
                @endfor
            </select>
            @error('rating')
                <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
            @enderror

            <label class="form-label ol-form-label mt-3">{{ 'Status' }}</label>
            <div class="d-flex align-items-center mt-2">
                <label class="status-pill-toggle">
                    <input type="checkbox" name="status" value="active" id="status" {{ $isActive ? 'checked' : '' }}>
                    <span class="status-pill-toggle__track"><span class="status-pill-toggle__text status-pill-toggle__text--on">Active</span><span class="status-pill-toggle__text status-pill-toggle__text--off">Inactive</span><span class="status-pill-toggle__knob"></span></span>
                </label>
            </div>
        </div>

        <div class="col-md-12 mb-3">
            <label for="feedback" class="form-label ol-form-label">{{ 'Feedback' }} <span class="text-danger">*</span></label>
            <textarea name="feedback" rows="4" id="feedback" class="form-control ol-form-control summernote @error('feedback') is-invalid @enderror"
                placeholder="{{ 'Enter testimonial feedback' }}">{{ old('feedback', $isEdit ? $testimonial->feedback : '') }}</textarea>
            @error('feedback')
                <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mt-4 text-end">
        <button type="submit" class="btn ol-btn-primary">{{ $isEdit ? 'Update' : 'Submit' }}</button>
    </div>
</form>
