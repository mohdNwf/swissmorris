<?php

namespace Modules\Backend\Http\Requests\BlogCms;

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
            'hero_title' => 'required|string|max:255',
            'hero_description' => 'nullable|string',
            'hero_category_title' => 'nullable|string|max:255',
            'blogs_title' => 'required|string|max:255',

            // SEO
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ];
    }
}
