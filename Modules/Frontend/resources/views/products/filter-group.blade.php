{{-- Collapsible checkbox / radio group. $options: [{value, label, count?}] --}}
@php
    $type = $type ?? 'checkbox';
    $checked = array_map('strval', $checked ?? []);
    $open = $open ?? false;
@endphp
<div class="filter-group">
    <button class="filter-group__toggle {{ $open ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse"
        data-bs-target="#filter-{{ $id }}" aria-expanded="{{ $open ? 'true' : 'false' }}" aria-controls="filter-{{ $id }}">
        <span>{{ $title }}</span>
        @if (count($checked))
            <span class="filter-group__count">{{ count($checked) }}</span>
        @endif
        <i class="bi {{ $open ? 'bi-dash-lg' : 'bi-plus-lg' }} filter-group__icon" aria-hidden="true"></i>
    </button>
    <div class="collapse {{ $open ? 'show' : '' }}" id="filter-{{ $id }}">
        <ul class="filter-group__list {{ count($options) > 7 ? 'filter-group__list--scroll' : '' }}">
            @foreach ($options as $option)
                @php $isChecked = in_array((string) $option['value'], $checked, true); @endphp
                <li>
                    <label class="filter-option">
                        <input type="{{ $type }}" name="{{ $name }}" value="{{ $option['value'] }}" class="js-filter-input" {{ $isChecked ? 'checked' : '' }}>
                        <span class="filter-option__box" aria-hidden="true"></span>
                        <span class="filter-option__label">{{ $option['label'] }}</span>
                        @isset($option['count'])
                            <span class="filter-option__count">{{ $option['count'] }}</span>
                        @endisset
                    </label>
                </li>
            @endforeach
        </ul>
    </div>
</div>
