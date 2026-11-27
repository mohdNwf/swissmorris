<?php

namespace Modules\Backend\Http\Requests\BlogCategory;

use Illuminate\Foundation\Http\FormRequest;

class BlogCategoryUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id') ?? $this->route('blog_category');

        return [
            'title' => 'required|string|max:255|unique:blog_categories,title,'.$id,
        ];
    }
}
