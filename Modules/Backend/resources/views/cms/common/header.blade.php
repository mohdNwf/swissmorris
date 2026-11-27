<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="header_logo">Header Logo</label>
        @include('backend::components.upload-field', ['upload' => [
            'name' => 'header_logo',
            'path' => $cms->header_logo,
            'title' => 'Header Logo',
            'types' => 'jpg,jpeg,png,svg,webp',
            'maxKb' => 2048,
            'hint' => 'Transparent PNG or SVG recommended',
        ]])
        @error('header_logo')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="header_logo_alt">Header Logo Alt Text</label>
        <input type="text" name="header_logo_alt" id="header_logo_alt" class="form-control ol-form-control @error('header_logo_alt') is-invalid @enderror"
            value="{{ old('header_logo_alt', $cms->header_logo_alt) }}" placeholder="Enter logo alt text">
        @error('header_logo_alt')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="contact_number">Contact Number</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
            <input type="text" name="contact_number" id="contact_number" class="form-control ol-form-control @error('contact_number') is-invalid @enderror"
                value="{{ old('contact_number', $cms->contact_number) }}" placeholder="e.g. +91 87250 28882"
                oninput="this.value = this.value.replace(/[^0-9+ ()-]/g, '')">
        </div>
        @error('contact_number')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="alternate_number">Alternate Number</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-telephone-plus"></i></span>
            <input type="text" name="alternate_number" id="alternate_number" class="form-control ol-form-control @error('alternate_number') is-invalid @enderror"
                value="{{ old('alternate_number', $cms->alternate_number) }}" placeholder="e.g. +91 87250 28887"
                oninput="this.value = this.value.replace(/[^0-9+ ()-]/g, '')">
        </div>
        @error('alternate_number')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="header_button_text">Button Text</label>
        <input type="text" name="header_button_text" id="header_button_text" class="form-control ol-form-control @error('header_button_text') is-invalid @enderror"
            value="{{ old('header_button_text', $cms->header_button_text) }}" placeholder="e.g. Shop Now">
        @error('header_button_text')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
        <small class="text-muted">Leave empty to hide the header button.</small>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="header_button_link">Button Link</label>
        <input type="text" name="header_button_link" id="header_button_link" class="form-control ol-form-control @error('header_button_link') is-invalid @enderror"
            value="{{ old('header_button_link', $cms->header_button_link) }}" placeholder="e.g. /watches or https://...">
        @error('header_button_link')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>
