<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="footer_logo">Footer Logo</label>
        @include('backend::components.upload-field', ['upload' => [
            'name' => 'footer_logo',
            'path' => $cms->footer_logo,
            'title' => 'Footer Logo',
            'types' => 'jpg,jpeg,png,svg,webp',
            'maxKb' => 2048,
            'hint' => 'Light version if the footer is dark',
        ]])
        @error('footer_logo')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="footer_logo_alt">Footer Logo Alt Text</label>
        <input type="text" name="footer_logo_alt" id="footer_logo_alt" class="form-control ol-form-control @error('footer_logo_alt') is-invalid @enderror"
            value="{{ old('footer_logo_alt', $cms->footer_logo_alt) }}" placeholder="Enter logo alt text">
        @error('footer_logo_alt')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="brand_title">Brand Title</label>
        <input type="text" name="brand_title" id="brand_title" class="form-control ol-form-control @error('brand_title') is-invalid @enderror"
            value="{{ old('brand_title', $cms->brand_title) }}" placeholder="e.g. Our Brands">
        @error('brand_title')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
        <small class="text-muted">Heading of the footer brands column.</small>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="latest_product_title">Latest Product Title</label>
        <input type="text" name="latest_product_title" id="latest_product_title" class="form-control ol-form-control @error('latest_product_title') is-invalid @enderror"
            value="{{ old('latest_product_title', $cms->latest_product_title) }}" placeholder="e.g. Latest Watches">
        @error('latest_product_title')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
        <small class="text-muted">Heading of the footer latest products column.</small>
    </div>

    <div class="col-12 mb-3">
        <label class="form-label ol-form-label" for="footer_description">Footer Description</label>
        <textarea rows="3" name="footer_description" id="footer_description" class="form-control ol-form-control @error('footer_description') is-invalid @enderror"
            placeholder="Short text shown under the footer logo">{{ old('footer_description', $cms->footer_description) }}</textarea>
        @error('footer_description')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12"><hr class="my-2"><h6 class="fw-bold my-3"><i class="bi bi-telephone me-1 text-primary"></i> Contact Column</h6></div>

    <div class="col-md-4 mb-3">
        <label class="form-label ol-form-label" for="footer_contact_title">Contact Title</label>
        <input type="text" name="footer_contact_title" id="footer_contact_title" class="form-control ol-form-control @error('footer_contact_title') is-invalid @enderror"
            value="{{ old('footer_contact_title', $cms->footer_contact_title) }}" placeholder="e.g. Get in Touch">
        @error('footer_contact_title')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label ol-form-label" for="footer_phone">Contact Number</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
            <input type="text" name="footer_phone" id="footer_phone" class="form-control ol-form-control @error('footer_phone') is-invalid @enderror"
                value="{{ old('footer_phone', $cms->footer_phone) }}" placeholder="e.g. +91 87250 28882"
                oninput="this.value = this.value.replace(/[^0-9+ ()-]/g, '')">
        </div>
        @error('footer_phone')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
        <small class="text-muted">Leave empty to use the header contact number.</small>
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label ol-form-label" for="footer_email">Email</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="footer_email" id="footer_email" class="form-control ol-form-control @error('footer_email') is-invalid @enderror"
                value="{{ old('footer_email', $cms->footer_email) }}" placeholder="e.g. hello@yourstore.com">
        </div>
        @error('footer_email')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="footer_legal_title">Legal Title</label>
        <input type="text" name="footer_legal_title" id="footer_legal_title" class="form-control ol-form-control @error('footer_legal_title') is-invalid @enderror"
            value="{{ old('footer_legal_title', $cms->footer_legal_title) }}" placeholder="e.g. Policies">
        @error('footer_legal_title')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
        <small class="text-muted">Heading above the legal document links (managed in Legal Documents).</small>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="copyright_text">Copyright Text</label>
        <input type="text" name="copyright_text" id="copyright_text" class="form-control ol-form-control @error('copyright_text') is-invalid @enderror"
            value="{{ old('copyright_text', $cms->copyright_text) }}" placeholder="e.g. {{ config('app.name') }}. All rights reserved.">
        @error('copyright_text')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
        <small class="text-muted">Shown after &copy; {{ date('Y') }}. Leave empty for "{{ config('app.name') }}. All rights reserved."</small>
    </div>
</div>
