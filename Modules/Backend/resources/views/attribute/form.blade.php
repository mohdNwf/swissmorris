{{-- Create / edit form, loaded into the global #ajaxModal from the attribute values listing. --}}
@php
    $isEdit = isset($value);
@endphp
<form action="{{ $isEdit ? route('admin.attribute.update', [$attribute->code, $value->id]) : route('admin.attribute.store', $attribute->code) }}" method="post" class="ajaxForm">
    @csrf
    <div class="mb-3">
        <label class="form-label ol-form-label">{{ 'Attribute' }}</label>
        <input type="text" class="form-control ol-form-control" value="{{ $attribute->name }}" disabled>
    </div>

    <div class="mb-3">
        <label for="attribute_value" class="form-label ol-form-label">{{ 'Value' }} <span class="text-danger">*</span></label>
        <input type="text" name="value" class="form-control ol-form-control" id="attribute_value" value="{{ $isEdit ? $value->value : '' }}" placeholder="{{ 'Enter value' }}">
    </div>

    <div class="mb-3">
        <label for="attribute_sort_order" class="form-label ol-form-label">{{ 'Sort Order' }}</label>
        <input type="number" min="0" step="1" name="sort_order" class="form-control ol-form-control" id="attribute_sort_order" value="{{ $isEdit ? $value->sort_order : '' }}" placeholder="{{ 'Leave empty to add at the end' }}">
    </div>

    <div class="mb-3">
        <label class="form-label ol-form-label">{{ 'Status' }}</label>
        <div class="d-flex align-items-center mt-2">
            <label class="status-pill-toggle">
                <input type="checkbox" name="status" value="active" {{ ! $isEdit || $value->status == 'active' ? 'checked' : '' }}>
                <span class="status-pill-toggle__track"><span class="status-pill-toggle__text status-pill-toggle__text--on">Active</span><span class="status-pill-toggle__text status-pill-toggle__text--off">Inactive</span><span class="status-pill-toggle__knob"></span></span>
            </label>
        </div>
    </div>

    <div class="text-end">
        <button type="submit" class="btn ol-btn-primary">{{ $isEdit ? 'Update' : 'Submit' }}</button>
    </div>
</form>
