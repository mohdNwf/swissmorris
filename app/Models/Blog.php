<?php

namespace App\Models;

use App\Traits\FileTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use FileTrait, HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $fileDirectory = 'blog';

    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function scopeDatatable($query)
    {
        $request = request();
        if ($request->filled('search_term')) {
            $search = $request->search_term;
            $query->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('author_name', 'like', "%{$search}%");
        }

        return $query->latest();
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($blog) {
            if (empty($blog->slug)) {
                $blog->slug = static::generateUniqueSlug($blog->title);
            }

            // No sort order given (empty or 0): place the new blog last
            if ((int) $blog->sort_order <= 0) {
                $blog->sort_order = ((int) static::max('sort_order')) + 1;
            }
        });

        // Sort order left empty on edit: keep the current position
        static::updating(function ($blog) {
            if ($blog->sort_order === null || $blog->sort_order === '') {
                $blog->sort_order = $blog->getOriginal('sort_order') ?? 0;
            }
        });

        static::deleting(function ($blog) {
            if ($blog->isForceDeleting() || ! in_array('Illuminate\Database\Eloquent\SoftDeletes', class_uses_recursive($blog))) {
                foreach (self::fileFields() as $field) {
                    if ($blog->{$field}) {
                        $blog->deleteFileIfExists($blog->{$field});
                    }
                }
            }
        });
    }

    public static function generateUniqueSlug($title)
    {
        $slug = \Illuminate\Support\Str::slug($title);
        $originalSlug = $slug;
        $count = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = $originalSlug.'-'.$count;
            $count++;
        }

        return $slug;
    }

    public function fileDirectory(): string
    {
        return $this->fileDirectory;
    }

    public static function fileFields(): array
    {
        return [
            'thumbnail_image',
            'banner_image',
            'author_image',
        ];
    }
}
