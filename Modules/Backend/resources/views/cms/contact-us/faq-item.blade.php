<div class="contact-faq-item border rounded-3 p-3 mb-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="fw-semibold text-muted small">Item</span>
        <button type="button" class="btn btn-outline-danger btn-sm btn-remove-contact-faq" title="Remove" data-bs-toggle="tooltip">
            <i class="bi bi-trash"></i>
        </button>
    </div>

    <div class="row">
        <div class="col-12 mb-3">
            <label class="form-label ol-form-label">Question</label>
            <input type="text" name="faqs[{{ $index }}][question]" class="form-control ol-form-control"
                value="{{ $faq['question'] ?? '' }}" placeholder="Enter question">
            @error('faqs.' . $index . '.question')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-12 mb-1">
            <label class="form-label ol-form-label">Answer <small class="text-muted">(shown when expanded)</small></label>
            <textarea rows="3" name="faqs[{{ $index }}][answer]" class="form-control ol-form-control faq-answer-editor"
                placeholder="Enter answer">{{ $faq['answer'] ?? '' }}</textarea>
            @error('faqs.' . $index . '.answer')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
