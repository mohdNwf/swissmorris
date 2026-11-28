<?php

namespace Modules\Backend\Http\Requests\HomeCms;

use App\Models\HomeCms;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $image = 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:4096';

        return [
            // Hero slider
            'hero_slides' => 'nullable|array|max:'.HomeCms::MAX_SLIDES,
            'hero_slides.*.image' => $image,
            'hero_slides.*.existing_image' => 'nullable|string|max:255',
            'hero_slides.*.image_alt' => 'nullable|string|max:255',
            'hero_slides.*.title' => 'nullable|string|max:255',
            'hero_slides.*.description' => 'nullable|string|max:1000',
            'hero_slides.*.button_text' => 'nullable|string|max:50',
            'hero_slides.*.button_link' => 'nullable|string|max:255',

            // Section titles
            'new_arrival_pretitle' => 'nullable|string|max:255',
            'new_arrival_title' => 'nullable|string|max:255',
            'new_arrival_button_text' => 'nullable|string|max:50',
            'featured_pretitle' => 'nullable|string|max:255',
            'featured_title' => 'nullable|string|max:255',
            'featured_button_text' => 'nullable|string|max:50',
            'brand_pretitle' => 'nullable|string|max:255',
            'brand_title' => 'nullable|string|max:255',
            'testimonial_pretitle' => 'nullable|string|max:255',
            'testimonial_title' => 'nullable|string|max:255',
            'blog_pretitle' => 'nullable|string|max:255',
            'blog_title' => 'nullable|string|max:255',
            'blog_button_text' => 'nullable|string|max:50',

            // Statistics
            'statistics_background_image' => $image,
            'statistics_background_image_alt' => 'nullable|string|max:255',
            'statistics' => 'nullable|array|max:'.HomeCms::MAX_STATISTICS,
            'statistics.*.count' => 'nullable|string|max:20',
            'statistics.*.title' => 'nullable|string|max:100',

            // Shop
            'shop_image' => $image,
            'shop_image_alt' => 'nullable|string|max:255',
            'shop_title' => 'nullable|string|max:255',
            'shop_location' => 'nullable|string|max:1000',
            'shop_button_text' => 'nullable|string|max:50',

            // SEO
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ];
    }

    /**
     * Every slide needs an image: a new upload or the one it already has.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            foreach ((array) $this->input('hero_slides', []) as $key => $slide) {
                if (! $this->hasFile("hero_slides.$key.image") && empty($slide['existing_image'])) {
                    $validator->errors()->add("hero_slides.$key.image", 'Each slide needs an image. Upload one or remove the slide.');
                }
            }

            foreach ((array) $this->input('statistics', []) as $key => $item) {
                if (filled($item['count'] ?? null) xor filled($item['title'] ?? null)) {
                    $validator->errors()->add("statistics.$key.count", 'Fill in both the count and the title, or leave both empty.');
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'hero_slides.max' => 'You can add at most '.HomeCms::MAX_SLIDES.' slides.',
            'hero_slides.*.image.image' => 'Slide image must be an image file.',
            'hero_slides.*.image.mimes' => 'Slide image must be jpg, jpeg, png or webp.',
            'hero_slides.*.image.max' => 'Slide image may not exceed 4MB.',
            '*.mimes' => 'Image must be jpg, jpeg, png or webp.',
            '*.max' => 'Image may not exceed 4MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'hero_slides.*.title' => 'slide title',
            'hero_slides.*.description' => 'slide description',
            'hero_slides.*.button_text' => 'slide button text',
            'statistics.*.count' => 'statistic count',
            'statistics.*.title' => 'statistic title',
        ];
    }
}
