
{{-- Shared create / edit product form. $product is null when creating. --}}
@php
    $isEdit = (bool) $product;
    $val = fn ($key, $default = '') => old($key, $isEdit ? $product->{$key} : $default);
    $isActive = old('_token') ? (bool) old('status') : (! $isEdit || $product->status == 'active');
    $isFeatured = old('_token') ? (bool) old('is_featured') : ($isEdit && $product->is_featured);

    // Open the tab holding the first validation error
    $errorKeys = array_keys($errors->getMessages());
    $tabOf = function ($key) {
        return match (true) {
            str_starts_with($key, 'attributes') => 'specs',
            str_starts_with($key, 'thumbnail') || str_starts_with($key, 'images') => 'images',
            str_starts_with($key, 'meta_') => 'seo',
            default => 'general',
        };
    };
    $activeTab = $errorKeys ? $tabOf($errorKeys[0]) : 'general';
    $tabs = [
        'general' => ['icon' => 'bi-info-circle', 'label' => 'General'],
        'specs' => ['icon' => 'bi-sliders2', 'label' => 'Specifications'],
        'images' => ['icon' => 'bi-images', 'label' => 'Images'],
        'seo' => ['icon' => 'bi-search', 'label' => 'SEO'],
    ];
    $tabHasError = fn ($tab) => collect($errorKeys)->contains(fn ($k) => $tabOf($k) === $tab);

    // Selected values per attribute (old input after a failed save, else the product's)
    $oldAttributes = old('attributes');
@endphp

<form action="{{ $isEdit ? route('admin.product.update', $product->id) : route('admin.product.store') }}" method="post" enctype="multipart/form-data" novalidate id="product-form">
    @csrf

    <div class="cms-tab-nav mb-4" id="product-tab" role="tablist">
        @foreach ($tabs as $key => $tab)
            <button class="nav-link {{ $activeTab === $key ? 'active' : '' }}" id="product-{{ $key }}-tab" data-bs-toggle="pill" data-bs-target="#product-{{ $key }}" type="button" role="tab"
                aria-controls="product-{{ $key }}" aria-selected="{{ $activeTab === $key ? 'true' : 'false' }}">
                <span class="tab-icon"><i class="bi {{ $tab['icon'] }}"></i></span>
                <span>{{ $tab['label'] }}</span>
                @if ($tabHasError($key))
                    <i class="bi bi-exclamation-circle-fill text-danger ms-1" title="Has errors"></i>
                @endif
            </button>
        @endforeach
    </div>

    <div class="tab-content w-100">
        {{-- ============ GENERAL ============ --}}
        <div class="tab-pane fade {{ $activeTab === 'general' ? 'show active' : '' }}" id="product-general" role="tabpanel" aria-labelledby="product-general-tab" tabindex="0">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label ol-form-label">{{ 'Product Name' }} <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" class="form-control ol-form-control @error('name') is-invalid @enderror"
                        value="{{ $val('name') }}" placeholder="{{ 'e.g. Portofino Automatic 40mm' }}">
                    @error('name')
                        <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="slug" class="form-label ol-form-label">{{ 'Slug' }}</label>
                    <input type="text" name="slug" id="slug" class="form-control ol-form-control @error('slug') is-invalid @enderror"
                        value="{{ $val('slug') }}" placeholder="{{ 'Leave empty to generate from the name' }}"
                        data-touched="{{ $isEdit || old('slug') ? '1' : '' }}">
                    @error('slug')
                        <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="brand_id" class="form-label ol-form-label">{{ 'Brand' }} <span class="text-danger">*</span></label>
                    <select name="brand_id" id="brand_id" class="form-control ol-select2 @error('brand_id') is-invalid @enderror" data-placeholder="{{ 'Select a brand' }}">
                        <option value=""></option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand->id }}" {{ (string) $val('brand_id') === (string) $brand->id ? 'selected' : '' }}>{{ $brand->title }}</option>
                        @endforeach
                    </select>
                    @error('brand_id')
                        <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                    @enderror
                    @if ($brands->isEmpty())
                        <small class="text-muted">No brands yet. <a href="{{ route('admin.brand.create') }}">Add a brand</a> first.</small>
                    @endif
                </div>

                <div class="col-md-4 mb-3">
                    <label for="gender" class="form-label ol-form-label">{{ 'Gender' }} <span class="text-danger">*</span></label>
                    <select name="gender" id="gender" class="form-select ol-form-control @error('gender') is-invalid @enderror">
                        @foreach (\App\Models\Product::GENDERS as $key => $label)
                            <option value="{{ $key }}" {{ $val('gender', 'men') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('gender')
                        <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="reference_number" class="form-label ol-form-label">{{ 'Reference Number' }}</label>
                    <input type="text" name="reference_number" id="reference_number" class="form-control ol-form-control @error('reference_number') is-invalid @enderror"
                        value="{{ $val('reference_number') }}" placeholder="{{ 'e.g. IW356501' }}">
                    @error('reference_number')
                        <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="price" class="form-label ol-form-label">{{ 'Price' }} ({{ currency_symbol() }}) <span class="text-danger">*</span></label>
                    <input type="number" min="0" step="0.01" name="price" id="price" class="form-control ol-form-control @error('price') is-invalid @enderror"
                        value="{{ $val('price') }}" placeholder="{{ '0.00' }}">
                    @error('price')
                        <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="offer_price" class="form-label ol-form-label">{{ 'Offer Price' }} ({{ currency_symbol() }})</label>
                    <input type="number" min="0" step="0.01" name="offer_price" id="offer_price" class="form-control ol-form-control @error('offer_price') is-invalid @enderror"
                        value="{{ $val('offer_price') }}" placeholder="{{ 'Leave empty for no offer' }}">
                    @error('offer_price')
                        <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                    @enderror
                    <small class="text-muted" id="offer_hint"></small>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="stock_status" class="form-label ol-form-label">{{ 'Stock Status' }} <span class="text-danger">*</span></label>
                    <select name="stock_status" id="stock_status" class="form-select ol-form-control @error('stock_status') is-invalid @enderror">
                        @foreach (\App\Models\Product::STOCK_STATUSES as $key => $label)
                            <option value="{{ $key }}" {{ $val('stock_status', 'in_stock') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('stock_status')
                        <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12 mb-3">
                    <label for="description" class="form-label ol-form-label">{{ 'Description' }}</label>
                    <textarea name="description" rows="4" id="description" class="form-control ol-form-control text_editor @error('description') is-invalid @enderror"
                        placeholder="{{ 'Enter product description' }}">{{ $val('description') }}</textarea>
                    @error('description')
                        <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label ol-form-label">{{ 'Featured' }}</label>
                    <div class="d-flex align-items-center mt-2">
                        <label class="status-pill-toggle">
                            <input type="checkbox" name="is_featured" value="1" id="is_featured" {{ $isFeatured ? 'checked' : '' }}>
                            <span class="status-pill-toggle__track"><span class="status-pill-toggle__text status-pill-toggle__text--on">Yes</span><span class="status-pill-toggle__text status-pill-toggle__text--off">No</span><span class="status-pill-toggle__knob"></span></span>
                        </label>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label ol-form-label">{{ 'Status' }}</label>
                    <div class="d-flex align-items-center mt-2">
                        <label class="status-pill-toggle">
                            <input type="checkbox" name="status" value="active" id="status" {{ $isActive ? 'checked' : '' }}>
                            <span class="status-pill-toggle__track"><span class="status-pill-toggle__text status-pill-toggle__text--on">Active</span><span class="status-pill-toggle__text status-pill-toggle__text--off">Inactive</span><span class="status-pill-toggle__knob"></span></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============ SPECIFICATIONS (filter attributes) ============ --}}
        <div class="tab-pane fade {{ $activeTab === 'specs' ? 'show active' : '' }}" id="product-specs" role="tabpanel" aria-labelledby="product-specs-tab" tabindex="0">
            <div class="row">
                @foreach ($attributes as $attribute)
                    @php
                        $field = 'attributes['.$attribute->code.']'.($attribute->is_multiple ? '[]' : '');
                        $selected = is_array($oldAttributes)
                            ? array_map('strval', (array) ($oldAttributes[$attribute->code] ?? []))
                            : $attribute->values->pluck('id')->intersect($selectedIds)->map(fn ($id) => (string) $id)->all();
                    @endphp
                    <div class="col-md-{{ $attribute->is_multiple ? '12' : '4' }} mb-3">
                        <label for="attr_{{ $attribute->code }}" class="form-label ol-form-label">
                            {{ $attribute->name }}
                            @if ($attribute->is_multiple)
                                <small class="text-muted fw-normal">(select all that apply)</small>
                            @endif
                        </label>
                        <select name="{{ $field }}" id="attr_{{ $attribute->code }}"
                            class="form-control ol-select2 @error('attributes.'.$attribute->code) is-invalid @enderror @error('attributes.'.$attribute->code.'.*') is-invalid @enderror"
                            data-placeholder="{{ 'Select '.strtolower($attribute->name) }}"
                            data-allow-clear="true"
                            @if ($attribute->is_multiple) multiple @endif>
                            @unless ($attribute->is_multiple)
                                <option value=""></option>
                            @endunless
                            @foreach ($attribute->values as $option)
                                <option value="{{ $option->id }}" {{ in_array((string) $option->id, $selected, true) ? 'selected' : '' }}>
                                    {{ $option->value }}{{ $option->status === 'inactive' ? ' (inactive)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('attributes.'.$attribute->code)
                            <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                        @enderror
                        @error('attributes.'.$attribute->code.'.*')
                            <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                        @enderror
                    </div>
                @endforeach
            </div>
            @can('view_attributes')
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>Missing an option? Add it in
                    <a href="{{ route('admin.attribute.home') }}" target="_blank">Masters → Product Attributes</a>, then reload this page.
                </small>
            @endcan
        </div>

        {{-- ============ IMAGES ============ --}}
        <div class="tab-pane fade {{ $activeTab === 'images' ? 'show active' : '' }}" id="product-images" role="tabpanel" aria-labelledby="product-images-tab" tabindex="0">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="thumbnail_image" class="form-label ol-form-label">{{ 'Thumbnail Image' }}</label>
                    @include('backend::components.upload-field', ['upload' => [
                        'name' => 'thumbnail_image',
                        'path' => $isEdit ? $product->thumbnail_image : null,
                        'title' => 'Thumbnail Image',
                        'types' => 'jpg,jpeg,png,webp',
                        'maxKb' => 2048,
                        'hint' => 'Shown in product listings. Square, transparent or white background recommended',
                    ]])
                    @error('thumbnail_image')
                        <div class="text-danger mt-1 fs-12px d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="thumbnail_image_alt" class="form-label ol-form-label">{{ 'Thumbnail Alt Text' }}</label>
                    <input type="text" name="thumbnail_image_alt" id="thumbnail_image_alt" class="form-control ol-form-control @error('thumbnail_image_alt') is-invalid @enderror"
                        value="{{ $val('thumbnail_image_alt') }}" placeholder="{{ 'Enter thumbnail alt text' }}">
                    @error('thumbnail_image_alt')
                        <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 mb-3">
                    <label for="gallery_images" class="form-label ol-form-label">{{ 'Gallery Images' }}</label>

                    @if ($isEdit && ! empty($product->images))
                        <div class="product-gallery mb-3">
                            @foreach ($product->images as $index => $path)
                                <label class="product-gallery__item" title="{{ 'Tick to remove' }}">
                                    <img src="{{ getImage($path) }}" alt="{{ 'Gallery image ' . ($index + 1) }}">
                                    <span class="product-gallery__remove">
                                        <input type="checkbox" name="remove_images[]" value="{{ $path }}" class="form-check-input m-0"
                                            {{ in_array($path, old('remove_images', []), true) ? 'checked' : '' }}>
                                        <span>{{ 'Remove' }}</span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    @endif

                    <input type="file" name="images[]" id="gallery_images" multiple accept=".jpg,.jpeg,.png,.webp"
                        class="form-control ol-form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror">
                    <small class="text-muted">
                        JPG, PNG, WEBP. Max 2MB each, up to {{ \Modules\Backend\Http\Requests\Product\ProductRequest::MAX_GALLERY }} per upload.
                        @if ($isEdit) New images are added after the existing ones. @endif
                    </small>
                    @error('images')
                        <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                    @enderror
                    @foreach ($errors->get('images.*') as $messages)
                        <div class="text-danger mt-1 fs-12px">{{ $messages[0] }}</div>
                    @endforeach

                    <div class="product-gallery mt-3" id="gallery_preview"></div>
                </div>
            </div>
        </div>

        {{-- ============ SEO ============ --}}
        <div class="tab-pane fade {{ $activeTab === 'seo' ? 'show active' : '' }}" id="product-seo" role="tabpanel" aria-labelledby="product-seo-tab" tabindex="0">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="meta_title" class="form-label ol-form-label">{{ 'Meta Title' }}</label>
                    <input type="text" name="meta_title" id="meta_title" class="form-control ol-form-control @error('meta_title') is-invalid @enderror"
                        value="{{ $val('meta_title') }}" placeholder="{{ 'Defaults to the product name' }}">
                    @error('meta_title')
                        <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="meta_keywords" class="form-label ol-form-label">{{ 'Meta Keywords' }}</label>
                    <input type="text" name="meta_keywords" id="meta_keywords" class="form-control ol-form-control @error('meta_keywords') is-invalid @enderror"
                        value="{{ $val('meta_keywords') }}" placeholder="{{ 'Enter meta keywords' }}">
                    @error('meta_keywords')
                        <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-12 mb-3">
                    <label for="meta_description" class="form-label ol-form-label">{{ 'Meta Description' }}</label>
                    <textarea name="meta_description" rows="4" id="meta_description" class="form-control ol-form-control @error('meta_description') is-invalid @enderror"
                        placeholder="{{ 'Enter meta description' }}">{{ $val('meta_description') }}</textarea>
                    @error('meta_description')
                        <div class="text-danger mt-1 fs-12px">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 text-end">
        <button type="submit" class="btn ol-btn-primary">{{ $isEdit ? 'Update' : 'Submit' }}</button>
    </div>
</form>
