<div class="row">
    @foreach ([
        'new_arrival_title' => ['label' => 'New Arrival Title', 'placeholder' => 'e.g. New Arrivals'],
        'featured_title' => ['label' => 'Featured Title', 'placeholder' => 'e.g. Featured Watches'],
        'brand_title' => ['label' => 'Brand Title', 'placeholder' => 'e.g. Shop by Brand'],
        'blog_pretitle' => ['label' => 'Blog Pretitle', 'placeholder' => 'e.g. The Watch Guide'],
        'blog_title' => ['label' => 'Blog Title', 'placeholder' => 'e.g. Latest Stories'],
    ] as $field => $opt)
        <div class="col-md-6 mb-3">
            <label class="form-label ol-form-label" for="{{ $field }}">{{ $opt['label'] }}</label>
            <input type="text" name="{{ $field }}" id="{{ $field }}"
                class="form-control ol-form-control @error($field) is-invalid @enderror"
                value="{{ old($field, $cms->{$field}) }}" placeholder="{{ $opt['placeholder'] }}">
            @error($field)
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
    @endforeach
</div>
