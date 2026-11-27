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
</div>
