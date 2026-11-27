{{-- Create / edit form, loaded into the global #ajaxModal from the blog category listing. --}}
@php
    $isEdit = isset($category);
@endphp
<form action="{{ $isEdit ? route('admin.blog-category.update', $category->id) : route('admin.blog-category.store') }}" method="post" class="ajaxForm">
    @csrf
    <div class="mb-3">
        <label for="blog_category_title" class="form-label ol-form-label">{{ 'Title' }} <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control ol-form-control" id="blog_category_title" value="{{ $isEdit ? $category->title : '' }}" placeholder="{{ 'Enter category title' }}">
    </div>

    <div class="mb-3">
        <label class="form-label ol-form-label">{{ 'Status' }}</label>
        <div class="d-flex align-items-center mt-2">
            <label class="status-pill-toggle">
                <input type="checkbox" name="status" value="active" id="blog_category_status" {{ ! $isEdit || $category->status == 'active' ? 'checked' : '' }}>
                <span class="status-pill-toggle__track"><span class="status-pill-toggle__text status-pill-toggle__text--on">Active</span><span class="status-pill-toggle__text status-pill-toggle__text--off">Inactive</span><span class="status-pill-toggle__knob"></span></span>
            </label>
        </div>
    </div>

    <div class="text-end">
        <button type="submit" class="btn ol-btn-primary">{{ $isEdit ? 'Update' : 'Submit' }}</button>
    </div>
</form>
