<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="social_title">Support Panel Title</label>
        <input type="text" name="social_title" id="social_title"
            class="form-control ol-form-control @error('social_title') is-invalid @enderror"
            value="{{ old('social_title', $cms->social_title) }}" placeholder="Enter panel title">
        @error('social_title')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="support_hours">Support Hours</label>
        <input type="text" name="support_hours" id="support_hours"
            class="form-control ol-form-control @error('support_hours') is-invalid @enderror"
            value="{{ old('support_hours', $cms->support_hours) }}" placeholder="Enter support hours">
        @error('support_hours')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-12 mb-3">
        <label class="form-label ol-form-label" for="social_description">Description</label>
        <textarea rows="3" name="social_description" id="social_description"
            class="form-control ol-form-control @error('social_description') is-invalid @enderror"
            placeholder="Enter description">{{ old('social_description', $cms->social_description) }}</textarea>
        @error('social_description')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>
