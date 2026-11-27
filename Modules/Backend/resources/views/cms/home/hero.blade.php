@php
    // After a failed save show what was submitted, else the stored slides
    $slides = old('hero_slides', $cms->hero_slides ?? []);
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted small mb-0">
        Slides rotate in the home page hero. Drag <i class="bi bi-grip-vertical"></i> to reorder. Up to {{ \App\Models\HomeCms::MAX_SLIDES }} slides.
    </p>
    <button type="button" class="btn btn-sm btn-outline-primary text-nowrap" id="addSlide" data-max="{{ \App\Models\HomeCms::MAX_SLIDES }}">
        <i class="bi bi-plus-lg"></i> Add Slide
    </button>
</div>

@error('hero_slides')
    <div class="text-danger small mb-2">{{ $message }}</div>
@enderror

<div id="slideContainer" data-next-index="{{ count($slides) ? max(array_map('intval', array_keys($slides))) + 1 : 0 }}">
    @foreach ($slides as $index => $slide)
        @include('backend::cms.home.slide-item', ['index' => $index, 'slide' => $slide])
    @endforeach
</div>

<div id="slideEmpty" class="text-center text-muted border rounded-3 py-5 {{ count($slides) ? 'd-none' : '' }}">
    <i class="bi bi-images fs-3 d-block mb-2"></i>
    No slides yet. Click <strong>Add Slide</strong> to create the first one.
</div>

<template id="slideTemplate">
    @include('backend::cms.home.slide-item', ['index' => '__INDEX__', 'slide' => []])
</template>
