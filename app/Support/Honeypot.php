<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

/**
 * Simple spam trap for public forms: a hidden field humans leave empty, plus the time the
 * form was rendered (encrypted) so instant bot submissions are rejected.
 * Render with <x-honeypot />, check with Honeypot::isSpam($request).
 */
class Honeypot
{
    public const FIELD = 'website_url';

    public const TIME_FIELD = 'form_started_at';

    public const MIN_SECONDS = 2;

    public static function isSpam(Request $request): bool
    {
        if (filled($request->input(self::FIELD))) {
            return true;
        }

        try {
            $startedAt = (int) Crypt::decryptString((string) $request->input(self::TIME_FIELD));
        } catch (\Throwable) {
            return true; // missing or tampered
        }

        return time() - $startedAt < self::MIN_SECONDS;
    }
}
