<div class="row">
    @foreach ([
        'new_arrival_pretitle' => ['label' => 'New Arrival Pretitle', 'placeholder' => 'e.g. Just In'],
        'new_arrival_title' => ['label' => 'New Arrival Title', 'placeholder' => 'e.g. New Arrivals'],
        'new_arrival_button_text' => ['label' => 'New Arrival Button Text', 'placeholder' => 'e.g. View all'],
        'featured_pretitle' => ['label' => 'Featured Pretitle', 'placeholder' => 'e.g. Handpicked'],
        'featured_title' => ['label' => 'Featured Title', 'placeholder' => 'e.g. Featured Watches'],
        'featured_button_text' => ['label' => 'Featured Button Text', 'placeholder' => 'e.g. Explore the Collection'],
        'brand_pretitle' => ['label' => 'Brand Pretitle', 'placeholder' => 'e.g. Our Maisons'],
        'brand_title' => ['label' => 'Brand Title', 'placeholder' => 'e.g. Shop by Brand'],
        'testimonial_pretitle' => ['label' => 'Testimonial Pretitle', 'placeholder' => 'e.g. Testimonials'],
        'testimonial_title' => ['label' => 'Testimonial Title', 'placeholder' => 'e.g. What Our Customers Say'],
        'blog_pretitle' => ['label' => 'Blog Pretitle', 'placeholder' => 'e.g. The Watch Guide'],
        'blog_title' => ['label' => 'Blog Title', 'placeholder' => 'e.g. Latest Stories'],
        'blog_button_text' => ['label' => 'Blog Button Text', 'placeholder' => 'e.g. All articles'],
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
