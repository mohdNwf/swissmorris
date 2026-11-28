<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="shop_image">Shop Image</label>
        @include('backend::components.upload-field', ['upload' => [
            'name' => 'shop_image',
            'path' => $cms->shop_image,
            'title' => 'Shop Image',
            'types' => 'jpg,jpeg,png,webp',
            'maxKb' => 4096,
            'hint' => 'Photo of your store / boutique',
        ]])
        @error('shop_image')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror

        <label class="form-label ol-form-label mt-3" for="shop_image_alt">Shop Image Alt Text</label>
        <input type="text" name="shop_image_alt" id="shop_image_alt"
            class="form-control ol-form-control @error('shop_image_alt') is-invalid @enderror"
            value="{{ old('shop_image_alt', $cms->shop_image_alt) }}" placeholder="Enter image alt text">
        @error('shop_image_alt')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="shop_title">Shop Title</label>
        <input type="text" name="shop_title" id="shop_title"
            class="form-control ol-form-control @error('shop_title') is-invalid @enderror"
            value="{{ old('shop_title', $cms->shop_title) }}" placeholder="e.g. Visit Our Boutique">
        @error('shop_title')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror

        <label class="form-label ol-form-label mt-3" for="shop_location">Location</label>
        <textarea rows="4" name="shop_location" id="shop_location"
            class="form-control ol-form-control @error('shop_location') is-invalid @enderror"
            placeholder="Enter store address">{{ old('shop_location', $cms->shop_location) }}</textarea>
        @error('shop_location')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror

        <label class="form-label ol-form-label mt-3" for="shop_button_text">Button Text</label>
        <input type="text" name="shop_button_text" id="shop_button_text"
            class="form-control ol-form-control @error('shop_button_text') is-invalid @enderror"
            value="{{ old('shop_button_text', $cms->shop_button_text) }}" placeholder="e.g. Book an Appointment">
        @error('shop_button_text')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>
