<?php

namespace Modules\Backend\Http\Requests\CommonCms;

use App\Models\CommonCms;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $image = 'nullable|file|image:allow_svg|mimes:jpg,jpeg,png,svg,webp|max:2048';
        $phone = ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9\s\-()]{6,30}$/'];

        $rules = [
            // Header
            'header_logo' => $image,
            'header_logo_alt' => 'nullable|string|max:255',
            'contact_number' => $phone,
            'alternate_number' => $phone,
            'header_button_text' => 'nullable|string|max:50',
            'header_button_link' => 'nullable|string|max:255',

            // Footer
            'footer_logo' => $image,
            'footer_logo_alt' => 'nullable|string|max:255',
            'brand_title' => 'nullable|string|max:255',
            'latest_product_title' => 'nullable|string|max:255',
            'footer_description' => 'nullable|string|max:500',
            'footer_contact_title' => 'nullable|string|max:255',
            'footer_phone' => $phone,
            'footer_email' => 'nullable|email|max:255',
            'footer_legal_title' => 'nullable|string|max:255',
            'copyright_text' => 'nullable|string|max:255',
        ];

        foreach (array_keys(CommonCms::SOCIAL_PLATFORMS) as $key) {
            $rules[$key.'_link'] = 'nullable|url|max:255';
            $rules[$key.'_image'] = $image;
            $rules[$key.'_image_alt'] = 'nullable|string|max:255';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'contact_number.regex' => 'Enter a valid contact number, e.g. +91 87250 28882.',
            'alternate_number.regex' => 'Enter a valid alternate number, e.g. +91 87250 28887.',
            'footer_phone.regex' => 'Enter a valid footer phone number, e.g. +91 87250 28882.',
            '*_link.url' => 'Enter a full link starting with https://',
        ];
    }

    public function attributes(): array
    {
        $names = [];
        foreach (CommonCms::SOCIAL_PLATFORMS as $key => $platform) {
            $names[$key.'_link'] = $platform['label'].' link';
            $names[$key.'_image'] = $platform['label'].' icon';
        }

        return $names;
    }
}
