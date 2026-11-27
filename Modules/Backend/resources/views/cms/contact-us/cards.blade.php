@php
    $contactCards = [
        'email' => [
            'heading' => 'Email Support Card',
            'icon' => 'bi-envelope',
            'value_field' => 'email',
            'value_label' => 'Email Address',
            'value_type' => 'email',
            'value_placeholder' => 'Enter email address',
        ],
        'phone' => [
            'heading' => 'Call Our Team Card',
            'icon' => 'bi-telephone',
            'value_field' => 'phone_number',
            'value_label' => 'Phone Number',
            'value_type' => 'text',
            'value_placeholder' => 'Enter phone number',
        ],
        'address' => [
            'heading' => 'Our Office Card',
            'icon' => 'bi-geo-alt',
            'value_field' => 'location',
            'value_label' => 'Location / Address (used for “Get Directions”)',
            'value_type' => 'text',
            'value_placeholder' => 'Enter office address',
        ],
    ];
@endphp

@foreach ($contactCards as $prefix => $card)
    <div class="card shadow-sm mb-4 border">
        <div class="card-header fw-bold bg-light">
            <i class="bi {{ $card['icon'] }} me-1 text-primary"></i> {{ $card['heading'] }}
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label ol-form-label">Icon</label>
                    @include('backend::components.upload-field', ['upload' => [
                        'name' => $prefix . '_icon',
                        'path' => $cms->{$prefix . '_icon'},
                        'title' => $card['heading'] . ' Icon',
                        'class' => 'image-upload',
                        'types' => 'jpg,jpeg,png,svg,webp',
                        'maxKb' => 2048,
                        'hint' => 'Recommended: 24 × 24 px. A default icon is shown if empty',
                    ]])
                    @error($prefix . '_icon')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label ol-form-label">Icon Alt Text</label>
                    <input type="text" name="{{ $prefix }}_icon_alt" class="form-control ol-form-control"
                        value="{{ old($prefix . '_icon_alt', $cms->{$prefix . '_icon_alt'}) }}" placeholder="Enter icon alt text">
                    @error($prefix . '_icon_alt')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label ol-form-label">Title</label>
                    <input type="text" name="{{ $prefix }}_title"
                        class="form-control ol-form-control @error($prefix . '_title') is-invalid @enderror"
                        value="{{ old($prefix . '_title', $cms->{$prefix . '_title'}) }}" placeholder="Enter title">
                    @error($prefix . '_title')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label ol-form-label">{{ $card['value_label'] }}</label>
                    <input type="{{ $card['value_type'] }}" name="{{ $card['value_field'] }}"
                        class="form-control ol-form-control @error($card['value_field']) is-invalid @enderror"
                        value="{{ old($card['value_field'], $cms->{$card['value_field']}) }}"
                        placeholder="{{ $card['value_placeholder'] }}"
                        @if ($card['value_field'] === 'phone_number') oninput="this.value = this.value.replace(/[^0-9+ ]/g, '')" @endif>
                    @error($card['value_field'])
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 mb-1">
                    <label class="form-label ol-form-label">Description</label>
                    <textarea rows="2" name="{{ $prefix }}_description"
                        class="form-control ol-form-control @error($prefix . '_description') is-invalid @enderror"
                        placeholder="Enter description">{{ old($prefix . '_description', $cms->{$prefix . '_description'}) }}</textarea>
                    @error($prefix . '_description')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>
@endforeach
