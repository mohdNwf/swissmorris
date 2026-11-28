<?php

namespace App\Models;

use App\Traits\FileTrait;
use Illuminate\Database\Eloquent\Model;

class BlogCms extends Model
{
    use FileTrait;

    protected $table = 'blog_cms';

    protected $guarded = [];

    protected $fileDirectory = 'blog_cms';

    public function fileDirectory(): string
    {
        return $this->fileDirectory;
    }

    public static function fileFields(): array
    {
        return [
            'hero_banner_image',
        ];
    }

    /**
     * The single Blog CMS row, created on first use.
     */
    public static function current(): self
    {
        return static::firstOrCreate([]);
    }
}
