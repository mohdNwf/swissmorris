<div class="card shadow-sm mt-4">
    <div class="card-header fw-bold d-flex align-items-center gap-2">
        <i class="bi bi-search"></i>
        <span>{{ 'SEO Settings' }}</span>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label ol-form-label" for="meta_title">{{ 'Meta Title' }}</label>
                <input type="text" class="form-control ol-form-control" name="meta_title" id="meta_title"
                    maxlength="255" value="{{ old('meta_title', $cms->meta_title ?? '') }}"
                    placeholder="{{ 'Enter meta title' }}">
                @error('meta_title')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label ol-form-label" for="meta_keywords">{{ 'Meta Keywords' }}</label>
                <input type="text" class="form-control ol-form-control" name="meta_keywords" id="meta_keywords"
                    value="{{ old('meta_keywords', $cms->meta_keywords ?? '') }}"
                    placeholder="{{ 'Enter meta keywords' }}">
                @error('meta_keywords')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label ol-form-label" for="meta_description">{{ 'Meta Description' }}</label>
                <textarea rows="4" class="form-control ol-form-control" name="meta_description" id="meta_description"
                    placeholder="{{ 'Enter meta description' }}">{{ old('meta_description', $cms->meta_description ?? '') }}</textarea>
                @error('meta_description')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
</div>
