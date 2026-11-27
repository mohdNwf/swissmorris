<?php

namespace Modules\Backend\Http\Requests\Product;

use App\Models\Attribute;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Shared by store and update: the update route passes {id} so the slug rule skips the current product.
 */
class ProductRequest extends FormRequest
{
    public const MAX_GALLERY = 10;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'status' => $this->has('status') ? 'active' : 'inactive',
            'is_featured' => $this->boolean('is_featured'),
            'slug' => $this->filled('slug') ? Str::slug($this->slug) : null,
        ]);
    }

    public function rules(): array
    {
        $rules = [
            // General
            'name' => 'required|string|max:255',
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('products', 'slug')->ignore($this->route('id'))],
            'brand_id' => ['required', Rule::exists('brands', 'id')->whereNull('deleted_at')],
            'reference_number' => 'nullable|string|max:100',
            'gender' => ['required', Rule::in(array_keys(Product::GENDERS))],
            'price' => 'required|numeric|min:0|max:9999999999',
            'offer_price' => 'nullable|numeric|min:0|lt:price',
            'stock_status' => ['required', Rule::in(array_keys(Product::STOCK_STATUSES))],
            'description' => 'nullable|string',
            'is_featured' => 'boolean',
            'status' => 'required|in:active,inactive',

            // Images
            'thumbnail_image' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:2048',
            'thumbnail_image_alt' => 'nullable|string|max:255',
            'images' => 'nullable|array|max:'.self::MAX_GALLERY,
            'images.*' => 'file|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_images' => 'nullable|array',
            'remove_images.*' => 'string',

            // SEO
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string|max:255',
        ];

        // Specifications: one field per attribute, e.g. attributes[movement] / attributes[features][]
        foreach ($this->productAttributes() as $attribute) {
            $exists = Rule::exists('attribute_values', 'id')->where('attribute_id', $attribute->id);
            $key = 'attributes.'.$attribute->code;

            if ($attribute->is_multiple) {
                $rules[$key] = 'nullable|array';
                $rules[$key.'.*'] = ['integer', $exists];
            } else {
                $rules[$key] = ['nullable', 'integer', $exists];
            }
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'brand_id.required' => 'Please select a brand.',
            'offer_price.lt' => 'Offer price must be lower than the price.',
            'images.max' => 'You can upload at most '.self::MAX_GALLERY.' gallery images at once.',
            'images.*.image' => 'Every gallery file must be an image.',
            'images.*.mimes' => 'Gallery images must be jpg, jpeg, png or webp.',
            'images.*.max' => 'Each gallery image may not exceed 2MB.',
            'thumbnail_image.max' => 'Thumbnail size may not exceed 2MB.',
        ];
    }

    public function attributes(): array
    {
        $names = [];
        foreach ($this->productAttributes() as $attribute) {
            $names['attributes.'.$attribute->code] = $attribute->name;
            $names['attributes.'.$attribute->code.'.*'] = $attribute->name;
        }

        return $names;
    }

    /**
     * Selected attribute value ids, flattened.
     */
    public function attributeValueIds(): array
    {
        return collect($this->validated('attributes') ?? [])
            ->flatten()
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    private function productAttributes()
    {
        return once(fn () => Attribute::sorted()->get());
    }
}
