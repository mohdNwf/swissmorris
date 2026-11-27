{{-- One hero slide. $index = array key ('__INDEX__' in the template), $slide = stored / old data. --}}
@php
    $existing = $slide['existing_image'] ?? ($slide['image'] ?? null);
    $existing = is_string($existing) ? $existing : null;
@endphp
<div class="home-slide border rounded-3 p-3 mb-3 bg-white">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="d-flex align-items-center gap-2 fw-semibold">
            <i class="bi bi-grip-vertical text-muted home-slide__handle" style="cursor: move;" title="Drag to reorder"></i>
            Slide <span class="home-slide__number"></span>
        </span>
        <button type="button" class="btn btn-outline-danger btn-sm btn-remove-slide" title="Remove slide">
            <i class="bi bi-trash"></i>
        </button>
    </div>

    <input type="hidden" name="hero_slides[{{ $index }}][existing_image]" value="{{ $existing }}">

    <div class="row">
        <div class="col-md-5 mb-3">
            <label class="form-label ol-form-label" for="slide_image_{{ $index }}">Banner Image <span class="text-danger">*</span></label>
            @include('backend::components.upload-field', ['upload' => [
                'name' => 'hero_slides[' . $index . '][image]',
                'id' => 'slide_image_' . $index,
                'path' => $existing,
                'title' => 'Slide Image',
                'types' => 'jpg,jpeg,png,webp',
                'maxKb' => 4096,
                'hint' => 'Recommended: 1920 × 800 px',
            ]])
            @error('hero_slides.' . $index . '.image')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

            <label class="form-label ol-form-label mt-3" for="slide_alt_{{ $index }}">Image Alt Text</label>
            <input type="text" name="hero_slides[{{ $index }}][image_alt]" id="slide_alt_{{ $index }}" class="form-control ol-form-control"
                value="{{ $slide['image_alt'] ?? '' }}" placeholder="Enter image alt text">
        </div>

        <div class="col-md-7">
            <div class="mb-3">
                <label class="form-label ol-form-label" for="slide_title_{{ $index }}">Title</label>
                <input type="text" name="hero_slides[{{ $index }}][title]" id="slide_title_{{ $index }}" class="form-control ol-form-control"
                    value="{{ $slide['title'] ?? '' }}" placeholder="e.g. Timeless Elegance">
                @error('hero_slides.' . $index . '.title')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label ol-form-label" for="slide_description_{{ $index }}">Description</label>
                <textarea rows="3" name="hero_slides[{{ $index }}][description]" id="slide_description_{{ $index }}" class="form-control ol-form-control"
                    placeholder="Enter slide description">{{ $slide['description'] ?? '' }}</textarea>
                @error('hero_slides.' . $index . '.description')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-sm-6 mb-3">
                    <label class="form-label ol-form-label" for="slide_button_text_{{ $index }}">Button Text <small class="text-muted fw-normal">(optional)</small></label>
                    <input type="text" name="hero_slides[{{ $index }}][button_text]" id="slide_button_text_{{ $index }}" class="form-control ol-form-control"
                        value="{{ $slide['button_text'] ?? '' }}" placeholder="e.g. Shop Now">
                </div>
                <div class="col-sm-6 mb-3">
                    <label class="form-label ol-form-label" for="slide_button_link_{{ $index }}">Button Link</label>
                    <input type="text" name="hero_slides[{{ $index }}][button_link]" id="slide_button_link_{{ $index }}" class="form-control ol-form-control"
                        value="{{ $slide['button_link'] ?? '' }}" placeholder="e.g. /watches">
                </div>
            </div>
        </div>
    </div>
</div>
