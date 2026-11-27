<div class="row">
    <div class="col-md-6 mb-3">
        <div class="mb-3">
            <label class="form-label ol-form-label" for="hero_title">Hero Title</label>
            <input type="text" class="form-control ol-form-control @error('hero_title') is-invalid @enderror"
                name="hero_title" id="hero_title" value="{{ old('hero_title', $cms->hero_title) }}"
                placeholder="Enter hero title">
            @error('hero_title')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label ol-form-label" for="hero_description">Hero Description</label>
            <textarea rows="4" name="hero_description" id="hero_description"
                class="form-control ol-form-control summernote @error('hero_description') is-invalid @enderror"
                placeholder="Enter hero description">{{ old('hero_description', $cms->hero_description) }}</textarea>
            @error('hero_description')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label">Hero Image</label>
        @include('backend::components.upload-field', ['upload' => [
            'name' => 'hero_image',
            'path' => $cms->hero_image,
            'title' => 'Hero Image',
            'class' => 'image-upload',
            'types' => 'jpg,jpeg,png,svg,webp',
            'maxKb' => 4096,
            'hint' => 'Recommended: ~660 × 320 px',
        ]])
        @error('hero_image')
            <div class="text-danger small mb-2">{{ $message }}</div>
        @enderror

        <div class="mt-3">
            <label class="form-label ol-form-label" for="hero_image_alt">Hero Image Alt Text</label>
            <input type="text" name="hero_image_alt" id="hero_image_alt"
                class="form-control ol-form-control @error('hero_image_alt') is-invalid @enderror"
                value="{{ old('hero_image_alt', $cms->hero_image_alt) }}" placeholder="Enter hero image alt text">
            @error('hero_image_alt')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mt-3">
            <label class="form-label ol-form-label">Hero Features (check-marked points)</label>
            @for ($i = 1; $i <= 3; $i++)
                <div class="mb-2">
                    <input type="text"
                        class="form-control ol-form-control @error('hero_feature_' . $i) is-invalid @enderror"
                        name="hero_feature_{{ $i }}" value="{{ old('hero_feature_' . $i, $cms->{'hero_feature_' . $i}) }}"
                        placeholder="Enter feature {{ $i }}">
                    @error('hero_feature_' . $i)
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            @endfor
        </div>
    </div>
</div>
