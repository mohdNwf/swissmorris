<?php

namespace Modules\Backend\Http\Requests\Blog;

use Illuminate\Foundation\Http\FormRequest;

class BlogUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'status' => $this->has('status') ? 'active' : 'inactive',
        ]);
    }

    public function rules(): array
    {
        return [
            'blog_category_id' => 'required|exists:blog_categories,id',
            'title' => 'required|max:255',
            'description' => 'required',
            'thumbnail_image' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:2048',
            'thumbnail_image_alt' => 'nullable|string|max:255',
            'banner_image' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:2048',
            'banner_image_alt' => 'nullable|string|max:255',
            'author_name' => 'nullable|max:255',
            'author_image' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:2048',
            'author_image_alt' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|in:active,inactive',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string|max:255',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $limits = [
                'thumbnail_image' => ['max_kb' => 2048, 'name' => 'Thumbnail image'],
                'banner_image' => ['max_kb' => 2048, 'name' => 'Banner image'],
                'author_image' => ['max_kb' => 2048, 'name' => 'Author image'],
            ];

            foreach ($limits as $field => $info) {
                if (isset($_FILES[$field]) && $_FILES[$field]['error'] !== UPLOAD_ERR_NO_FILE) {
                    $errorCode = $_FILES[$field]['error'];
                    $maxMb = $info['max_kb'] / 1024;

                    if ($errorCode === UPLOAD_ERR_INI_SIZE || $errorCode === UPLOAD_ERR_FORM_SIZE) {
                        $validator->errors()->add($field, "{$info['name']} size exceeds the maximum allowed limit of {$maxMb}MB.");
                    }
                }

                $file = $this->file($field);
                if ($file) {
                    $maxMb = $info['max_kb'] / 1024;
                    if ($file->getSize() > ($info['max_kb'] * 1024)) {
                        $validator->errors()->add($field, "{$info['name']} size must not exceed {$maxMb}MB.");
                    }
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'blog_category_id.required' => 'Please select a blog category.',
            'blog_category_id.exists' => 'The selected blog category is invalid.',
            'title.required' => 'Please enter a title.',
            'title.max' => 'Title may not exceed 255 characters.',
            'description.required' => 'Please enter a description.',
            'author_name.max' => 'Author name may not exceed 255 characters.',
            'thumbnail_image.uploaded' => 'The thumbnail image failed to upload. Maximum allowed size is 2MB.',
            'thumbnail_image.file' => 'Thumbnail must be a valid file.',
            'thumbnail_image.image' => 'Thumbnail must be a valid image file.',
            'thumbnail_image.mimes' => 'Thumbnail must be a file of type: jpg, jpeg, png, webp.',
            'thumbnail_image.max' => 'Thumbnail size may not exceed 2MB.',
            'banner_image.uploaded' => 'The banner image failed to upload. Maximum allowed size is 2MB.',
            'banner_image.file' => 'Banner must be a valid file.',
            'banner_image.image' => 'Banner must be a valid image file.',
            'banner_image.mimes' => 'Banner must be a file of type: jpg, jpeg, png, webp.',
            'banner_image.max' => 'Banner size may not exceed 2MB.',
            'author_image.uploaded' => 'The author image failed to upload. Maximum allowed size is 2MB.',
            'author_image.file' => 'Author image must be a valid file.',
            'author_image.image' => 'Author image must be a valid image file.',
            'author_image.mimes' => 'Author image must be a file of type: jpg, jpeg, png, webp.',
            'author_image.max' => 'Author image size may not exceed 2MB.',
        ];
    }
}
