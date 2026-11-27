<?php

namespace Modules\Backend\Http\Requests\Setting;

use App\Models\Setting;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSmtpSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Password may stay empty once one is saved: empty keeps the saved one
        $hasPassword = ! empty(Setting::getJson('smtp')['password']);

        return [
            'protocol' => 'required|in:smtp,sendmail',
            'crypto' => 'required|in:tls,ssl,none',
            'host' => 'required_if:protocol,smtp|nullable|string|max:255',
            'port' => 'required_if:protocol,smtp|nullable|integer|min:1|max:65535',
            'username' => 'nullable|string|max:255',
            'password' => [$hasPassword ? 'nullable' : 'required_with:username', 'nullable', 'string', 'max:255'],
            'from_email' => 'required|email|max:255',
            'from_name' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'host.required_if' => 'SMTP host is required.',
            'port.required_if' => 'SMTP port is required.',
            'password.required_with' => 'SMTP password is required.',
        ];
    }
}
