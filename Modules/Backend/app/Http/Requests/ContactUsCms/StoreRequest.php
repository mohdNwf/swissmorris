<?php

namespace Modules\Backend\Http\Requests\ContactUsCms;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $image = 'nullable|image:allow_svg|mimes:jpg,jpeg,png,svg,webp|max:2048';

        return [
            // SEO
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',

            // Hero
            'hero_title' => 'nullable|string|max:255',
            'hero_description' => 'nullable|string',
            'hero_feature_1' => 'nullable|string|max:255',
            'hero_feature_2' => 'nullable|string|max:255',
            'hero_feature_3' => 'nullable|string|max:255',
            'hero_image' => 'nullable|image:allow_svg|mimes:jpg,jpeg,png,svg,webp|max:4096',
            'hero_image_alt' => 'nullable|string|max:255',

            // Email card
            'email_icon' => $image,
            'email_icon_alt' => 'nullable|string|max:255',
            'email_title' => 'nullable|string|max:255',
            'email_description' => 'nullable|string',
            'email' => 'nullable|email|max:255',

            // Phone card
            'phone_icon' => $image,
            'phone_icon_alt' => 'nullable|string|max:255',
            'phone_title' => 'nullable|string|max:255',
            'phone_description' => 'nullable|string',
            'phone_number' => 'nullable|string|max:255',

            // Office card
            'address_icon' => $image,
            'address_icon_alt' => 'nullable|string|max:255',
            'address_title' => 'nullable|string|max:255',
            'address_description' => 'nullable|string',
            'location' => 'nullable|string|max:500',

            // Form
            'form_pretitle' => 'nullable|string|max:255',
            'form_title' => 'nullable|string|max:255',
            'form_subtitle' => 'nullable|string',
            'form_button_text' => 'nullable|string|max:255',

            // Quick answers (FAQ repeater)
            'faq_title' => 'nullable|string|max:255',
            'faq_subtitle' => 'nullable|string',
            'faqs' => 'nullable|array',
            'faqs.*.question' => 'nullable|string|max:255',
            'faqs.*.answer' => 'nullable|string|max:5000',

            // Social panel
            'social_title' => 'nullable|string|max:255',
            'social_description' => 'nullable|string|max:1000',
            'support_hours' => 'nullable|string|max:255',
        ];
    }

    public function attributes(): array
    {
        return [
            'faqs.*.question' => 'FAQ question',
            'faqs.*.answer' => 'FAQ answer',
        ];
    }
}
