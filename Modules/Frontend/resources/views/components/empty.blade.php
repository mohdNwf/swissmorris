@props([
    'title' => 'No Data Found',
    'description' => 'There are no records available at the moment. Please check back later.',
    'show_button' => true,
    'button_text' => 'Back',
    'button_url' => 'javascript:window.history.back();',
    'button_icon' => 'bi bi-arrow-left',
    'button_class' => 'btn-teal'
])

@php
    $title = $title ?? 'No Data Found';
    $description = $description ?? 'There are no records available at the moment. Please check back later.';
    $show_button = isset($show_button) ? (bool)$show_button : true;
    $button_text = $button_text ?? 'Back';
    $button_url = $button_url ?? 'javascript:window.history.back();';
    $button_icon = $button_icon ?? 'bi bi-arrow-left';
    $button_class = $button_class ?? 'btn-teal';
@endphp

<div class="empty-state-wrapper text-center py-5 px-4 bg-white rounded-4 shadow-sm border border-light w-100">
    <div class="empty-state-illustration mb-4">
        <img src="{{ asset('assets/images/default/no-data.png') }}" style="max-width: 250px; height: auto;" class="mx-auto d-block" alt="No data illustration">
    </div>

    <h2 class="fw-bold mb-2 text-dark h3">{{ $title }}</h2>
    <p class="text-secondary mx-auto mb-4" style="max-width: 520px;">{{ $description }}</p>

    @if($show_button)
        <a href="{{ $button_url }}" class="btn {{ $button_class }} empty-state-btn rounded-pill fw-semibold shadow-sm transition-all d-inline-flex align-items-center gap-2 text-white" style="font-size: 15px; padding: 12px 34px; background-color: var(--site-primary) !important; border-color: var(--site-primary) !important; color: #ffffff !important;">
            <i class="{{ $button_icon }} transition-all"></i>
            <span>{{ $button_text }}</span>
        </a>
    @endif
</div>

