<?php

namespace Modules\Backend\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Store the phone as national digits only ("70348 53859" → "7034853859");
     * no phone → no country code.
     */
    protected function prepareForValidation(): void
    {
        $phone = preg_replace('/\D/', '', (string) $this->phone);

        $this->merge([
            'phone' => $phone !== '' ? $phone : null,
            'country_code' => $phone !== '' ? $this->country_code : null,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $id = $this->route('id');
        try {
            $decryptedId = (ctype_xdigit($id) && strlen($id) % 2 === 0) ? decrypt(hex2bin($id)) : decrypt($id);
        } catch (\Exception $e) {
            $decryptedId = $id;
        }

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email:rfc,dns|max:255|unique:users,email,'.$decryptedId,
            'password' => 'nullable|string|min:8',
            'phone' => ($this->route('type') === 'student' ? 'required' : 'nullable').'|string|regex:/^\d{4,15}$/',
            'country_code' => 'nullable|required_with:phone|string|regex:/^\d{1,4}$/',
            'address' => 'nullable|string|max:500',
            'status' => 'nullable|boolean',
            'photo' => 'nullable|image:allow_svg|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'alt' => 'nullable|string|max:255',
            'role_id' => $this->route('type') === 'admin' ? 'required|exists:roles,id' : 'nullable',
        ];
    }

    /**
     * Get the custom validation messages.
     */
    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number.',
            'country_code.*' => 'Please select a valid country code.',
            'photo.image' => 'The uploaded file must be a valid image.',
            'photo.mimes' => 'The photo must be a file of type: jpeg, png, jpg, gif, svg, webp.',
            'photo.max' => 'The photo size must not exceed 2MB.',
            'photo.uploaded' => 'The photo failed to upload. This is likely because the file size exceeds the server limit of 2MB.',
        ];
    }
}
