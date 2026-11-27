<?php

namespace App\Models;

use App\Traits\FileTrait;
use Illuminate\Database\Eloquent\Model;

/**
 * Product listing page content: banner and SEO (Admin → CMS Pages → Products).
 */
class ProductCms extends Model
{
    use FileTrait;

    protected $table = 'product_cms';

    protected $guarded = [];

    protected $fileDirectory = 'product_cms';

    public function fileDirectory(): string
    {
        return $this->fileDirectory;
    }

    public static function fileFields(): array
    {
        return [
            'banner_image',
        ];
    }

    /**
     * The single Product CMS row, created on first use.
     */
    public static function current(): self
    {
        return static::firstOrCreate([]);
    }

    public function getBannerImageUrlAttribute(): ?string
    {
        return $this->banner_image ? getImage($this->banner_image) : null;
    }
}
