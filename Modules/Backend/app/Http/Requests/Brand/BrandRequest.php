<?php

namespace Modules\Backend\Http\Requests\Brand;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Shared by store and update: the update route passes {id} so unique rules skip the current brand.
 */
class BrandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'status' => $this->has('status') ? 'active' : 'inactive',
            'slug' => $this->filled('slug') ? Str::slug($this->slug) : null,
        ]);
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'title' => ['required', 'string', 'max:255', Rule::unique('brands', 'title')->ignore($id)->whereNull('deleted_at')],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('brands', 'slug')->ignore($id)],
            'image' => 'nullable|file|image:allow_svg|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'image_alt' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|in:active,inactive',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a brand title.',
            'title.unique' => 'A brand with this title already exists.',
            'slug.unique' => 'This slug is already used by another brand.',
            'image.image' => 'Image must be a valid image file.',
            'image.mimes' => 'Image must be a file of type: jpg, jpeg, png, webp, svg.',
            'image.max' => 'Image size may not exceed 2MB.',
        ];
    }
}
