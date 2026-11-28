<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;

/**
 * Google reCAPTCHA v2 check with the secret key from Admin → Settings → reCAPTCHA.
 * Add it only when recaptcha_enabled() is true.
 */
class Recaptcha implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || $value === '') {
            $fail('Please confirm you are not a robot.');

            return;
        }

        try {
            $response = Http::asForm()->timeout(8)->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => get_setting('recaptcha_secret_key'),
                'response' => $value,
                'remoteip' => request()->ip(),
            ]);

            if (! $response->json('success')) {
                $fail('reCAPTCHA check failed. Please try again.');
            }
        } catch (\Throwable $e) {
            report($e);
            $fail('Could not verify reCAPTCHA. Please try again.');
        }
    }
}
