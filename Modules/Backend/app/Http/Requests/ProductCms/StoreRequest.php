<?php

namespace Modules\Backend\Http\Requests\ProductCms;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'banner_image' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:4096',
            'banner_image_alt' => 'nullable|string|max:255',
            'banner_title' => 'nullable|string|max:255',

            // SEO
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'banner_image.mimes' => 'Banner must be a file of type: jpg, jpeg, png, webp.',
            'banner_image.max' => 'Banner size may not exceed 4MB.',
        ];
    }
}
