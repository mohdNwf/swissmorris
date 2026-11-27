<p class="text-muted small mb-4">
    Shown in the site footer. Leave a link empty to hide that platform. If no icon is uploaded, the default platform icon is used.
</p>

@foreach (\App\Models\CommonCms::SOCIAL_PLATFORMS as $key => $platform)
    <div class="row {{ ! $loop->first ? 'mt-3 pt-3 border-top' : '' }}">
        <h6 class="fw-bold mb-3">
            <i class="{{ $platform['icon'] }} me-1"></i> {{ $platform['label'] }}
        </h6>

        <div class="col-md-6 mb-3">
            <label class="form-label ol-form-label" for="{{ $key }}_link">Profile Link</label>
            <input type="url" name="{{ $key }}_link" id="{{ $key }}_link"
                class="form-control ol-form-control @error($key . '_link') is-invalid @enderror"
                value="{{ old($key . '_link', $cms->{$key . '_link'}) }}"
                placeholder="e.g. https://{{ $key === 'twitter' ? 'x' : $key }}.com/yourstore">
            @error($key . '_link')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

            <label class="form-label ol-form-label mt-3" for="{{ $key }}_image_alt">Icon Alt Text</label>
            <input type="text" name="{{ $key }}_image_alt" id="{{ $key }}_image_alt" class="form-control ol-form-control"
                value="{{ old($key . '_image_alt', $cms->{$key . '_image_alt'}) }}" placeholder="e.g. {{ $platform['label'] }}">
            @error($key . '_image_alt')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label ol-form-label" for="{{ $key }}_image">Custom Icon <small class="text-muted fw-normal">(optional)</small></label>
            @include('backend::components.upload-field', ['upload' => [
                'name' => $key . '_image',
                'path' => $cms->{$key . '_image'},
                'title' => $platform['label'] . ' Icon',
                'types' => 'jpg,jpeg,png,svg,webp',
                'maxKb' => 2048,
                'hint' => 'Recommended: 24 × 24 px',
            ]])
            @error($key . '_image')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>
@endforeach
