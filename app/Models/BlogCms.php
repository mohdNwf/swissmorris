<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogCms extends Model
{
    protected $table = 'blog_cms';

    protected $guarded = [];

    /**
     * The single Blog CMS row, created on first use.
     */
    public static function current(): self
    {
        return static::firstOrCreate([]);
    }
}
