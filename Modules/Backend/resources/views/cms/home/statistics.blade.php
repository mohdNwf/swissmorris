@php
    $stats = old('statistics', $cms->statistics ?? []);
@endphp

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="statistics_background_image">Background Image</label>
        @include('backend::components.upload-field', ['upload' => [
            'name' => 'statistics_background_image',
            'path' => $cms->statistics_background_image,
            'title' => 'Statistics Background',
            'types' => 'jpg,jpeg,png,webp',
            'maxKb' => 4096,
            'hint' => 'Recommended: 1920 × 600 px',
        ]])
        @error('statistics_background_image')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="statistics_background_image_alt">Background Image Alt Text</label>
        <input type="text" name="statistics_background_image_alt" id="statistics_background_image_alt"
            class="form-control ol-form-control @error('statistics_background_image_alt') is-invalid @enderror"
            value="{{ old('statistics_background_image_alt', $cms->statistics_background_image_alt) }}" placeholder="Enter image alt text">
        @error('statistics_background_image_alt')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>

<h6 class="fw-bold mt-2 mb-3">Statistics <small class="text-muted fw-normal">(up to {{ \App\Models\HomeCms::MAX_STATISTICS }}, leave a row empty to hide it)</small></h6>
<div class="row">
    @for ($i = 0; $i < \App\Models\HomeCms::MAX_STATISTICS; $i++)
        <div class="col-md-4 mb-3">
            <div class="border rounded-3 p-3 h-100">
                <div class="fw-semibold text-muted small mb-2">Statistic {{ $i + 1 }}</div>
                <label class="form-label ol-form-label" for="stat_count_{{ $i }}">Count</label>
                <input type="text" name="statistics[{{ $i }}][count]" id="stat_count_{{ $i }}"
                    class="form-control ol-form-control @error('statistics.' . $i . '.count') is-invalid @enderror"
                    value="{{ $stats[$i]['count'] ?? '' }}" placeholder="e.g. 25+">
                @error('statistics.' . $i . '.count')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror

                <label class="form-label ol-form-label mt-3" for="stat_title_{{ $i }}">Title</label>
                <input type="text" name="statistics[{{ $i }}][title]" id="stat_title_{{ $i }}"
                    class="form-control ol-form-control @error('statistics.' . $i . '.title') is-invalid @enderror"
                    value="{{ $stats[$i]['title'] ?? '' }}" placeholder="e.g. Years of Experience">
                @error('statistics.' . $i . '.title')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
        </div>
    @endfor
</div>
