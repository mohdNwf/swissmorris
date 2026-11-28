{{-- Left filter panel. One GET form; checkboxes submit on change (products/index.js). --}}
@php
    $openFirst = 4; // first groups open, the rest collapsed (open when they have a selection)
@endphp
<form action="{{ route('frontend.products.index') }}" method="GET" id="productFilters" class="product-filters">
    <div class="product-filters__head">
        <h2 class="product-filters__title"><i class="bi bi-sliders2" aria-hidden="true"></i> Filters</h2>
        @if ($activeChips)
            <a href="{{ route('frontend.products.index') }}" class="product-filters__clear">Clear all</a>
        @endif
        <button type="button" class="btn-close d-lg-none" data-bs-dismiss="offcanvas" aria-label="Close filters"></button>
    </div>

    {{-- Search --}}
    <div class="product-filters__search">
        <i class="bi bi-search" aria-hidden="true"></i>
        <input type="search" name="q" value="{{ $selected['q'] }}" placeholder="Search watches, brands, ref…" aria-label="Search watches">
    </div>

    {{-- Brand --}}
    @if ($brands->isNotEmpty())
        @include('frontend::products.filter-group', [
            'id' => 'brand',
            'title' => 'Brand',
            'name' => 'brand[]',
            'options' => $brands->map(fn ($b) => ['value' => $b->slug, 'label' => $b->title, 'count' => $b->products_count]),
            'checked' => $selected['brand'],
            'open' => true,
        ])
    @endif

    {{-- Gender --}}
    @include('frontend::products.filter-group', [
        'id' => 'gender',
        'title' => 'Gender',
        'name' => 'gender[]',
        'options' => collect(\App\Models\Product::GENDERS)->map(fn ($label, $value) => ['value' => $value, 'label' => $label])->values(),
        'checked' => $selected['gender'],
        'open' => true,
    ])

    {{-- Price --}}
    <div class="filter-group">
        <button class="filter-group__toggle" type="button" data-bs-toggle="collapse" data-bs-target="#filter-price" aria-expanded="true" aria-controls="filter-price">
            <span>Price ({{ currency_symbol() }})</span>
            <i class="bi bi-dash-lg filter-group__icon" aria-hidden="true"></i>
        </button>
        <div class="collapse show" id="filter-price">
            <div class="filter-price">
                <input type="number" name="min" min="0" step="1" value="{{ $selected['min'] !== null ? (int) $selected['min'] : '' }}"
                    placeholder="{{ $priceBounds?->min_price !== null ? (int) floor($priceBounds->min_price) : 'Min' }}" aria-label="Minimum price">
                <span aria-hidden="true">–</span>
                <input type="number" name="max" min="0" step="1" value="{{ $selected['max'] !== null ? (int) $selected['max'] : '' }}"
                    placeholder="{{ $priceBounds?->max_price !== null ? (int) ceil($priceBounds->max_price) : 'Max' }}" aria-label="Maximum price">
                <button type="submit" class="filter-price__go" aria-label="Apply price"><i class="bi bi-arrow-right"></i></button>
            </div>
        </div>
    </div>

    {{-- Stock --}}
    @include('frontend::products.filter-group', [
        'id' => 'stock',
        'title' => 'Stock Status',
        'name' => 'stock',
        'type' => 'radio',
        'options' => collect(\App\Models\Product::STOCK_STATUSES)->map(fn ($label, $value) => ['value' => $value, 'label' => $label])->values(),
        'checked' => array_filter([$selected['stock']]),
        'open' => (bool) $selected['stock'],
    ])

    {{-- Attributes: Watch Type, Case Size, Movement, … --}}
    @foreach ($attributes as $i => $attribute)
        @include('frontend::products.filter-group', [
            'id' => 'attr-' . $attribute->code,
            'title' => $attribute->name,
            'name' => 'f[' . $attribute->code . '][]',
            'options' => $attribute->values->map(fn ($v) => ['value' => $v->slug, 'label' => $v->value, 'count' => $v->products_count]),
            'checked' => $selected['f'][$attribute->code] ?? [],
            'open' => $i < $openFirst || ! empty($selected['f'][$attribute->code]),
        ])
    @endforeach

    <noscript><button type="submit" class="product-card__btn mt-3">Apply filters</button></noscript>
</form>
