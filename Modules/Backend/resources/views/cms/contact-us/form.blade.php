<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="form_pretitle">Form Pretitle</label>
        <input type="text" name="form_pretitle" id="form_pretitle"
            class="form-control ol-form-control @error('form_pretitle') is-invalid @enderror"
            value="{{ old('form_pretitle', $cms->form_pretitle) }}" placeholder="Enter form pretitle">
        @error('form_pretitle')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="form_title">Form Title</label>
        <input type="text" name="form_title" id="form_title"
            class="form-control ol-form-control @error('form_title') is-invalid @enderror"
            value="{{ old('form_title', $cms->form_title) }}" placeholder="Enter form title">
        @error('form_title')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="form_subtitle">Form Subtitle</label>
        <textarea rows="2" name="form_subtitle" id="form_subtitle"
            class="form-control ol-form-control @error('form_subtitle') is-invalid @enderror"
            placeholder="Enter form subtitle">{{ old('form_subtitle', $cms->form_subtitle) }}</textarea>
        @error('form_subtitle')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="form_button_text">Form Button Text</label>
        <input type="text" name="form_button_text" id="form_button_text"
            class="form-control ol-form-control @error('form_button_text') is-invalid @enderror"
            value="{{ old('form_button_text', $cms->form_button_text) }}" placeholder="Enter button text">
        @error('form_button_text')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>
