<?php

namespace App\Models;

use App\Traits\FileTrait;
use Illuminate\Database\Eloquent\Model;

/**
 * Home page content (Admin → CMS Pages → Home Page).
 */
class HomeCms extends Model
{
    use FileTrait;

    public const MAX_SLIDES = 10;

    public const MAX_STATISTICS = 3;

    protected $table = 'home_cms';

    protected $guarded = [];

    protected $casts = [
        'hero_slides' => 'array',
        'statistics' => 'array',
    ];

    protected $fileDirectory = 'home_cms';

    public function fileDirectory(): string
    {
        return $this->fileDirectory;
    }

    /**
     * Single image columns (slide images live inside hero_slides).
     */
    public static function fileFields(): array
    {
        return [
            'statistics_background_image',
            'shop_image',
        ];
    }

    /**
     * The single Home CMS row, created on first use.
     */
    public static function current(): self
    {
        return static::firstOrCreate([]);
    }

    /**
     * Slides ready for display: image URL resolved, empty slides skipped.
     */
    public function slides(): array
    {
        return collect($this->hero_slides ?? [])
            ->filter(fn ($slide) => ! empty($slide['image']))
            ->map(fn ($slide) => $slide + ['image_url' => getImage($slide['image'])])
            ->values()
            ->all();
    }

    /**
     * Statistics rows that have a count or a title.
     */
    public function statisticItems(): array
    {
        return collect($this->statistics ?? [])
            ->filter(fn ($item) => filled($item['count'] ?? null) || filled($item['title'] ?? null))
            ->values()
            ->all();
    }
}
