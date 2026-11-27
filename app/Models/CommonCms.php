<?php

namespace App\Models;

use App\Traits\FileTrait;
use Illuminate\Database\Eloquent\Model;

/**
 * Site-wide header, footer and social media content (Admin → CMS Pages → Common).
 */
class CommonCms extends Model
{
    use FileTrait;

    /**
     * Supported social platforms: column prefix => [label, fallback Bootstrap icon].
     */
    public const SOCIAL_PLATFORMS = [
        'facebook' => ['label' => 'Facebook', 'icon' => 'bi bi-facebook'],
        'instagram' => ['label' => 'Instagram', 'icon' => 'bi bi-instagram'],
        'twitter' => ['label' => 'X (Twitter)', 'icon' => 'bi bi-twitter-x'],
        'youtube' => ['label' => 'YouTube', 'icon' => 'bi bi-youtube'],
        'linkedin' => ['label' => 'LinkedIn', 'icon' => 'bi bi-linkedin'],
    ];

    protected $table = 'common_cms';

    protected $guarded = [];

    protected $fileDirectory = 'common_cms';

    public function fileDirectory(): string
    {
        return $this->fileDirectory;
    }

    public static function fileFields(): array
    {
        return array_merge(
            ['header_logo', 'footer_logo'],
            array_map(fn ($key) => $key.'_image', array_keys(self::SOCIAL_PLATFORMS))
        );
    }

    /**
     * The single Common CMS row, created on first use.
     */
    public static function current(): self
    {
        return static::firstOrCreate([]);
    }

    /**
     * Platforms that have a link set, ready for display.
     *
     * @return array<int, array{key: string, name: string, link: string, image: ?string, alt: string, icon: string}>
     */
    public function socialLinks(): array
    {
        $links = [];

        foreach (self::SOCIAL_PLATFORMS as $key => $meta) {
            $link = $this->{$key.'_link'};
            if (empty($link)) {
                continue;
            }

            $image = $this->{$key.'_image'};

            $links[] = [
                'key' => $key,
                'name' => $meta['label'],
                'link' => $link,
                'image' => $image ? getImage($image) : null,
                'alt' => $this->{$key.'_image_alt'} ?: $meta['label'],
                'icon' => $meta['icon'],
            ];
        }

        return $links;
    }

    /**
     * tel: link for a phone number, e.g. "+91 87250 28882" => "tel:+918725028882".
     */
    public static function telLink(?string $number): ?string
    {
        $digits = preg_replace('/[^\d+]/', '', (string) $number);

        return $digits !== '' ? 'tel:'.$digits : null;
    }

    public function getHeaderLogoUrlAttribute(): ?string
    {
        return $this->header_logo ? getImage($this->header_logo) : null;
    }

    public function getFooterLogoUrlAttribute(): ?string
    {
        return $this->footer_logo ? getImage($this->footer_logo) : null;
    }
}
