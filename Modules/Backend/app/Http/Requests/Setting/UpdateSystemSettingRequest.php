<?php

namespace Modules\Backend\Http\Requests\Setting;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSystemSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'recaptcha_enabled' => $this->boolean('recaptcha_enabled') ? '1' : '0',
            // keep "+" and digits only, e.g. "+971 50-123 4567" => "+971501234567"
            'whatsapp_number' => $this->filled('whatsapp_number')
                ? preg_replace('/[^\d+]/', '', $this->whatsapp_number)
                : null,
        ]);
    }

    public function rules(): array
    {
        return [
            // Branding
            'admin_sidebar_logo' => 'nullable|file|image:allow_svg|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'favicon' => 'nullable|file|mimes:ico,png,svg,webp|max:1024',
            'remove_admin_sidebar_logo' => 'nullable|boolean',
            'remove_favicon' => 'nullable|boolean',

            // Currency (empty position = the currency's own default)
            'system_currency' => 'required|string|exists:currencies,code',
            'currency_position' => 'nullable|in:left,right',
            'currency_decimals' => 'required|integer|in:0,2,3',

            // WhatsApp "Buy Now"
            'whatsapp_number' => ['nullable', 'regex:/^\+?[1-9]\d{7,14}$/'],
            'whatsapp_buy_now_message' => 'nullable|string|max:1000',

            // reCAPTCHA (keys are required once it is switched on)
            'recaptcha_enabled' => 'required|in:0,1',
            'recaptcha_site_key' => 'nullable|required_if:recaptcha_enabled,1|string|max:255',
            'recaptcha_secret_key' => 'nullable|required_if:recaptcha_enabled,1|string|max:255',

            // SEO & Scripts (printed as-is in the frontend <head> / <body>)
            'script_header' => 'nullable|string|max:65000',
            'script_body' => 'nullable|string|max:65000',
        ];
    }

    public function messages(): array
    {
        return [
            'admin_sidebar_logo.mimes' => 'Logo must be a file of type: jpg, jpeg, png, svg, webp.',
            'admin_sidebar_logo.max' => 'Logo size may not exceed 2MB.',
            'favicon.mimes' => 'Favicon must be a file of type: ico, png, svg, webp.',
            'favicon.max' => 'Favicon size may not exceed 1MB.',
            'system_currency.required' => 'Please select a currency.',
            'system_currency.exists' => 'The selected currency is invalid.',
            'whatsapp_number.regex' => 'Enter the WhatsApp number with country code, e.g. +971501234567.',
            'recaptcha_site_key.required_if' => 'Site key is required when reCAPTCHA is enabled.',
            'recaptcha_secret_key.required_if' => 'Secret key is required when reCAPTCHA is enabled.',
        ];
    }
}
