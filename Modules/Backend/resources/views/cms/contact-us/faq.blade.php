@php
    $faqItems = old('faqs', $cms->faqs ?? []);
    if (empty($faqItems)) {
        $faqItems = [[]];
    }
@endphp

<div class="row mb-2">
    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="faq_title">Section Title</label>
        <input type="text" name="faq_title" id="faq_title"
            class="form-control ol-form-control @error('faq_title') is-invalid @enderror"
            value="{{ old('faq_title', $cms->faq_title) }}" placeholder="Enter section title">
        @error('faq_title')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label ol-form-label" for="faq_subtitle">Section Subtitle</label>
        <input type="text" name="faq_subtitle" id="faq_subtitle"
            class="form-control ol-form-control @error('faq_subtitle') is-invalid @enderror"
            value="{{ old('faq_subtitle', $cms->faq_subtitle) }}" placeholder="Enter section subtitle">
        @error('faq_subtitle')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="card shadow-sm mb-4 border">
    <div class="card-header fw-bold bg-light d-flex justify-content-between align-items-center">
        <span><i class="bi bi-list-check me-1 text-primary"></i> Quick Answer Items</span>
        <button type="button" class="btn btn-sm btn-outline-primary" id="addContactFaq">
            <i class="bi bi-plus-lg"></i> Add Item
        </button>
    </div>
    <div class="card-body">
        <div id="contactFaqContainer" data-next-index="{{ count($faqItems) }}">
            @foreach ($faqItems as $index => $faq)
                @include('backend::cms.contact-us.faq-item', ['index' => $index, 'faq' => $faq])
            @endforeach
        </div>
    </div>
</div>

<template id="contactFaqTemplate">
    @include('backend::cms.contact-us.faq-item', ['index' => '__INDEX__', 'faq' => []])
</template>
