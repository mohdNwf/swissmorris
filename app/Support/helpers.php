<?php

use Illuminate\Support\Facades\Storage;

if (! function_exists('getImage')) {
    /**
     * Public URL for a stored image, falling back to the default placeholder.
     */
    function getImage(?string $path = null): string
    {
        if (! $path) {
            return asset('assets/images/default/no-image.png');
        }

        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        foreach (['uploads', 'public'] as $disk) {
            if (config("filesystems.disks.$disk") && Storage::disk($disk)->exists($path)) {
                return Storage::disk($disk)->url($path);
            }
        }

        return asset($path);
    }
}

if (! function_exists('get_file')) {
    function get_file(?string $path = null): string
    {
        return $path ? getImage($path) : '';
    }
}

if (! function_exists('limit_text')) {
    /**
     * Escaped text cut to $limit characters; when cut, the full text shows in a tooltip.
     * Returns HTML — add the column to rawColumns() when used in a DataTable.
     */
    function limit_text(?string $text, int $limit = 50): string
    {
        $text = (string) $text;

        if (mb_strlen($text) <= $limit) {
            return e($text);
        }

        return '<span data-bs-toggle="tooltip" title="'.e($text).'">'.e(mb_substr($text, 0, $limit)).'…</span>';
    }
}

if (! function_exists('get_setting')) {
    /**
     * A site setting saved in Admin → Settings, or $default when empty.
     */
    function get_setting(string $key, mixed $default = null): mixed
    {
        try {
            return \App\Models\Setting::get($key, $default);
        } catch (\Throwable) {
            // settings table not migrated yet
            return $default;
        }
    }
}

if (! function_exists('recaptcha_enabled')) {
    /**
     * reCAPTCHA is on and both keys are filled in.
     */
    function recaptcha_enabled(): bool
    {
        return get_setting('recaptcha_enabled') === '1'
            && get_setting('recaptcha_site_key')
            && get_setting('recaptcha_secret_key');
    }
}

if (! function_exists('whatsapp_buy_now_url')) {
    /**
     * wa.me link for the "Buy Now" button, with the saved message ({product} and {url}
     * are replaced). The product is always in the message: a default is used when none
     * is saved, and the product is appended when the saved one has no {product}.
     * Null when no WhatsApp number is set.
     */
    function whatsapp_buy_now_url(?string $product = null, ?string $url = null): ?string
    {
        $number = preg_replace('/\D/', '', (string) get_setting('whatsapp_number'));
        if ($number === '') {
            return null;
        }

        $template = trim((string) get_setting('whatsapp_buy_now_message', ''));
        if ($template === '') {
            $template = filled($product) ? 'Hi, I am interested in {product}. {url}' : 'Hi, I would like to know more.';
        } elseif (filled($product) && ! str_contains($template, '{product}')) {
            $template .= "\n\n{product}".(str_contains($template, '{url}') ? '' : "\n{url}");
        }

        $message = strtr($template, [
            '{product}' => (string) $product,
            '{url}' => (string) $url,
        ]);

        return 'https://wa.me/'.$number.(trim($message) !== '' ? '?text='.rawurlencode(trim($message)) : '');
    }
}

if (! function_exists('setting_file_url')) {
    /**
     * Public URL of an image saved in Admin → Settings (e.g. "favicon"), or $default
     * when none is saved or the file is missing.
     */
    function setting_file_url(string $key, ?string $default = null): ?string
    {
        $path = get_setting($key);

        return $path && Storage::disk('uploads')->exists($path)
            ? Storage::disk('uploads')->url($path)
            : $default;
    }
}

if (! function_exists('system_currency')) {
    /**
     * The currency chosen in Admin → Settings → General (code, symbol, position).
     */
    function system_currency(): array
    {
        static $currency;

        if ($currency === null) {
            $code = get_setting('system_currency', 'USD');
            try {
                $row = \App\Models\Currency::where('code', $code)->first();
            } catch (\Throwable) {
                $row = null; // currencies table not migrated yet
            }

            $currency = [
                'code' => $row->code ?? $code,
                'symbol' => $row->symbol ?? '$',
                'position' => get_setting('currency_position') ?: ($row->position ?? 'left'),
            ];
        }

        return $currency;
    }
}

if (! function_exists('currency_symbol')) {
    function currency_symbol(): string
    {
        return system_currency()['symbol'];
    }
}

if (! function_exists('currency')) {
    /**
     * Price formatted with the system currency, e.g. currency(1250) => "$1,250.00".
     * Symbols made of letters (AED, CHF…) get a space: "AED 1,250.00".
     */
    function currency(mixed $amount, ?int $decimals = null): string
    {
        $c = system_currency();
        $decimals ??= (int) get_setting('currency_decimals', 2);
        $number = number_format((float) $amount, $decimals);
        $space = preg_match('/\p{L}$/u', $c['symbol']) || preg_match('/^\p{L}/u', $c['symbol']) ? ' ' : '';

        return $c['position'] === 'right'
            ? $number.$space.$c['symbol']
            : $c['symbol'].$space.$number;
    }
}
