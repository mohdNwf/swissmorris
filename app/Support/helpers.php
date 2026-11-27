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
