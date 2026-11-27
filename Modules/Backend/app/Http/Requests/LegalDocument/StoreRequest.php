<?php

namespace Modules\Backend\Http\Requests\LegalDocument;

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
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'status' => $this->boolean('status') ? 1 : 0,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => [
                'nullable', 'string', 'max:255',
                function ($attribute, $value, $fail) {
                    $id = $this->route('id') ? decrypt($this->route('id')) : null;
                    $exists = \App\Models\LegalDocument::where('slug', \Illuminate\Support\Str::slug($value))
                        ->when($id, fn ($q) => $q->where('id', '!=', $id))
                        ->exists();
                    if ($exists) {
                        $fail('This slug is already used by another legal document.');
                    }
                },
            ],
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|in:0,1',
            'description' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string|max:255',
        ];
    }
}
