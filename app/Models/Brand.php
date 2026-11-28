<?php

namespace App\Models;

use App\Traits\FileTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Brand extends Model
{
    use FileTrait, HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $attributes = [
        'status' => 'active',
    ];

    protected $fileDirectory = 'brand';

    public function fileDirectory(): string
    {
        return $this->fileDirectory;
    }

    public static function fileFields(): array
    {
        return [
            'image',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($brand) {
            // No sort order given (empty or 0): place the new brand last
            if ((int) $brand->sort_order <= 0) {
                $brand->sort_order = ((int) static::withTrashed()->max('sort_order')) + 1;
            }
        });

        static::saving(function ($brand) {
            // Slug left empty: build it from the title. Always kept URL-safe and unique.
            $brand->slug = static::generateUniqueSlug($brand->slug ?: $brand->title, $brand->id);
        });

        // Sort order left empty on edit: keep the current position
        static::updating(function ($brand) {
            if ($brand->sort_order === null || $brand->sort_order === '') {
                $brand->sort_order = $brand->getOriginal('sort_order') ?? 0;
            }
        });

        static::forceDeleted(function ($brand) {
            $brand->deleteFileIfExists($brand->image);
        });
    }

    public static function generateUniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $slug = Str::slug($value) ?: 'brand';
        $original = $slug;
        $count = 1;

        while (static::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $original.'-'.$count++;
        }

        return $slug;
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeSorted($query)
    {
        return $query->orderBy('sort_order')->orderByDesc('id');
    }
}
