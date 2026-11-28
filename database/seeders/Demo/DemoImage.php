<?php

namespace Database\Seeders\Demo;

use Illuminate\Support\Facades\Storage;

/**
 * Draws simple placeholder images with GD for demo content (no stock photos needed):
 * watches, banners, avatars. Files go to the "uploads" disk under uploads/demo/.
 */
class DemoImage
{
    private static ?string $font = null;

    /**
     * A watch: strap, case, dial in the given colours, indices, hands and the brand name.
     */
    public static function watch(string $file, string $brand, string $dialHex, string $caseHex, string $strapHex, string $shape = 'round'): string
    {
        $size = 800;
        $img = imagecreatetruecolor($size, $size);
        imagefill($img, 0, 0, self::color($img, '#f8faf9'));
        $cx = $cy = $size / 2;

        // Strap (top + bottom)
        $strap = self::color($img, $strapHex);
        imagefilledrectangle($img, $cx - 120, 0, $cx + 120, $cy, $strap);
        imagefilledrectangle($img, $cx - 120, $cy, $cx + 120, $size, $strap);
        $stitch = self::color($img, self::shade($strapHex, 40));
        for ($y = 30; $y < $size; $y += 70) {
            imagefilledrectangle($img, $cx - 120, $y, $cx + 120, $y + 4, $stitch);
        }

        // Case (+ crown)
        $case = self::color($img, $caseHex);
        $caseDark = self::color($img, self::shade($caseHex, -45));
        imagefilledrectangle($img, $cx + 250, $cy - 28, $cx + 290, $cy + 28, $caseDark);
        if ($shape === 'square') {
            imagefilledrectangle($img, $cx - 265, $cy - 265, $cx + 265, $cy + 265, $caseDark);
            imagefilledrectangle($img, $cx - 250, $cy - 250, $cx + 250, $cy + 250, $case);
            imagefilledrectangle($img, $cx - 215, $cy - 215, $cx + 215, $cy + 215, self::color($img, $dialHex));
        } else {
            imagefilledellipse($img, $cx, $cy, 540, 540, $caseDark);
            imagefilledellipse($img, $cx, $cy, 510, 510, $case);
            imagefilledellipse($img, $cx, $cy, 430, 430, self::color($img, $dialHex));
        }

        // Indices
        $light = self::isDark($dialHex);
        $mark = self::color($img, $light ? '#f1f5f9' : '#1e293b');
        imagesetthickness($img, 6);
        for ($i = 0; $i < 12; $i++) {
            $a = deg2rad($i * 30);
            $r1 = $i % 3 === 0 ? 150 : 172;
            imageline($img, (int) ($cx + sin($a) * $r1), (int) ($cy - cos($a) * $r1), (int) ($cx + sin($a) * 195), (int) ($cy - cos($a) * 195), $mark);
        }

        // Brand on the dial
        self::text($img, strtoupper($brand), 22, $cx, $cy - 80, $mark);

        // Hands (10:10) + seconds
        imagesetthickness($img, 12);
        imageline($img, $cx, $cy, (int) ($cx + sin(deg2rad(-60)) * 110), (int) ($cy - cos(deg2rad(-60)) * 110), $mark);
        imagesetthickness($img, 8);
        imageline($img, $cx, $cy, (int) ($cx + sin(deg2rad(60)) * 165), (int) ($cy - cos(deg2rad(60)) * 165), $mark);
        imagesetthickness($img, 3);
        $second = self::color($img, '#dc2626');
        imageline($img, $cx, $cy, (int) ($cx + sin(deg2rad(170)) * 185), (int) ($cy - cos(deg2rad(170)) * 185), $second);
        imagefilledellipse($img, $cx, $cy, 22, 22, $second);

        return self::save($img, $file, 'jpg');
    }

    /**
     * Wide banner: dark green gradient with soft circles and an optional caption.
     */
    public static function banner(string $file, string $caption = '', int $w = 1920, int $h = 600, string $from = '#0b3b36', string $to = '#0f766e'): string
    {
        $img = imagecreatetruecolor($w, $h);
        [$r1, $g1, $b1] = self::rgb($from);
        [$r2, $g2, $b2] = self::rgb($to);
        for ($x = 0; $x < $w; $x++) {
            $t = $x / $w;
            imageline($img, $x, 0, $x, $h, imagecolorallocate($img, (int) ($r1 + ($r2 - $r1) * $t), (int) ($g1 + ($g2 - $g1) * $t), (int) ($b1 + ($b2 - $b1) * $t)));
        }

        // Decorative "watch" rings on the right
        imagesetthickness($img, 3);
        $ring = imagecolorallocatealpha($img, 255, 255, 255, 100);
        foreach ([[0.78, 0.5, 0.9], [0.9, 0.2, 0.45], [0.66, 0.9, 0.35]] as [$px, $py, $scale]) {
            for ($d = 0; $d < 3; $d++) {
                imageellipse($img, (int) ($w * $px), (int) ($h * $py), (int) ($h * $scale) - $d * 40, (int) ($h * $scale) - $d * 40, $ring);
            }
        }

        if ($caption !== '') {
            self::text($img, $caption, 20, (int) ($w * 0.78), (int) ($h * 0.5), imagecolorallocatealpha($img, 255, 255, 255, 70));
        }

        return self::save($img, $file, 'jpg');
    }

    /**
     * Square card image with a title (blog thumbnails).
     */
    public static function card(string $file, string $title, string $hex): string
    {
        $img = imagecreatetruecolor(800, 520);
        imagefill($img, 0, 0, self::color($img, $hex));
        $soft = imagecolorallocatealpha($img, 255, 255, 255, 105);
        imagefilledellipse($img, 650, 120, 420, 420, $soft);
        imagefilledellipse($img, 120, 470, 300, 300, $soft);

        $white = self::color($img, '#ffffff');
        $words = explode(' ', strtoupper($title));
        $lines = array_map('implode', array_map(fn ($c) => [implode(' ', $c)], array_chunk($words, 3)));
        foreach ($lines as $i => $line) {
            self::text($img, $line, 30, 400, 230 + $i * 52 - (count($lines) - 1) * 26, $white);
        }

        return self::save($img, $file, 'jpg');
    }

    /**
     * Round avatar with initials.
     */
    public static function avatar(string $file, string $name, string $hex): string
    {
        $img = imagecreatetruecolor(240, 240);
        imagesavealpha($img, true);
        imagefill($img, 0, 0, imagecolorallocatealpha($img, 0, 0, 0, 127));
        imagefilledellipse($img, 120, 120, 238, 238, self::color($img, $hex));
        $initials = collect(explode(' ', $name))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('');
        self::text($img, strtoupper($initials), 64, 120, 120, self::color($img, '#ffffff'));

        return self::save($img, $file, 'png');
    }

    // ------------------------------------------------------------------

    private static function save($img, string $file, string $type): string
    {
        $path = 'uploads/demo/'.$file;
        ob_start();
        $type === 'png' ? imagepng($img) : imagejpeg($img, null, 86);
        Storage::disk('uploads')->put($path, ob_get_clean());

        return $path;
    }

    /**
     * Centred text: TrueType when a font is available, GD's built-in font otherwise.
     */
    private static function text($img, string $text, int $size, int $cx, int $cy, int $color): void
    {
        $font = self::font();
        if ($font) {
            $box = imagettfbbox($size, 0, $font, $text);
            $w = $box[2] - $box[0];
            $h = $box[1] - $box[7];
            imagettftext($img, $size, 0, (int) ($cx - $w / 2), (int) ($cy + $h / 2), $color, $font, $text);

            return;
        }

        $f = 5;
        imagestring($img, $f, (int) ($cx - strlen($text) * imagefontwidth($f) / 2), (int) ($cy - imagefontheight($f) / 2), $text, $color);
    }

    private static function font(): ?string
    {
        if (self::$font === null) {
            $candidates = [
                '/System/Library/Fonts/Supplemental/Arial Bold.ttf',
                '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
                '/usr/share/fonts/dejavu/DejaVuSans-Bold.ttf',
                'C:\\Windows\\Fonts\\arialbd.ttf',
            ];
            self::$font = collect($candidates)->first(fn ($f) => is_file($f)) ?? '';
        }

        return self::$font ?: null;
    }

    private static function color($img, string $hex): int
    {
        [$r, $g, $b] = self::rgb($hex);

        return imagecolorallocate($img, $r, $g, $b);
    }

    private static function rgb(string $hex): array
    {
        $hex = ltrim($hex, '#');

        return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
    }

    private static function shade(string $hex, int $amount): string
    {
        return '#'.implode('', array_map(fn ($c) => str_pad(dechex(max(0, min(255, $c + $amount))), 2, '0', STR_PAD_LEFT), self::rgb($hex)));
    }

    private static function isDark(string $hex): bool
    {
        [$r, $g, $b] = self::rgb($hex);

        return (0.299 * $r + 0.587 * $g + 0.114 * $b) < 140;
    }
}
