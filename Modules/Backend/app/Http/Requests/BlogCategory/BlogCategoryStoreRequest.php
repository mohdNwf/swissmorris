<?php

namespace Modules\Backend\Http\Requests\BlogCategory;

use Illuminate\Foundation\Http\FormRequest;

class BlogCategoryStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255|unique:blog_categories,title',
        ];
    }
}
