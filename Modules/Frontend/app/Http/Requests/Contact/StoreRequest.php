<?php

namespace Modules\Frontend\Http\Requests\Contact;

use App\Models\Contact;
use App\Rules\Recaptcha;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Store the phone as national digits only ("70348 53859" → "7034853859").
     */
    protected function prepareForValidation(): void
    {
        if ($this->filled('phone')) {
            $this->merge(['phone' => preg_replace('/\D/', '', (string) $this->phone)]);
        }
    }

    public function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email:rfc,filter|max:255',
            'country_code' => 'required|string|regex:/^\d{1,4}$/',
            'phone' => 'required|string|regex:/^\d{4,15}$/',
            'topic' => ['nullable', Rule::in(Contact::TOPICS)],
            'product_id' => ['nullable', 'integer', Rule::exists('products', 'id')->whereNull('deleted_at')->where('status', 'active')],
            'message' => 'nullable|string|max:2000',
        ];

        if (recaptcha_enabled()) {
            $rules['g-recaptcha-response'] = ['required', new Recaptcha];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'phone.required' => 'Please enter your phone number.',
            'phone.regex' => 'Please enter a valid phone number.',
            'country_code.*' => 'Please select a valid country code.',
            'topic.in' => 'Please select a valid topic.',
            'product_id.*' => 'The selected watch is no longer available.',
            'g-recaptcha-response.required' => 'Please confirm you are not a robot.',
        ];
    }

    /**
     * Only the enquiry fields (not the honeypot / captcha) are saved.
     */
    public function contactData(): array
    {
        return $this->safe()->only(['name', 'email', 'country_code', 'phone', 'topic', 'product_id', 'message']);
    }
}
